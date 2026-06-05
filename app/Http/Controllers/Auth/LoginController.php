<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Middleware\CheckLockDashboard;
use App\Http\Requests\Guest\LoginRequest;
use App\Lib\Traits\CacheClearTrait;
use App\Lib\Traits\GetActiveSellersCountTrait;
use App\Lib\Traits\GetCategoriesTrait;
use App\Lib\Traits\GetPageTrait;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\URL;
use App\Models\Page;
use App\Helpers\ModuleHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;

/**
 * Class LoginController
 * @package App\Http\Controllers\Auth
 */
class LoginController extends Controller
{

    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;
    use GetCategoriesTrait;
    use GetActiveSellersCountTrait;
    use CacheClearTrait;
    use GetPageTrait;

    /**
     * Where to redirect users after login.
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
        $this->middleware('guest')->except('logout');
        $this->middleware(CheckLockDashboard::class)->only('showLoginForm');
    }

    /**
     * @return Application|Factory|View
     */
    public function showLoginForm(): View|Factory|Application
    {
        $route_name = 'login';
        $route_params = [];
        $cache_key = URL::signedRoute($route_name, $route_params);

        // page
        $page = $this->getPage($cache_key);

        //dd($page);
        $data = [
            'page' => $page,
            'captcha_form_id' => 'FormLogin'
        ];


        // Canonical
        $data['canonical'] = Str::lower(route($route_name, $route_params));


        return view('site.login', $data);
    }

    /**
     * @return Application|Factory|View
     */
    public function showLoginForm1(): View|Factory|Application
    {
        // Get route
        $route = Route::current();


        // get cache_key
        $params = [];
        $cache_key = URL::signedRoute('login', $params);


        // Load page component
        $data = Cache::remember($cache_key, 900, function () use ($route) {
            // Load page
            $page = Page::where('route_uri', 'login')->first();


            // Load modules
            $modules = ModuleHelper::categoizeModulesByPosition($page, $route);


            // SEO
            $page->page_title = __('Login') . ' - ' . __('ITBazar');


            // Return
            return [
                'page' => $page,
                'modules' => $modules,
                'captcha_form_id' => 'FormLogin',
            ];
        });



        if (!$data)
            abort(404);


        // This needed for filtering only modules for current user and by random
        $data['modules'] = ModuleHelper::filterModules($data['modules']);


        // Canonical
        $data['canonical'] = Str::lower(route('login'));
        $data['categories'] = $this->getCategories();
        $data['active_sellers_count'] = $this->getActiveSellersCount();

        // component_data, modules_data
        return view('auth.login', $data);
    }

    /**
     * @param LoginRequest $request
     * @return JsonResponse|RedirectResponse|Response
     * @throws ValidationException
     */
    public function login(LoginRequest $request): JsonResponse|Response|RedirectResponse
    {
        $user = DB::table('api_users')->where('email', $request->input('email'))->first();
        if ($user && !$user->password) {
            return redirect()->route('password.request')->with('info', __('For some security reasons, please change and recover your password!'));
        }


        $this->validateLogin($request);


        // If the class is using the ThrottlesLogins trait, we can automatically throttle
        // the login attempts for this application. We'll key this by the username and
        // the IP address of the client making these requests into this application.
        if (method_exists($this, 'hasTooManyLoginAttempts') &&
            $this->hasTooManyLoginAttempts($request)) {
            $this->fireLockoutEvent($request);

            return $this->sendLockoutResponse($request);
        }

        if ($this->attemptLogin($request)) {
            return $this->sendLoginResponse($request);
        }

        // If the login attempt was unsuccessful we will increment the number of attempts
        // to login and redirect the user back to the login form. Of course, when this
        // user surpasses their maximum number of attempts they will get locked out.
        $this->incrementLoginAttempts($request);

        return $this->sendFailedLoginResponse($request);
    }


}
