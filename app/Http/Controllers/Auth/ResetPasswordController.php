<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\SiteController;
use App\Lib\Traits\GetPageTrait;
use Illuminate\Foundation\Auth\ResetsPasswords;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Cache;
use App\Helpers\ModuleHelper;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Illuminate\Contracts\View\Factory;
use Illuminate\View\View;

/**
 * Class ResetPasswordController
 * @package App\Http\Controllers\Auth
 */
class ResetPasswordController extends SiteController
{
    /*
    |--------------------------------------------------------------------------
    | Password Reset Controller
    |--------------------------------------------------------------------------
    |
    | This controller is responsible for handling password reset requests
    | and uses a simple trait to include this behavior. You're free to
    | explore this trait and override any methods you wish to tweak.
    |
    */

    use ResetsPasswords;
    use GetPageTrait;

    /**
     * Where to redirect users after resetting their password.
     *
     * @var string
     */
    protected string $redirectTo = '/home';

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
     * @param Request $request
     * @param null $token
     * @return Factory|View
     */
    public function showResetForm(Request $request, $token = null): Factory|View
    {
        $route_name = 'password.reset';
        $route_params = [
            'token' => $token,
        ];
        $cache_key = URL::signedRoute($route_name, $route_params);


        // page
        $page = $this->getPage($cache_key);


        $data = [
            'page' => $page,
            'token' => $token,
            'email' => $request->input('email', null),
            'captcha_form_id' => 'FormPasswordReset'
        ];


        // Canonical
        $data['canonical'] = Str::lower(route($route_name, $route_params));


        return view('site.passwords.reset', $data);
    }

    /**
     * @param Request $request
     * @param null $token
     * @return Factory|View
     * @deprecated
     */
    public function showResetForm1(Request $request, $token = null): Factory|View
    {

        // Get route
        $route = Route::current();

        // get cache_key
        $cache_key = url()->full();



        // Load page component
        $data = Cache::remember($cache_key, 900, function () use ($route) {
            // Load page
            $page = Page::where('route_uri', 'password/reset')->first();


            // Load modules
            $modules = ModuleHelper::categoizeModulesByPosition($page, $route);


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


        // component_data, modules_data
        return view('auth.passwords.reset', $data)->with(
            ['token' => $token, 'email' => $request->email]
        );
    }

}
