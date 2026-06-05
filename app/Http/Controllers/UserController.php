<?php

namespace App\Http\Controllers;

use App\Http\Middleware\CheckActive;
use App\Http\Middleware\CheckForceLogout;
use App\Http\Middleware\CheckLockDashboard;
use App\Lib\Traits\CacheClearTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Cache;
use App\Helpers\ModuleHelper;
use App\Models\Page;
use App\Http\Middleware\CheckUser;
use App\Models\Setting;

class UserController extends Controller
{

    use CacheClearTrait;

    protected ?int $cachetime_price = null;
    protected ?int $cachetime_page = null;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware(['auth', CheckForceLogout::class, CheckUser::class, CheckActive::class, CheckLockDashboard::class]);

        $this->cachetime_price = (int) Setting::get('cachetime.price');
        $this->cachetime_page = (int) Setting::get('cachetime.page');
    }

    /**
     * @return string
     */
    protected function makeCacheKey(): string
    {
        return md5(url()->full());
    }

    /**
     * @param Request|null $request
     * @return mixed
     */
    protected function loadPage(Request $request = null): mixed
    {
        // Get route
        $route = Route::current();

        // get cache_key
        $cache_key = $this->makeCacheKey();


        // Load page component
        $data = Cache::remember($cache_key, 900, function () use ($route) {
            // Load page
            $page = Page::where('route_uri', 'user')->first();

            // Set page properties
            // todo

            // Load modules
            $modules = ModuleHelper::categoizeModulesByPosition($page, $route);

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


        return $data;
    }

}
