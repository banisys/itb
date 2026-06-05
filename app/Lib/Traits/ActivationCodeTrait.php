<?php

namespace App\Lib\Traits;

use App\Events\UserEvent;
use App\Events\UserLogEvent;
use App\Helpers\Helper;
use App\Mail\NewVerifyEmail;
use App\Mail\VerifyEmail;
use App\Models\Setting;
use App\Models\TempUser;
use App\Models\User;
use App\Notifications\AdminMessage;
use App\Rules\XSS;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\Routing\ResponseFactory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use Carbon\Carbon;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

/**
 * Trait ActivationCodeTrait
 * @package App\Lib\Traits
 */
trait ActivationCodeTrait
{

    /**
     * @param User $user
     * @param null $mobile
     */
    public function sendMobileActivationCode(User $user, $mobile = null): void
    {
        if ($mobile === null) {
            $mobile = $user->mobile;
        }
        Helper::sendOTPByTemplate('ITBLogin', $mobile, $user->id, ['token' => $user->mobile_activation_code]);
    }

    /**
     * @param User $user
     * @param null $email
     */
    public function sendEmailActivationCode(User $user, $email = null): void
    {
        if ($email === null) {
            $email = $user->email;
        }

        Mail::to($email)->send(new VerifyEmail($user));
    }


//    /**
//     * @param $mobile
//     * @param bool $verify
//     * @return JsonResponse|RedirectResponse
//     */
//    public function sendMobileActivationCode1($mobile,bool $verify = true): JsonResponse|RedirectResponse
//    {
//        $code = rand(1000, 9999);
//        $now = Carbon::now();
//
//        if($verify === true) {
//            if(empty($mobile)) {
//                $mobile = $this->user->mobile;
//            } else {
//                $mobile = preg_replace('/^0/', '', $mobile);
//            }
//
//            $mobileAlreadyVerified = User::where([
//                'mobile' => $mobile,
//                'active_mobile' => 1
//            ])->first();
//
//            if($mobileAlreadyVerified) {
//                return response()->json(['errors' => ['این موبایل از قبل احراز شده است.']], 422);
//            }
//
//            $user = auth()->user();
//            $user->forceFill([
//                'mobile' => $mobile,
//                'mobile_verification_code' => $code,
//                'mobile_verification_sent_at' => $now,
//            ])->save();
//        } else {
//            if($mobileLoginCodeSentAt = Session::get('mobile_login_code_sent_at')) {
//                $minute = User::VERIFICATION_EXPIRATION;
//                if(Carbon::parse($mobileLoginCodeSentAt)->addMinutes($minute) > $now) {
//                    if(request()->ajax()) {
//                        return response()->json(['errors' => ["{$minute} دقیقه صبر کنید."]], 429);
//                    }
//
//                    return redirect()->back()->withErrors(["{$minute} دقیقه صبر کنید."]);
//                }
//            }
//
//            Session::put([
//                'mobile' => $mobile,
//                'mobile_login_code' => $code,
//                'mobile_login_code_sent_at' => $now->toDateTimeString(),
//            ]);
//        }
//
//        $endPoint = env('KAVENEGAR_ENDPOINT', 'https://api.kavenegar.com/v1').'/';
//        $token = env('KAVENEGAR_TOKEN', 'ChangeIt').'/';
//        $method = 'sms/send.json?';
//        $params = 'receptor=' . $mobile . '&sender=' . env('KAVENEGAR_SENDER', 100065995) . '&message=' . 'با تشکر از ثبت نام شما، کد ثبت نام: ' . $code;
//
//        $request_url = $endPoint.$token.$method.$params;
//        $response = file_get_contents($request_url);
//        $response = json_decode($response, true);
//
//        if(request()->ajax()) {
//            if($response['return']['status'] === 200) {
//                return response()->json('کد تائید به موبایل ارسال شد.', 200);
//            } else {
//                return response()->json($response['return']['message'], $response['return']['status']);
//            }
//        } else {
//            if($response['return']['status'] === 200) {
//                return redirect()->route('home');
//            } else {
//                return redirect()->back()->withErrors([$response['return']['message']]);
//            }
//        }
//	}

    public function logout()
    {
        Auth::logout();
    }


    /**
     * @param Request $request
     * @return Application|ResponseFactory|\Illuminate\Foundation\Application|Response
     */
    public function resetPassword(Request $request): \Illuminate\Foundation\Application|Response|Application|ResponseFactory
    {
        $found_users_count = User::
        where('mobile', $request->mobile)->
        where('active_mobile', 1)->
        where('auth_status', 'n')->count();
        if ($found_users_count > 1 || !$found_users_count) {
            return response(['message' => 'کاربر پیدا نشد !'], 404);
        }
        if ($request->mobile_code) {
            $user = User::where('mobile', $request->mobile)->where('auth_status', 'n')->where('active_mobile', 1)->first();
            $now = Carbon::now()->subMinutes(3);
            if ($user->otp_code_sent_at > $now && $user->otp_code == $request->mobile_code) {
                if ($request->new_password && $request->ret_password && Auth::check()) {
                    $user->password = Hash::make($request->new_password);
                    $user->save();
                    return response(['mode' => 'reload', 'route' => redirect()->intended('/' . $user->group)->getTargetUrl()], 200);
                } else {
                    Auth::login($user);
                    return response(['mode' => 'set-password'], 200);
                }
            } else {
                return response(['message' => 'کد نامعتبر است یا منقضی شده، لطفا مجددا امتحان فرمایید!'], 403);
            }
        }
        //<==
        $user = User::
        where('mobile', $request->mobile)->
        where('active_mobile', 1)->
        where('auth_status', 'n')->first();
        $seconds = $this->checkSeconds($user->otp_code_sent_at);
        if (!isset($seconds) || !$seconds) {
            $user->update([
                'otp_code' => $this->sendOtpCode($request->mobile),
                'otp_code_sent_at' => Carbon::now(),
            ]);
        }
        return response([
            'mode' => 'verify-mobile',
            'seconds' => $seconds ?: 180,
        ], 200);
    }

    /**
     * @param Request $request
     * @return Application|ResponseFactory|Response
     * @throws ValidationException
     */
    public function setPassword(Request $request): Response|Application|ResponseFactory
    {
        Validator::make($request->all(), [
            'mobile' => ['required', 'regex:/(09)[0-9]{9}/', 'size:11', new XSS()],
            'mobile_code' => ['required', 'string', new XSS()],
            'new_password' => ['required', 'min:6', 'string', new XSS()],
            'ret_password' => ['required', 'same:new_password', 'string', new XSS()],
        ], [
            'mobile.regex' => 'شماره موبایل نا معتبر است !',
            'mobile.size' => 'شماره موبایل باید 11 نویسه باشد !',
        ])->validate();
        if (!Auth::check()) {
            return response(['message' => 'جهت تغییر رمز عبور بایستی وارد سایت شوید'], 403);
        }
        $user = Auth::user();
        $now = Carbon::now()->subMinutes(3);
        if ($user->otp_code_sent_at > $now && $user->otp_code == $request->mobile_code) {
            $user->password = Hash::make($request->new_password);
            $user->save();
            return response(['mode' => 'reload', 'route' => redirect()->intended('/' . $user->group)->getTargetUrl()], 200);
        } else {
            return response(['message' => 'زمان شما برای انجام عملیات به پایان رسیده، لطفا مجددا امتحان فرمایید!'], 403);
        }
    }


    /**
     * @param Request $request
     * @return Application|ResponseFactory|Response
     * @throws ValidationException
     */
    public function checkUser(Request $request): Response|Application|ResponseFactory
    {
        if (Setting::get('lock.dashboard', 0)) {
            return response([
                'message' => Setting::get('lock.dashboard.message', 'در حال بروزرسانی'),
            ], 504);
        }
        $request->merge(['mobile' => Helper::convertToLatinNumbers($request->mobile)]);
        Validator::make($request->all(), [
            'mobile' => ['required', 'regex:/(09)[0-9]{9}/', 'size:11', new XSS()],
        ], [
            'mobile.regex' => 'شماره موبایل نا معتبر است !',
            'mobile.size' => 'شماره موبایل باید 11 نویسه باشذ !',
        ])->validate();

        $found_users_count = User::where('mobile', $request->mobile)->where('auth_status', 'n')->count();

        if (!$found_users_count) {
            $temp_user = TempUser::where('mobile', $request->mobile)->first();
            if ($temp_user) {
                $seconds = $this->checkSeconds($temp_user->mobile_activation_sent_at);
                if (!$seconds) {
                    $temp_user->update([
                        'mobile_activation_code' => $this->sendOtpCode($request->mobile),
                        'mobile_activation_sent_at' => Carbon::now(),
                    ]);
                }
            } else {
                //<== account-exists=>no
                TempUser::create([
                    'mobile' => $request->mobile,
                    'mobile_activation_code' => $this->sendOtpCode($request->mobile),
                    'mobile_activation_sent_at' => Carbon::now(),
                ]);
                $seconds = 180;
            }
            return response([
                'mode' => 'verify-mobile',
                'seconds' => $seconds,
            ], 200);
        } elseif ($found_users_count === 1) {
            //<== account-exists=>yes / single-account
            $user = User::where('mobile', $request->mobile)->where('auth_status', 'n')->first();
            if ($user->active_mobile && $user->password) {
                //<== account-exists=>yes / single-account / has-password=>yes
                if ($request->header('api-type') !== null && $request->header('api-type') == 'application') {
                    $user->update([
                        'otp_code' => $this->sendOtpCode($request->mobile),
                        'otp_code_sent_at' => Carbon::now(),
                    ]);
                    return response(['mode' => 'verify-mobile'], 200);
                } else {
                    return response(['mode' => 'has-password']);
                }
            } else {
                //<== account-exists=>yes / single-account / has-password=>no
                $seconds = $this->checkSeconds($user->otp_code_sent_at);
                if (!$seconds) {
                    $user->update([
                        'otp_code' => $this->sendOtpCode($request->mobile),
                        'otp_code_sent_at' => Carbon::now(),
                    ]);
                }
                return response([
                    'mode' => 'verify-mobile',
                    'seconds' => $seconds ?: 180,
                ], 200);
            }
        } else {
            //<== account-exists=>yes / multiple-account
            $temp_user = TempUser::where('mobile', $request->mobile)->first();
            $seconds = $temp_user ? $this->checkSeconds($temp_user->mobile_activation_sent_at) : 0;
            if (!$seconds) {
                TempUser::where('mobile', $request->mobile)->delete();
                TempUser::create([
                    'mobile' => $request->mobile,
                    'mobile_activation_code' => $this->sendOtpCode($request->mobile),
                    'mobile_activation_sent_at' => Carbon::now(),
                ]);
            }
            return response([
                'mode' => 'verify-mobile',
                'seconds' => $seconds ?: 180,
            ], 200);
        }
    }

    /**
     * @param Request $request
     * @return Application|ResponseFactory|Response
     * @throws ValidationException
     */
    public function verifyEmail(Request $request): Response|Application|ResponseFactory
    {
        Validator::make($request->all(), [
            'mobile' => ['required', 'regex:/(09)[0-9]{9}/', 'size:11', new XSS()],
            'mobile_code' => ['required', 'string', new XSS()],
            'email_code' => ['required', 'string', new XSS()],
            'email_id' => ['required', new XSS()], //'email'
        ], [
            'mobile.regex' => 'شماره موبایل نا معتبر است !',
            'mobile.size' => 'شماره موبایل باید 11 نویسه باشذ !',
        ])->validate();
        $temp_user = TempUser::where('mobile', $request->mobile)->first();
        if (!$temp_user) {
            return response(['message' => 'کاربر مورد نظر یافت نشد!'], 403);
//            abort(404);
        }
        $now = Carbon::now()->subMinutes(3);
        if ($temp_user->mobile_activation_sent_at < $now || $temp_user->mobile_activation_code !== $request->mobile_code) {
            return response(['message' => 'کد موبایل منقضی شده یا از زمان انجام عملیات گذشته است، لطفا مجددا امتحان فرمایید!'], 403);
        }
        if ($temp_user->email_activation_sent_at > $now && $temp_user->email_activation_code == $request->email_code) {
            User::where('mobile', $request->mobile)->where('id', '!=', $request->email_id)->update(['auth_status' => 's']);
            $final_user = User::where('mobile', $request->mobile)->where('id', $request->email_id)->first();
            $final_user->otp_code = $temp_user->mobile_activation_code;
            $final_user->otp_code_sent_at = $temp_user->mobile_activation_sent_at;
            $final_user->mobile_activation_sent_at = $temp_user->mobile_activation_sent_at;
            $final_user->email_activation_sent_at = $temp_user->email_activation_sent_at;
            $final_user->active_mobile = 1;
            $final_user->active_email = 1;
            $final_user->auth_status = 'n';
            $final_user->save();
            $temp_user->delete();

            if (request()->header('api-type') !== null && request()->header('api-type') === 'application') {
                return $this->returnSuccessData($final_user);
            } else {
                Auth::login($final_user);
                if ($final_user->password) {
                    return response(['mode' => 'reload', 'route' => redirect()->intended('/' . $final_user->group)->getTargetUrl()], 200);
                } else {
                    return response(['mode' => 'set-password'], 200);
                }
            }
        } else {
            return response(['message' => 'کد ایمیل منقضی شده یا نامعتبر است، لطفا مجددا امتحان فرمایید!'], 403);
        }

    }


    public function verifyMobile(Request $request)
    {
        //<= We need to recognize at which stage we are in validating mobile
        Validator::make($request->all(), [
            'mobile' => ['required', 'regex:/(09)[0-9]{9}/', 'size:11', new XSS()],
            'mobile_code' => ['required', 'string', new XSS()],
        ], [
            'mobile.regex' => 'شماره موبایل نا معتبر است !',
            'mobile.size' => 'شماره موبایل باید 11 نویسه باشذ !',
        ])->validate();

        $found_users_count = User::where('mobile', $request->mobile)->where('auth_status', 'n')->count();
        $temp_user = TempUser::where('mobile', $request->mobile)->first();

        if ($found_users_count > 1) {
            if (!$temp_user) {
                return response(['message' => 'کاربر مورد نظر یافت نشد!'], 403);
//                abort(404);
            }
            $now = Carbon::now()->subMinutes(3);
            if ($temp_user->mobile_activation_sent_at > $now && $temp_user->mobile_activation_code == $request->mobile_code) {
                $emails = [];
                $items = User::where('mobile', $request->mobile)->whereNotNull('email')->select('id', 'email')->get();
                foreach ($items as $item) {
                    $arr = explode('@', $item->email);
                    $email = substr_replace($arr[0], '***', -strlen($arr[0]) / 2, strlen($arr[0]) / 2) . '@' . $arr[1];
                    $emails[] = [
                        'email' => $email,
                        'id' => $item->id
                    ];
                }
                return response()->json([
                    'emails' => $emails,
                    'mode' => 'choose-email'
                ]);
            } else {
                return response(['message' => 'کد موبایل منقضی شده یا نامعتبر است، لطفا مجددا امتحان فرمایید!'], 403);
            }
        } else if ($found_users_count === 1) {
            $now = Carbon::now()->subMinutes(3);
            $temp_user = TempUser::where('mobile', $request->mobile)->first();
            if (!$temp_user) {
                $user = User::where('mobile', $request->mobile)->where('auth_status', 'n')->first();
                if ($user->otp_code_sent_at > $now->format('Y-m-d H:i:s') && $user->otp_code == $request->mobile_code) {
                    $user->active_mobile = 1;
                    //$user->active = 1;
                    $user->save();
                    return $this->returnSuccessData($user);
                } else {
                    return response(['message' => 'کد نامعتبر است یا منقضی شده، لطفا مجددا امتحان فرمایید!'], 403);
                }
            } else {
                if ($temp_user->mobile_activation_sent_at > $now && $temp_user->mobile_activation_code == $request->mobile_code) {
                    $user = User::create([
                        'mobile' => $request->mobile,
                        'otp_code' => $temp_user->mobile_activation_code,
                        'otp_code_sent_at' => $temp_user->mobile_activation_sent_at,
                        'active_mobile' => 1,
                        'active' => 1
                    ]);
                    $temp_user->delete();
                    return $this->returnSuccessData($user);
                } else {
                    return response(['message' => 'کد نامعتبر است یا منقضی شده، لطفا مجددا امتحان فرمایید!'], 403);
                }
            }
        } else {
            if (!$temp_user) {
                return response(['message' => 'کاربر مورد نظر یافت نشد!'], 403);
//                abort(404);
            }

            $now = Carbon::now()->subMinutes(3);

            if ($temp_user->mobile_activation_sent_at > $now && $temp_user->mobile_activation_code == $request->mobile_code) {
                $user = User::create([
                    'mobile' => $request->mobile,
                    'otp_code' => $temp_user->mobile_activation_code,
                    'otp_code_sent_at' => $temp_user->mobile_activation_sent_at,
                    'active_mobile' => 1,
                    'active' => 1
                ]);
                $temp_user->delete();
                return $this->returnSuccessData($user);
            } else {
                return response(['message' => 'کد نامعتبر است یا منقضی شده، لطفا مجددا امتحان فرمایید!'], 403);
            }
        }
    }

    private function returnSuccessData($user)
    {
        if (request()->header('api-type') !== null && request()->header('api-type') === 'application') {
            return response([
                'data' => [
                    'user' => [
                        'name' => $user->name,
                        'active' => $user->active,
                        'email' => $user->email,
                        'mobile' => $user->mobile,
                        'active_mobile' => $user->active_mobile,
                        'active_email' => $user->active_email,
                        'token' => $user->createToken('authToken')->plainTextToken,
                    ]
                ]
            ], 200);
        } else {
            Auth::login($user);
            return response(['mode' => 'set-password'], 200);
        }
    }

    /**
     * @param Request $request
     * @return Application|Response|ResponseFactory
     * @throws ValidationException
     */
    public function chooseEmail(Request $request): Application|Response|ResponseFactory
    {

        Validator::make($request->all(), [
            'mobile' => ['required', 'regex:/(09)[0-9]{9}/', 'size:11', new XSS()],
            'email_id' => ['nullable', new XSS()], //'email'
            'mobile_code' => ['required', 'string', new XSS()],
        ], [
            'mobile.regex' => 'شماره موبایل نا معتبر است !',
            'mobile.size' => 'شماره موبایل باید 11 نویسه باشذ !',
        ])->validate();
        $temp_user = TempUser::where('mobile', $request->mobile)->first();
        $u = User::where('mobile', $request->mobile)->first();
        if (!$temp_user && !$u) {
            return response(['message' => 'موبایل وارد شده اشتباه است'], 403);
//            abort(404);
        } elseif (!$temp_user && $u) {
            return response(['message' => 'ایمیل کاربر مورد نظر تایید شده است'], 403);
        }
        $now = Carbon::now()->subMinutes(3);
        if ($temp_user->mobile_activation_sent_at < $now || $temp_user->mobile_activation_code !== $request->mobile_code) {
            return response(['message' => 'کد موبایل منقضی شده یا از زمان انجام عملیات گذشته است، لطفا مجددا امتحان فرمایید!'], 403);
        }
        if (!$request->email_id) {
            User::where('mobile', $request->mobile)->update(['auth_status' => 's']);
            $user = User::create([
                'mobile' => $request->mobile,
                'otp_code' => $temp_user->mobile_activation_code,
                'otp_code_sent_at' => $temp_user->mobile_activation_sent_at,
                'active_mobile' => 1,
                'active' => 1
            ]);
            $temp_user->delete();
            Auth::login($user);
            return response(['mode' => 'set-password'], 200);
        }
        $user = User::where('mobile', $request->mobile)->where('id', $request->email_id)->first();
        if (!$user->count()) {
            return response(['message' => 'موبایل وارد شده اشتباه است'], 403);
//            abort(404);
        }
//        $user[0]->channel = 'mail';
        //<==
        $email_code = rand(1000, 9999);
        $temp_user->email = $user->email;
        $temp_user->email_activation_code = $email_code;
        $temp_user->mobile_activation_sent_at = Carbon::now();
        $temp_user->email_activation_sent_at = Carbon::now();
        $temp_user->save();
        $user->activation_code = $email_code;
        $user->save();
        Mail::to($temp_user->email)->send(new newVerifyEmail($user));

//        Notification::send($user, new AdminMessage($email_code . 'کاربر گرامی کد اعتبار سنجی ایمیل شما عبارت است از : ', 'کد اعتبارسنجی ایمیل'));
        return response([
            'mode' => 'verify-email',
            'seconds' => 180,
        ], 200);
    }

    /**
     * @param Request $request
     * @return Application|ResponseFactory|Response
     * @throws ValidationException
     */
    public function normalLogin(Request $request): Response|Application|ResponseFactory
    {
        // validation inputs
        Validator::make($request->all(), [
            'mobile' => ['required', 'regex:/(09)[0-9]{9}/', 'size:11', new XSS()],
            'password' => ['required', 'string', new XSS()],
        ], [
            'mobile.regex' => 'شماره موبایل نا معتبر است !',
            'mobile.size' => 'شماره موبایل باید 11 نویسه باشذ !',
        ])->validate();

        // check normal users count with this mobile
        $count = User::where('mobile', $request->mobile)->where('auth_status', 'n')->count();
        if ($count !== 1) {
            Log::error('Login failed: ' . $request->mobile);
            return response(['message' => 'خطایی رخ داد لطفا بعدا دوباره سعی کنید!'], 500);
        }

        // try to login
        $auth_attempt = Auth::attempt([
            'active_mobile' => 1,
            'password' => $request->password,
            'mobile' => $request->mobile,
            'auth_status' => 'n'
        ]);

        if (!$auth_attempt) {
            return response(['message' => 'موبایل یا رمز عبور اشتباه است !'], 403);
        }

        $final_user = Auth::user();

        // login event
        event(new UserLogEvent('login', $final_user));

        // redirect if needed
        if (!str_contains(Route::current()->uri, 'api/v1')) {
            return response([
                'token' => $final_user->createToken('authToken')->plainTextToken,
                'mode' => 'reload',
                'route' => redirect()->intended('/' . $final_user->group)->getTargetUrl()
            ], 200);
        }


        $final_user = User::where('mobile', $request->mobile)
            ->where('auth_status', 'n')
            ->first();

        return response([
            'data' => [
                'user' => [
                    'id' => $final_user->id,
                    'role_id' => $final_user->role_id,
                    'name' => $final_user->name,
                    'active' => $final_user->active,
                    'email' => $final_user->email,
                    'mobile' => $final_user->mobile,
                    'active_mobile' => $final_user->active_mobile,
                    'active_email' => $final_user->active_email,
                    'token' => $final_user->createToken('authToken')->plainTextToken,
                ],
            ],
            'details' => [],
        ], 200);
    }

    /**
     * @param $sent_at
     * @return float|int
     */
    public function checkSeconds($sent_at): float|int
    {
        $seconds = 0;
        $modified_date = Carbon::now()->subMinutes(3);
        if ($sent_at > Carbon::now()->subMinutes(3)) {
            $seconds = $modified_date->diffInSeconds($sent_at);
        }
        return $seconds;
    }

    /**
     * @param $mobile
     * @return Application|ResponseFactory|Response|int
     */
    public function sendOtpCode($mobile): Response|int|Application|ResponseFactory
    {
        if (request()->header('api-type') !== null && request()->header('api-type') == 'application') {
            $code = rand(1000, 9999);
        } else {
            $code = rand(1000, 9999);
        }

        if (!Helper::sendOTPByTemplate('ITBLogin', $mobile, null, ['token' => $code])) {
            return response(['message' => 'خطا در انجام عملیات!'], 500);
        }
        return $code;
    }
}
