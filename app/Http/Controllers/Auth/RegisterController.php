<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\SiteController;
use App\Http\Middleware\CheckLockDashboard;
use App\Lib\Traits\GetPageTrait;
use App\Models\Page;
use App\Helpers\ModuleHelper;
use App\Models\User;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\URL;

/**
 * Class RegisterController
 * @package App\Http\Controllers\Auth
 */
class RegisterController extends SiteController
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;
    use GetPageTrait;

    /**
     * Where to redirect users after registration.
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
        parent::__construct();

        $this->middleware('guest');
        $this->middleware(CheckLockDashboard::class)->only('showRegistrationForm');
    }


    /**
     * @param array $data
     * @return mixed
     */
    protected function validator(array $data): mixed
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:api_users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return User
     */
    protected function create(array $data): User
    {
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);
    }

    /**
     * @return Application|Factory|View
     */
    public function showRegistrationForm(): View|Factory|Application
    {
        $route_name = 'register';
        $route_params = [];
        $cache_key = URL::signedRoute($route_name, $route_params);

        // page
        $page = $this->getPage($cache_key);

        $data = [
            'page' => $page,
        ];

        return view('site.register', $data);
    }


    /**
     * @return Application|Factory|View
     */
    public function showRegistrationForm1(): View|Factory|Application
    {
        // Get route
        $route = Route::current();


        // get cache_key
        $params = [];
        $cache_key = URL::signedRoute('register', $params);


        // Load page component
        $data = Cache::remember($cache_key, 900, function () use ($route) {
            // Load page
            $page = Page::where('route_uri', 'register')->first();


            // Load modules
            $modules = ModuleHelper::categoizeModulesByPosition($page, $route);


            // SEO
            $page->page_title = __('Register') . ' - ' . __('ITBazar');


            // Return
            return [
                'page' => $page,
                'modules' => $modules,
            ];
        });


        if (!$data)
            abort(404);


        // This needed for filtering only modules for current user and by random
        $data['modules'] = ModuleHelper::filterModules($data['modules']);

        // Canonical
        $data['canonical'] = Str::lower(route('register'));


        // component_data, modules_data
        return view('auth.register', $data);
    }



}
