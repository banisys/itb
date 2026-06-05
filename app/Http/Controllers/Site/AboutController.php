<?php

namespace App\Http\Controllers\Site;

use App\Helpers\ModuleHelper;
use App\Http\Controllers\SiteController;
use App\Lib\Traits\GetActiveSellersCountTrait;
use App\Lib\Traits\GetCategoriesTrait;
use App\Lib\Traits\GetGuarantiesTrait;
use App\Models\Page;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * Class AboutController
 * @package App\Http\Controllers\Site
 */

class AboutController extends SiteController
{
    use GetCategoriesTrait;
    use GetGuarantiesTrait;
    use GetActiveSellersCountTrait;

    /**
     * @param Request $request
     * @return Redirector|View|RedirectResponse
     */
    public function about(Request $request): Redirector|View|RedirectResponse
    {
        // get cache_key
        $params = [];
        $cache_key = URL::signedRoute('site.about', $params);


        // Canonical
        $canonical = Str::lower(route('site.about'));

        // Get route
        $route = Route::current();
        if ($route->uri == '_20.aspx'){
            return redirect(route('site.about'),301);
        }
        // Load page component
        $data = Cache::remember($cache_key, 900, function () use ($cache_key, $route) {

            // Load page
            $page = Page::where('route_uri', $route->uri)->first();
            if (!$page)
                return null;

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

        $data['route'] = $route;
        // Canonical
        $data['canonical'] = $canonical;

        $data['categories'] = $this->getCategories();
        $data['active_sellers_count'] = $this->GetActiveSellersCount();
        $data['guaranties_count'] = $this->GetGuarantiesCount();
        // component_data, modules_data
        return view('site.about', $data);
    }

}
