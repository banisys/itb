<?php

namespace App\Http\Controllers\Api\V1\RemoteWorkPanel;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RemoteWorkPanel\AuthRequest;
use App\Mail\VerifyEmail;
use App\Models\ResetPasswordCode;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class AuthController extends Controller
{

    public function __construct()
    {
        $this
            ->middleware('throttle:10,1')
            ->only(['login']);
    }

    /**
     * @param AuthRequest $request
     * @return JsonResponse
     */
    public function login(AuthRequest $request): JsonResponse
    {
        $credentials = $request->validate([
            'username' => ['required'],
            'password' => ['required'],
        ]);
        $remember = $request->remember === 'on';
        $username = $credentials['username'];
        $password = $credentials['password'];

        $result = $this->checkActiveUser($username, $password);
        if (!$result['status']) {
            return response()->json(['errors' => $result['errors']], $result['statusCode']);
        }

        Auth::loginUsingId($result['user']->id, $remember);

        $token = $result['user']->createToken('auth_token')->plainTextToken;
        //Log::info($token);

        $user = User::select(['name', 'role_id', 'mobile', 'email'])
            ->whereId($result['user']->id)
            ->with([
                'role' => function ($query) {
                    $query->select(['id', 'name', 'permissions']);
                }
            ])
            ->first();

        $user->setHidden(['role_id', 'sales_expert']);
        $user->role->setHidden(['id', 'sales_expert']);

        return response()->json([
            'user' => $user,
            'token' => $token
        ], 200);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function me(Request $request): JsonResponse
    {
        $user = User::select(['name', 'role_id', 'mobile', 'email'])
            ->whereId(Auth::user()->id)
            ->with([
                'role' => function ($query) {
                    $query->select(['id', 'name', 'permissions']);
                }
            ])
            ->first();

        $user->setHidden(['role_id', 'sales_expert']);
        $user->role->setHidden(['id', 'sales_expert']);

        return response()->json([
            'user' => $user,
        ], 200);
    }

    public function updatePassword(AuthRequest $request): JsonResponse
    {
        $result = $this->checkActiveUser($request->username);
        if (!$result['status']) return response()->json(['errors' => $result['errors']], $result['statusCode']);
        $type = $request->input('type', 'sms');
        $code = $request->code;
        $newPassword = $request->newPassword;
        $user = $result['user'];
        $time = 180;
        $dateTime = Carbon::now()->subSeconds($time)->format('H:i:s');
        $resetCode = ResetPasswordCode::where('user_id', $user->id)
            ->where('type', $type)
            ->where('code', $code)
            ->first();
        if (!$resetCode) return response()->json(['errors' => ['code' => 'کد تایید ارسال شده اشتباه است']], 422);
        if ($resetCode->used) return response()->json(['errors' => ['code' => 'کد تایید ارسال شده قبلا استفاده شده است']], 422);
        if ($dateTime > $resetCode->created_at) return response()->json(['errors' => ['code' => 'کد تایید ارسال شده قبلا استفاده منقضی شده است']], 422);
        User::where('id', $user->id)->update(['password' => Hash::make($newPassword)]);
        $resetCode->update(['used' => 1]);
        return response()->json([
            'message' => 'رمز عبور شما با موفقیت آپدیت شد.',
        ], 200);
    }


    public function getCode(AuthRequest $request): JsonResponse
    {
        $username = $request->username;
        $type = $request->input('type', 'sms');
        $result = $this->checkActiveUser($username);
        if (!$result['status']) return response()->json(['errors' => $result['errors']], $result['statusCode']);

        $mobile = trim($result['user']->mobile);
        $email = trim($result['user']->email);

        $user = $result['user'];
        $code = rand(100000, 999999);
        $message = "کد تایید به شماره $user->mobile  ارسال گردید";
        if ($type === 'sms') {
            if (!$mobile) return response()->json(['errors' => ['username' => 'حساب کاربری شما فاقد موبایل می باشد']], 403);
            Helper::sendOTPByTemplate('ITBLogin', $user->mobile, $user->id, ['token' => $code]);
            $message = "کد تایید به شماره $user->mobile  ارسال گردید";
        } else if ($type === 'email') {
            if (!$email) return response()->json(['errors' => ['username' => 'حساب کاربری شما فاقد موبایل می باشد']], 403);
            Mail::to($email)->send(new VerifyEmail($user));
            $message = "کد تایید به  ایمیل $email ارسال گردید";
        }
        ResetPasswordCode::where('user_id', $user->id)->delete();
        ResetPasswordCode::create([
            'user_id' => $user['id'],
            'code' => $code,
            'type' => $type
        ]);

        return response()->json([
            'message' => $message,
        ], 200);

    }

    /**
     * @param $username
     * @param $password
     * @return array
     */
    private function checkActiveUser($username, $password = null): array
    {
        $user = User::select('id', 'mobile', 'name', 'active_mobile', 'active_email', 'active', 'password', 'email')
            ->where(function ($query) use ($username) {
                $query->where('mobile', $username)->orWhere('email', $username);
            })
            ->first();

        if (!$user) {
            return ['status' => false, 'statusCode' => 422, 'errors' => ['username' => 'موبایل یا ایمیل وارد شده اشتباه است']];
        } else {
            if ($password && !Hash::check($password, $user->password)) return ['status' => false, 'statusCode' => 422, 'errors' => ['password' => 'رمز عبور اشتباه است']];
            if (!$user->active) return ['status' => false, 'statusCode' => 403, 'errors' => ['username' => 'حساب کاربری شما غیرفعال است']];
            if (!$user->active_mobile || !$user->active_email) return ['status' => false, 'statusCode' => 403, 'errors' => ['username' => 'اطلاعات حساب کاربری شما تایید نشده است']];
            return ['status' => true, 'user' => $user];
        }
    }




    /**
     * @param Request $request
     * @return JsonResponse
     *
     * @deprecated
     */
    public function me_old(Request $request): JsonResponse
    {
        $user = User::select('id', 'name', 'role_id')
            ->whereId(Auth::user()->id)
            ->with(['role'])
            ->first();
        $finalPermissions = [];
        $pers = [
            'approved-products',
            'temporary-rejected-products',
            'permanent-rejected-products',
            'pending-products',
            'seller-selected-products',
        ];
        foreach ($user->role->permissions as $key => $permission) {
            $permit = [
                'model' => $key,
                'url' => '/admin/' . strtolower($key) . 's',
                'permits' => $permission
            ];
            if (isset($permission['_list'])) {
                $permit['is_main_url'] = 1;
            }
            foreach ($pers as $per) {
                if (isset($permission[$per])) {
                    $permit['is_main_url'] = 1;
                }
            }
            $finalPermissions[] = $permit;
        }
        $user->role->permissions = $finalPermissions;
        return response()->json([
            'user' => $user,
        ], 200);
    }

}
