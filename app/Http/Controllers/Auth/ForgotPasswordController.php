<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\SiteController;
use App\Lib\Traits\GetPageTrait;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Auth\SendsPasswordResetEmails;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\URL;
use App\Models\Page;
use App\Helpers\ModuleHelper;
use Illuminate\Support\Str;

/**
 * Class ForgotPasswordController
 * @package App\Http\Controllers\Auth
 */
class ForgotPasswordController extends SiteController
{
    /*
    |--------------------------------------------------------------------------
    | Password Reset Controller
    |--------------------------------------------------------------------------
    |
    | This controller is responsible for handling password reset emails and
    | includes a trait which assists in sending these notifications from
    | your application to your users. Feel free to explore this trait.
    |
    */

    use SendsPasswordResetEmails;
    use GetPageTrait;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');

        parent::__construct();
    }

    /**
     * @return Application|Factory|View
     */
    public function showLinkRequestForm(): View|Factory|Application
    {
        $route_name = 'password.request';
        $route_params = [];
        $cache_key = URL::signedRoute($route_name, $route_params);

        // page
        $page = $this->getPage($cache_key);

        $data = [
            'page' => $page,
            'captcha_form_id' => 'FormPasswordEmail'
        ];


        // Canonical
        $data['canonical'] = Str::lower(route($route_name, $route_params));


        return view('site.passwords.email', $data);
    }

    /**
     * @return Application|Factory|View
     */
    public function showLinkRequestForm1(): View|Factory|Application
    {
        // Get route
        $route = Route::current();


        // get cache_key
        $params = [];
        $cache_key = URL::signedRoute('password.request', $params);



        // Load page component
        $data = Cache::remember($cache_key, 900, function () use ($route) {
            // Load page
            $page = Page::where('route_uri', 'password/reset')->first();


            // Load modules
            $modules = ModuleHelper::categoizeModulesByPosition($page, $route);


            // SEO
            $page->page_title = __('Reset Password') . ' - ' . __('ITBazar');


            // Return
            return [
                'page' => $page,
                'modules' => $modules,
                'captcha_form_id' => 'FormReset',
            ];
        });


        if (!$data)
            abort(404);


        // This needed for filtering only modules for current user and by random
        $data['modules'] = ModuleHelper::filterModules($data['modules']);

        // Canonical
        $data['canonical'] = Str::lower(route('password.request'));

        // component_data, modules_data
        return view('auth.passwords.email', $data);
    }

}
