<?php

namespace App\Lib\Traits;

use App\Models\User;
use Carbon\Carbon;
use ErrorException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Trait VerifyTrait
 * @package App\Lib\Traits
 */
trait VerifyTrait
{

    use GetPageTrait;
    use ActivationCodeTrait;

    /**
     * @param Request $request
     * @return Factory|RedirectResponse|View
     */
    public function index(Request $request): Factory|View|RedirectResponse
    {
        $user = Auth::user();

        // if mobile and email activated then redirect to dashboard
        if ($user->active === 1) {
            return redirect()->route('site.home');
        }

        if ($user->active === 2 && $user->active_mobile === 1 && $user->active_email === 1) {
            $user->active = 1;
            $user->save();
            return redirect()->route('site.home');
        }


        $route_name = $user->group . '.index';
        $route_params = [];
        $cache_key = URL::signedRoute($route_name, $route_params);


        // page
        $page = $this->getPage($cache_key);
        $now = Carbon::now();


        if ($user->active_mobile || empty($user->mobile_activation_sent_at)) {
            $mobileActivationSeconds = 0;
        } else {
            $mobileActivationSeconds = Carbon::parse($user->mobile_activation_sent_at)->diffInSeconds($now);
            if ($mobileActivationSeconds > User::$MOBILE_ACTIVATION_EXP) {
                $mobileActivationSeconds = 0;
            } else {
                $mobileActivationSeconds = User::$MOBILE_ACTIVATION_EXP - $mobileActivationSeconds;
            }
        }


        if ($user->active_email || empty($user->email_activation_sent_at)) {
            $emailActivationSeconds = 0;
        } else {
            $emailActivationSeconds = Carbon::parse($user->email_activation_sent_at)->diffInSeconds($now);
            if ($emailActivationSeconds > User::$EMAIL_ACTIVATION_EXP) {
                $emailActivationSeconds = 0;
            } else {
                $emailActivationSeconds = User::$EMAIL_ACTIVATION_EXP - $emailActivationSeconds;
            }
        }


        $data = [
            'page' => $page,
            'user' => $user,
            'route' => Route::current(),
            'mobileActivationSeconds' => $mobileActivationSeconds,
            'emailActivationSeconds' => $emailActivationSeconds,
        ];

        //return view('site.test', $data);
        return view($user->group . '.verify', $data);
    }


    /**
     * @param Request $request
     * @return JsonResponse
     * @throws ErrorException
     */
    public function sendCode(Request $request): JsonResponse
    {
        $user = Auth::user();
        $type = $request->input('type', null);
        $mobile = $request->input('mobile', null);
        $now = Carbon::now();


        if ($user->activation_sent_times > 15) {
            $user->active = 0;
            $user->save();
            return response()->json(['message' => 'دسترسی شما محدود شد!'], 403);
        }


        switch ($type) {
            case 'mobile':
                $validatedData = $request->validate([
                    'mobile' => 'required|unique_mobile|size:11',
                ]);


                $user->mobile_activation_sent_at = $now->format('Y-m-d H:i:s');
                $user->mobile_activation_code = rand(1000, 9999);
                $user->activation_sent_times++;
                $user->mobile = $mobile;

                $user->save();

                $this->sendMobileActivationCode($user);

                $seconds = User::$MOBILE_ACTIVATION_EXP;
                break;
            case 'email':
                $user->email_activation_sent_at = $now->format('Y-m-d H:i:s');
                $user->activation_code = User::createActivationCode();
                $user->activation_sent_times++;
                $user->save();

                $this->sendEmailActivationCode($user);

                $seconds = User::$EMAIL_ACTIVATION_EXP;
                break;
            default:
                return response()->json(['message' => 'خطا!'], 500);
        }

        return response()->json(['user' => $user, 'seconds' => $seconds, 'message' => 'ارسال شد!'], 200);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function verify(Request $request): JsonResponse
    {
        $user = Auth::user();

        $type = $request->input('type', null);
        $code = $request->input('code', null);
        $mobile = $request->input('mobile', null);
        $changed = false;

        if ($user->verification_tries > 15) {
            $user->active = 0;
            $user->save();
            return response()->json(['message' => 'دسترسی شما محدود شد!'], 403);
        }

        //echo $user->mobile_activation_code . ' - ' . $code;exit;
        switch ($type) {
            case 'mobile':
                $validatedData = $request->validate([
                    'mobile' => 'required|unique_mobile|size:11',
                    'code' => 'required'
                ]);


                if ($user->mobile == $mobile && $user->mobile_activation_code == $code) {
                    $user->mobile_activation_code = null;
                    $user->active_mobile = 1;
                    $changed = true;
                } else {
                    $user->verification_tries++;
                    $user->save();
                    return response()->json(['message' => 'کد ارسالی صحیح نیست!'], 500);
                }
                break;
            case 'email':
                $validatedData = $request->validate([
                    'code' => 'required'
                ]);


                if ($user->activation_code == $code) {
                    $user->activation_code = null;
                    $user->active_email = 1;
                    $changed = true;
                } else {
                    $user->verification_tries++;
                    $user->save();
                    return response()->json(['message' => 'کد ارسالی صحیح نیست!'], 500);
                }
                break;
            default:
                return response()->json(['message' => 'خطا!'], 500);
        }

        if ($user->active_email === 1 && $user->active_mobile === 1 && $user->active === 2) {
            $user->active = 1;
            $changed = true;
        }


        if ($changed) {
            $user->save();
        }


        return response()->json(['user' => $user, 'message' => 'با موفقیت تایید شد!'], 200);
    }

}
