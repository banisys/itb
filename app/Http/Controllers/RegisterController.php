<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Helpers\Helper;
use App\Http\Requests\Guest\SellerRequest;
use App\Http\Requests\Guest\UserRequest;
use App\Lib\Traits\GetActiveSellersCountTrait;
use App\Lib\Traits\GetCategoriesTrait;
use App\Mail\VerifyEmail;
use App\Models\Seller;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Cache;
use App\Models\Page;
use App\Helpers\ModuleHelper;
use App\Models\State;
use Illuminate\Support\Facades\URL;

/**
 * Class RegisterController
 * @package App\Http\Controllers
 */
class RegisterController extends SiteController
{

    use GetCategoriesTrait;
    use GetActiveSellersCountTrait;

    /**
     * @return View|array
     */
    public function user(): View|array
    {
        // Get route
        $route = Route::current();

        // get cache_key
        $params = [];
        $cache_key = URL::signedRoute('site.user.create', $params);

        // Load page component
        $data = Cache::remember($cache_key, 900, function () use ($route) {
            // Load page
            $page = Page::where('route_uri', 'register')->first();

            // Load modules
            $modules = ModuleHelper::categoizeModulesByPosition($page, $route);

            // get states
            $states = State::pluckGroupCities();

            // SEO
            $page->page_title = __('I am an user') . ' - ' . __('ITBazar');

            // Return
            return [
                'page' => $page,
                'states' => $states,
                'modules' => $modules,
                'captcha_form_id' => 'FormRegister',
            ];
        });

        if (!$data)
            abort(404);

        // This needed for filtering only modules for current user and by random
        $data['modules'] = ModuleHelper::filterModules($data['modules']);

        // Canonical
        $data['canonical'] = Str::lower(route('site.user.create'));

        $data['categories'] = $this->getCategories();
        $data['active_sellers_count'] = $this->getActiveSellersCount();

        // component_data, modules_data
        return view('auth.registerUser', $data);
    }


    /**
     * @return View
     */
    public function seller(): View
    {
        // Get route
        $route = Route::current();

        // get cache_key
        $params = [];
        $cache_key = URL::signedRoute('site.seller.create', $params);

        // Load page component
        $data = Cache::remember($cache_key, 900, function () use ($route) {
            // Load page
            $page = Page::where('route_uri', 'register')->first();

            // Load modules
            $modules = ModuleHelper::categoizeModulesByPosition($page, $route);

            // get states
            $states = State::pluckGroupCities();

            // SEO
            $page->page_title = __('I am a seller') . ' - ' . __('ITBazar');

            // Return
            return [
                'page' => $page,
                'states' => $states,
                'modules' => $modules,
                'captcha_form_id' => 'FormRegister',
                'pre_codes' => City::select('api_cities.id', 'api_states.code')
                    ->leftJoin('api_states', 'api_states.id', '=', 'api_cities.state_id')->get(),
            ];
        });


        if (!$data)
            abort(404);


        // This needed for filtering only modules for current user and by random
        $data['modules'] = ModuleHelper::filterModules($data['modules']);

        // Canonical
        $data['canonical'] = Str::lower(route('site.seller.create'));

        $data['categories'] = $this->getCategories();
        $data['active_sellers_count'] = $this->getActiveSellersCount();

        // component_data, modules_data
        return view('auth.registerSeller', $data);
    }


    /**
     * @param Request $request
     * @param $code
     * @return RedirectResponse
     */
    public function verifyEmail(Request $request, $code): RedirectResponse
    {
        $email = $request->input('email', null);
        $user = User::where('email', $email)->first();
        if (!$user) {
            return redirect()->route('login')->with('warning', 'لینک معتبر نیست!');
        }

        // User allready activated
        if ($user->active === 1) {
            return redirect()->route('login')->with('info', 'حساب کاربری شما قبلا فعال شده است. می توانید با ایمیل و رمز عبورتان وارد شوید.');
        }

        // User allready activated
        if ($user->active === 0) {
            return redirect()->route('login')->with('danger', 'حساب کاربری شما محدود شده است!');
        }

        // Activate user
        if ($user->activation_code === $code) {
            $user->activation_code = null;
            $user->active_email = 1;

            if ($user->active_mobile === 1) {
                $user->active = 1;
            }
            $user->save();

            return redirect()->route('login')->with('success', 'حساب کاربری شما با موفقیت فعال شد. حالا می توانید با ایمیل و رمز عبورتان وارد شوید.');
        }
        return redirect()->route('login')->with('warning', 'لینک معتبر نیست!');
    }

    /**
     * @param Request $request
     * @return RedirectResponse
     */
    public function activateAccount(Request $request): RedirectResponse
    {
        $activation_code = $request->input('activation_code');
        $email = $request->input('email');

        $user = User::where('email', $email)->first();
        if (!$user) {
            return redirect()->route('verify.email')->with('danger', 'The code is not valid!');
        }

        // User allready activated
        if ($user->active !== 2) {
            return redirect()->route('login')->with('success', 'Your account allready activated, you can login with your password.');
        }

        // Activate user
        if ($user->activation_code == $activation_code) {
            $user->activation_code = '';
            $user->active = 1;
            $user->save();
            return redirect()->route('login')->with('success', 'Your account successfully activated, now you can login with your password.');
        }

        return redirect()->route('verify.email')->with('danger', 'The code is not valid!');
    }


    /**
     * @param UserRequest $request
     * @return RedirectResponse
     */
    public function storeUser(UserRequest $request): RedirectResponse
    {
        // Get request data
        $data = $request->only('name', 'email', 'mobile', 'city_id', 'gender', 'birth_date',
            'password');

        if ($data['gender'] && $data['gender'] !== 'male')
            $data['gender'] = 'female';

        $data['password'] = bcrypt($data['password']);

        // Create user
        $data['active'] = 2;
        $data['activation_code'] = User::createActivationCode();
        $data['role_id'] = 3;
        $user = User::create($data);

        // Send activation code to user email
        Mail::to($user->email)->send(new VerifyEmail($user));

        return redirect()->route('login')
            ->with('info', 'حساب کاربری شما با موفقیت ایجاد شد. یک ایمیل حاوی لینک فعال سازی، به ایمیل' . ' ' . $data['email'] . ' ' .
                'ارسال گردید. لازم است روی لینک ارسال شده به ایمیلتان کلیک کنید. اگر ایمیلی دریافت نکردید پوشه اسپم را چک کنید.');
    }

    /**
     * @param SellerRequest $request
     * @return RedirectResponse
     */
    public function storeSeller(SellerRequest $request): RedirectResponse
    {
        // Get request data
        $data = $request->only('name', 'email', 'mobile', 'mobile_public', 'city_id', 'gender', 'birth_date',
            'password', 'store_name', 'manager_name', 'manager_email', 'tel', 'fax', 'pre_tel', 'pre_fax',
            'address', 'activity_description', 'website', 'telegram', 'linkedin', 'instagram');

        if ($data['gender'] && $data['gender'] !== 'male')
            $data['gender'] = 'female';

        $data['password'] = bcrypt($data['password']);

        // Create user
        $data['active'] = 2;
        $data['activation_code'] = User::createActivationCode();
        $data['role_id'] = 2;
        $user = User::create($data);
        $data['user_id'] = $user->id;

        // Create seller
        $data['alias'] = Helper::generateSellerAlias();
        $data['prices_count'] = Setting::get('prices.count', 300);
        $data['website'] = trim($data['website'], '/');
        $data['basket'] = 'r';
        Seller::create($data);

        // Send activation code to user email
        Mail::to($user->email)->send(new VerifyEmail($user));

        return redirect()->route('login')
            ->with('info', 'حساب کاربری شما با موفقیت ایجاد شد. یک ایمیل حاوی لینک فعال سازی، به ایمیل' . ' ' . $data['email'] . ' ' .
                'ارسال گردید. لازم است روی لینک ارسال شده به ایمیلتان کلیک کنید. اگر ایمیلی دریافت نکردید پوشه اسپم را چک کنید.');
    }

}
