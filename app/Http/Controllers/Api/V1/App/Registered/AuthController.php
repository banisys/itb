<?php

namespace App\Http\Controllers\Api\V1\App\Registered;

use App\Http\Controllers\Controller;
use App\Lib\Traits\ActivationCodeTrait;
use App\Mail\NewVerifyEmail;
use App\Mail\VerifyEmail;
use App\Notifications\AdminMessage;
use App\Rules\XSS;
use App\Models\Setting;
use App\Models\TempUser;
use App\Models\User;
use Carbon\Carbon;
use Curl\Curl;
use Error;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\Routing\ResponseFactory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    use ActivationCodeTrait;

    public function me(Request $request)
    {
        $user = Auth::user();
        return response([
            'data' => [
                'user' => [
                    'name' => $user->name,
                    'active' => $user->active,
                    'email' => $user->email,
                    'mobile' => $user->mobile,
                    'active_mobile' => $user->active_mobile,
                    'active_email' => $user->active_email,
                    'token' => explode(' ',$request->header('Authorization'))[1]
                ]
            ]
        ], 200);
    }

    public function editProfile(Request $request)
    {
        $user = User::find(Auth::user()->id);
        $data = $request->only('name');
        $subTime = Carbon::now()->subMinutes(3);
        if($request->mobile && trim($request->mobile) !== ''){

            $mobile = $request->mobile;
            $mobile_code = trim($request->mobile_code);
            if(!$mobile_code){
                Validator::make($request->all(), [
                    'mobile_code' => ['required', 'size:4'],
                    'mobile' => ['required', 'regex:/(09)[0-9]{9}/', 'size:11', new XSS()],
                ], [
                    'mobile_code.size' => 'کد ارسالی بایستی چهار رقم باشد',
                    'mobile.regex' => 'شماره موبایل نا معتبر است !',
                    'mobile.size' => 'شماره موبایل باید 11 نویسه باشذ !',
                ])->validate();
            }
            if(User::where('mobile',$mobile)->where('auth_status','n')->count()){
                return response(['message' => 'موبایل وارد شده متعلق به حساب کاربری فعال دیگری است'], 422);
            }
            if ($user->mobile_activation_sent_at > $subTime && $user->mobile_activation_code == $mobile_code) {
                $data['mobile'] = $mobile;
            }else{
                return response(['message' => 'کد نامعتبر است یا منقضی شده، لطفا مجددا امتحان فرمایید!'], 403);
            }
        }elseif($request->email && trim($request->email) !== ''){
            $email = $request->email;
            $email_code = trim($request->email_code);
            Validator::make($request->all(), [
                'email' => 'required|email',
                'email_code' => ['required', 'size:4'],
            ],[
                'email_code.size' => 'کد ارسالی بایستی چهار رقم باشد'
            ])->validate();
            if(User::where('email',$email)->where('auth_status','n')->count()){
                return response(['message' => 'ایمیل وارد شده متعلق به حساب کاربری فعال دیگری است'], 422);
            }
            if ($user->email_activation_sent_at > $subTime && $user->activation_code == $email_code) {
                $data['email'] = $email;
            }else{
                return response(['message' => 'کد نامعتبر است یا منقضی شده، لطفا مجددا امتحان فرمایید!'], 403);
            }
        }

        $user->update($data);

        return response()->json(['message' => 'حساب کاربری شما با موفقیت ویرایش شد'], 200);
    }
    public function getProfileVerifyCode(Request $request)
    {
        $user = User::find(Auth::user()->id);
        $now = Carbon::now();
        if(
            !$request->mobile && trim($request->mobile) == '' &&
            !$request->email && trim($request->email) == ''
        ) {
            return response()->json(['message' => 'ارسال ایمیل یا موبایل الزامی است'],422);
        }elseif ($request->mobile){

            Validator::make($request->all(), [
                'mobile' => ['required', 'regex:/(09)[0-9]{9}/', 'size:11', new XSS()]
            ], [
                'mobile.regex' => 'شماره موبایل نا معتبر است !',
                'mobile.size' => 'شماره موبایل باید 11 نویسه باشذ !',
            ])->validate();

            $mobile = $request->mobile;
            if(User::where('mobile',$mobile)->where('auth_status','n')->count()){
                return response(['message' => 'موبایل وارد شده متعلق به حساب کاربری فعال دیگری است'], 422);
            }
            $code = $this->sendOtpCode($mobile);
            $user->mobile_activation_code = $code;
            $user->mobile_activation_sent_at = $now;
            $user->save();
            return response()->json(['message' => "کد تایید به موبایل $mobile ارسال گردید"]);
        }elseif ($request->email){
            $email = $request->email;
            Validator::make($request->all(), [
                'email' => 'required|email'
            ])->validate();
            if(User::where('email',$email)->where('auth_status','n')->count()){
                return response(['message' => 'ایمیل وارد شده متعلق به حساب کاربری فعال دیگری است'], 422);
            }
            $email_code = rand(1000, 9999);
            $sendEmailUser = clone $user;
            $sendEmailUser->email = $email;

//            try {
//                Notification::send($sendEmailUser, new AdminMessage($email_code . 'کاربر گرامی کد اعتبار سنجی ایمیل شما عبارت است از : ', 'کد اعتبارسنجی ایمیل'));
//            }catch (Error $error){
//                return response()->json(['message' => "ارسال کد به ایمیل $email با مشکل مواجه شده است"]);
//            }
            $user->activation_code = $email_code;
            $user->email_activation_sent_at = $now;
            $user->save();

            Mail::to($email)->send(new newVerifyEmail($user));

            return response()->json(['message' => "کد تایید به ایمیل $email ارسال گردید"]);
        }
        return response()->json(['message' => 'خطا در ارسال کد'],401);
    }

//    /**
//     * @param $request
//     * @return Application|ResponseFactory|Response|int
//     */
//    public function codeSendingManagement($request): Response|int|Application|ResponseFactory
//    {
//        function sendCode($mobile): \Illuminate\Foundation\Application|Response|int|Application|ResponseFactory
//        {
//            //return rand(1000, 9999);
//            $code = rand(1000, 9999);
//            $data = [
//                'receptor' => $mobile,
//                'token' => $code,
//                'template' => 'ITBLogin',
//                'type' => 'sms',
//            ];
//            $curl = new Curl();
//            $api_key = Setting::get('sms.apikey');
//            $curl->setOpts([
//                CURLOPT_SSL_VERIFYPEER => false,
//                CURLOPT_SSL_VERIFYHOST => 0,
//            ]);
//            $res = $curl->post('https://api.kavenegar.com/v1/' . $api_key . '/verify/lookup.json', $data);
//            $res = json_decode(json_encode($res), true);
//            if (isset($res['return']['status']) && $res['return']['status'] === 200) {
//                return $code;
//            } else {
//                return response(['message' => 'خطا در انجام عملیات!'], 500);
//            }
//        }
//
//        $users = User::where('mobile', $request->mobile)->where('status', 'n');
//        $code = sendCode($request->mobile);
//        if (!is_numeric($code)) {
//            return $code;
//        }
//        if ($users->count() > 1) {
//            TempUser::where('mobile', $request->mobile)->delete();
//            TempUser::create([
//                'mobile' => $request->mobile,
//                //'email' => null,
//                'mobile_activation_code' => $code,
//                //'email_activation_code' =>  null,
//                'mobile_activation_sent_at' => Carbon::now(),
//                //'email_activation_sent_at' => null
//            ]);
//        } elseif ($users->count() === 1) {
//            $users->update([
//                'otp_code' => $code,
//                'otp_code_sent_at' => Carbon::now(),
//            ]);
//        } else {
//            User::create([
//                'mobile' => $request->mobile,
//                'otp_code' => $code,
//                'otp_code_sent_at' => Carbon::now(),
//            ]);
//        }
//        return response([], 200);
//    }
//
//    /**
//     * @param $request
//     * @return Application|ResponseFactory|JsonResponse|Response
//     */
//    public function abnormalAuthentication($request): Response|JsonResponse|Application|ResponseFactory
//    {
//        $temp_user = TempUser::where('mobile', $request->mobile)->first();
//        if (!$temp_user) {
//            abort(404);
//        }
//        $now = Carbon::now()->subMinutes(120);
//        if ($temp_user->mobile_activation_sent_at > $now && $temp_user->mobile_activation_code == $request->mobile_code) {
//            if ($request->email && !$request->email_code) {
//                $user = User::where('mobile', $request->mobile)->where('email', $request->email)->get();
//                if (!$user->count()) {
//                    abort(404);
//                }
//                $user[0]->channel = 'mail';
//                //<==
//                $email_code = rand(1000, 9999);
//                $temp_user->email = $request->email;
//                $temp_user->email_activation_code = $email_code;
//                $temp_user->mobile_activation_sent_at = Carbon::now();
//                $temp_user->email_activation_sent_at = Carbon::now();
//                $temp_user->save();
//                //<==
//                Notification::send($user, new AdminMessage($email_code . 'کاربر گرامی کد اعتبار سنجی ایمیل شما عبارت است از : ', 'کد اعتبارسنجی ایمیل'));
//                return response([], 200);
//            } else if ($request->email && $request->email_code) {
//                if ($temp_user->email_activation_sent_at > $now && $temp_user->email_activation_code == $request->email_code) {
//                    User::where('mobile', $request->mobile)->where('email', '!=', $request->email)->update(['status' => 's']);
//                    $final_user = User::where('mobile', $request->mobile)->where('email', $request->email)->first();
//                    //$final_user->mobile_activation_sent_at
//                    //$final_user->email_activation_sent_at
//                    $final_user->active_mobile = 1;
//                    $final_user->active_email = 1;
//                    $final_user->status = 'n';
//                    return response()->json([
//                        'data' => [
//                            'user' => [
//                                'id' => $final_user->id,
//                                'role_id' => $final_user->role_id,
//                                'name' => $final_user->name,
//                                'active' => $final_user->active,
//                                'email' => $final_user->email,
//                                'mobile' => $final_user->mobile,
//                                'active_mobile' => $final_user->active_mobile,
//                                'active_email' => $final_user->active_email,
//                                'token' => $final_user->createToken('authToken')->plainTextToken,
//                            ],
//                        ],
//                        'details' => [],
//                    ]);
//                } else {
//                    return response(['message' => 'کد ایمیل منقضی شده، لطفا مجددا امتحان فرمایید!'], 403);
//                }
//            } else {
//                return response()->json([
//                    'data' => [
//                        'emails' => User::where('mobile', $request->mobile)->pluck('email')->toArray(),
//                    ],
//                    'details' => [],
//                ]);
//            }
//        } else {
//            return response(['message' => 'کد موبایل منقضی شده، لطفا مجددا امتحان فرمایید!'], 403);
//        }
//    }
//
//    /**
//     * @param $request
//     * @return Application|ResponseFactory|JsonResponse|Response
//     */
//    public function normalAuthentication($request): Response|JsonResponse|Application|ResponseFactory
//    {
//        $user = User::where('mobile', $request->mobile)->where('status', 'n')->first();
//        $now = Carbon::now()->subMinutes(120);
//        if ($user->otp_code_sent_at > $now && $user->otp_code == $request->mobile_code) {
//            return response()->json([
//                'data' => [
//                    'user' => [
//                        'id' => $user->id,
//                        'role_id' => $user->role_id,
//                        'name' => $user->name,
//                        'active' => $user->active,
//                        'email' => $user->email,
//                        'mobile' => $user->mobile,
//                        'active_mobile' => $user->active_mobile,
//                        'active_email' => $user->active_email,
//                        'token' => $user->createToken('authToken')->plainTextToken,
//                    ],
//                ],
//                'details' => [],
//            ]);
//        } else {
//            return response(['message' => 'کد منقضی شده، لطفا مجددا امتحان فرمایید!'], 403);
//        }
//    }
//
//    /**
//     * @param $request
//     * @return Application|ResponseFactory|JsonResponse|Response|void
//     */
//    public function InfoGettingManagement($request)
//    {
//        $count = User::where('mobile', $request->mobile)->where('status', 'n')->count();
//        if ($count > 1) {
//            return $this->abnormalAuthentication($request);
//        } else if ($count === 1) {
//            return $this->normalAuthentication($request);
//        } else {
//            abort(404);
//        }
//    }
//
//    /**
//     * @param Request $request
//     * @return Application|ResponseFactory|JsonResponse|Response|int|null
//     * @throws ValidationException
//     */
//    public function loginOrRegister(Request $request): Response|JsonResponse|int|Application|ResponseFactory|null
//    {
//        $validator = Validator::make($request->all(), [
//            'mobile' => ['required', 'regex:/(09)[0-9]{9}/', 'size:11', new XSS()],
//        ]);
//        $validator->validate();
//        if ($request->mobile_code) {
//            return $this->InfoGettingManagement($request);
//        } else {
//            return $this->codeSendingManagement($request);
//        }
//    }


}