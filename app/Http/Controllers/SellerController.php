<?php

namespace App\Http\Controllers;


use App\Http\Middleware\CheckActive;
use App\Http\Middleware\CheckForceLogout;
use App\Http\Middleware\CheckLockDashboard;
use App\Lib\Traits\CacheClearTrait;
use App\Lib\Traits\GetActiveSellersCountTrait;
use App\Lib\Traits\GetCategoriesTrait;
use App\Lib\Traits\GetGuarantiesTrait;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Cache;
use App\Helpers\ModuleHelper;
use App\Models\Page;
use App\Http\Middleware\CheckSeller;
use App\Models\Setting;

/**
 * Class SellerController
 * @package App\Http\Controllers
 */
class SellerController extends Controller
{

    use GetCategoriesTrait;
    use GetActiveSellersCountTrait;
    use CacheClearTrait;
    use GetGuarantiesTrait;

    protected $cachetime_price = null;
    protected $cachetime_page = null;
    protected $model;
    protected $route;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware(['auth', CheckForceLogout::class, CheckSeller::class, CheckActive::class, CheckLockDashboard::class]);

        $this->cachetime_price = (int)Setting::get('cachetime.price');
        $this->cachetime_page = (int)Setting::get('cachetime.page');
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
     * @param string $route_uri
     * @return mixed
     */
    protected function loadPage(Request $request = null, string $route_uri = 'seller'): mixed
    {
        // Get route
        $route = Route::current();
        // get cache_key
        $cache_key = $this->makeCacheKey();
        // Load page component
        $data = Cache::remember($cache_key, 900, function () use ($route, $route_uri) {
            // Load page
            $page = Page::where('route_uri', $route_uri)->first();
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
        if (!$data) abort(404);
        // This needed for filtering only modules for current user and by random
        $data['modules'] = ModuleHelper::filterModules($data['modules']);
        $data['categories'] = $this->getCategories();
        $data['active_sellers_count'] = $this->getActiveSellersCount();
        $data['guaranties_count'] = $this->getGuarantiesCount();
        $data['route'] = Route::current();
        $data['cache_key'] = $cache_key;
        return $data;
    }

    /**
     * @param $request
     * @param $id
     * @param bool $new
     * @param string $extra_msg
     * @return RedirectResponse
     */
    protected function redirect($request, $id,bool $new = false,string $extra_msg = ''): RedirectResponse
    {
        $msg = 'Item updated successfully.';
        if ($new)
            $msg = 'Item created successfully.';

        $r = function ($p) use ($msg, $extra_msg) {
            $msg = $extra_msg ? $msg . ' ' . $extra_msg : $msg;
            return redirect()->route($p[0], $p[1])->with('success', $msg);
        };

        $i = $request->input('save');
        if ($i == 'apply') {
            return $r([$this->route . '.edit', [$id]]);
        } elseif ($i == 'save-new') {
            return $r([$this->route . '.create', null]);
        } else {
            return $r([$this->route . '.index', null]);
        }
    }

}
