<?php

namespace App\Http\Controllers\User;

use App\Helpers\Helper;
use App\Http\Controllers\UserController;
use App\Lib\Traits\ActivationCodeTrait;
use App\Lib\Traits\GetStatesTrait;
use App\Models\Seller;
use App\Models\Setting;
use App\Models\User;
use App\Rules\XSS;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * Class RegisterController
 * @package App\Http\Controllers\Site
 */
class RegisterController extends UserController
{
    use GetStatesTrait, ActivationCodeTrait, ActivationCodeTrait;

    public function create()
    {
        $route_name = 'user.seller.create';
        $route_params = [];
        $data = ['captcha_form_id' => 'FormRegister', 'states' => $this->getStates(),];
        $data['canonical'] = Str::lower(route($route_name, $route_params));
        $user = Auth::user();
        $data['user'] = $user;
        return view('user.register.seller', $data);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:191', new XSS()],
            'email' => ['nullable', 'string', 'email', 'max:191', new XSS()],
            'city_id' => ['required', new XSS()],
            'store_name' => ['required', 'max:191', new XSS()],
            'telegram' => ['nullable', 'url', new XSS()],
            'linkedin' => ['nullable', 'url', new XSS()],
            'instagram' => ['nullable', 'url', new XSS()],
            'website' => ['nullable', 'url', new XSS()],
            'tel' => ['required', 'max:191', new XSS()],
            'address' => ['required', 'max:300', new XSS()],
            'agreement' => ['required', new XSS()],
            'gender' => [Rule::in(['male', 'female'])],
        ], [
            'mobile.max' => 'فیلد موبایل باید با صفر در ابتدای آن 11 کاراکتر باشد.',
            'mobile.min' => 'فیلد موبایل باید با صفر در ابتدای آن 11 کاراکتر باشد.',
            'agreement.required' => 'لطفا تفاهم نامه را مطالعه کرده و شرایط آن را بپذیرید!'
        ]);
        $user = Auth::user();
        $validator->sometimes('email', ['required', 'unique:api_users'], function ($input) use ($user) {
            if (!$user->email) {
                return true;
            }
            return false;
        });
        $validator->validate();
        // Get request data
        $data = $request->only('name', 'email', 'mobile', 'mobile_public', 'city_id', 'gender', 'birth_date',
            'password', 'store_name', 'manager_name', 'manager_email', 'tel', 'fax', 'pre_tel', 'pre_fax',
            'address', 'activity_description', 'website', 'telegram', 'linkedin', 'instagram', 'agreement');
        // Create user
        $data['role_id'] = 2;
        $data['user_id'] = $user->id;
        // Create seller
        $data['alias'] = Helper::generateSellerAlias();
        $data['prices_count'] = Setting::get('prices.count', 300);
        $data['website'] = trim($data['website'], '/');
        $data['basket'] = 'r';
        if (
            ($request->lat >= -90 && $request->lat <= 90) &&
            ($request->lon >= -180 && $request->lon <= 180)
        ) {
            $data['lat'] = $request->lat;
            $data['lon'] = $request->lon;
        }
        Seller::create($data);
        $user->city_id = $request->city_id;
        $user->name = $request->name;
        $user->birth_date = $request->birth_date;
        $user->gender = $request->gender;
        $user->mobile_public = $request->mobile_public;
        $user->role_id = 2;
        $user->email = !$user->email ? $request->email : $user->email;
        $user->save();
        //email => need refactor
        $user->email_activation_sent_at = Carbon::now()->format('Y-m-d H:i:s');
        $user->activation_code = User::createActivationCode();
        $user->activation_sent_times++;
        $user->save();
        $this->sendEmailActivationCode($user);
        return redirect()->route('seller.verify.index')
            ->with('info', 'حساب کاربری شما با موفقیت ایجاد شد. در این مرحله لازم است موبایل و ایمیل شما احراز هویت شود.');
    }

}
