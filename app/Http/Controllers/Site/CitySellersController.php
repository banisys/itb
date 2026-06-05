<?php

namespace App\Http\Controllers\Site;

use App\Events\PageSpeedLogEvent;
use App\Helpers\Helper;
use App\Helpers\ModuleHelper;
use App\Http\Controllers\SiteController;
use App\Lib\Traits\GetActiveSellersCountTrait;
use App\Lib\Traits\GetCategoriesTrait;
use App\Lib\Traits\GetGuarantiesTrait;
use App\Models\Page;
use App\Models\Setting;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Models\State;
use App\Models\City;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use Illuminate\View\View;
use Illuminate\Contracts\View\View as View1;
use Illuminate\Foundation\Application as Application1;


/**
 * Class CitySellersController
 * @package App\Http\Controllers\Site
 */
class CitySellersController extends SiteController
{

    use GetCategoriesTrait;
    use GetActiveSellersCountTrait;
    use GetGuarantiesTrait;


    /**
     * @param Request $request
     * @param $state_id
     * @param $city_id
     * @return RedirectResponse|Redirector
     */
    public function indexOldUrl(Request $request, $state_id, $city_id): Redirector|RedirectResponse
    {
        $state = State::findOrFail($state_id);
        $city = City::findOrFail($city_id);

        return redirect(route('site.city.sellers', ['state_alias' => $state->alias, 'city_alias' => $city->alias]), 301);
    }

    /**
     * @param Request $request
     * @param $state_alias
     * @param $city_alias
     * @return false|Application|Factory|View1|Application1|\stdClass|string
     */
    public function index(Request $request, $state_alias, $city_alias): Factory|View1|Application1|bool|string|\stdClass|Application
    {
        $data = self::siteCitySellersControllerData($request, $state_alias, $city_alias);
        if ($request->ctrl === 'ajax.banners') {
            $pos = $request->input('position', null);
            $result = new \stdClass();
            $result->items = [];
            if (!in_array($pos, ['position-12', 'position-14', 'position-15'])) {
                return json_encode($result);
            }
            $result->modules = isset($data['modules'][$pos]) && isset($data['modules'][$pos][0]) ? [$data['modules'][$pos][0]->image] : [];
            return $result;
        }
        $data['categories'] = $this->getCategories();
        $data['active_sellers_count'] = $this->getActiveSellersCount();
        $data['guaranties_count'] = $this->getGuarantiesCount();
        $data['route_name'] = Route::currentRouteName();
        $data['route'] = Route::current();

        // run page-speed-log event just before rendering view
        event(new PageSpeedLogEvent('city'));

        return view('site.city.sellers', $data);
    }

    /**
     * @param Request $request
     * @param $state_alias
     * @param $city_alias
     * @return RedirectResponse
     */
    public function amp(Request $request, $state_alias, $city_alias): RedirectResponse
    {
        return redirect()->route('site.city.sellers',
            ['state_alias' => $state_alias, 'city_alias' => $city_alias], 301);

        /*$data = self::siteCitySellersControllerData($request, $state_alias, $city_alias);
        return view('site.city.sellers.amp', $data);*/
    }

    /**
     * @param $request
     * @param $state_alias
     * @param $city_alias
     * @return mixed
     */
    public static function siteCitySellersControllerData($request, $state_alias, $city_alias): mixed
    {
        // Get route
        $route = Route::current();
        // get cache_key
        $params = [
            'state_alias' => $state_alias,
            'city_alias' => $city_alias,
        ];
        $cache_key = URL::signedRoute('site.city.sellers', $params);
        $cachetime_page = (int)Setting::get('cachetime.page');

        // Load page component
        $data = Cache::remember($cache_key, $cachetime_page, function () use ($cache_key, $route, $state_alias, $city_alias) {
            // Load page
            $page = Page::where('route_uri', '=', 'sellers/{state_alias}/{city_alias}')->first();
            if (!$page)
                return null;

            // Load city
            $city = City::select('id', 'name', 'alias')
                ->where('alias', $city_alias)
                ->where('status', 'p')
                ->first();
            if (!$city)
                return null;

            // Load state
            $state = State::select('id', 'name', 'alias')
                ->where('alias', $state_alias)
                ->where('status', 'p')
                ->first();
            if (!$state)
                return null;

            // SEO
            $page->page_title = $page->page_title ? ($page->page_title . ' ' . $city->name) : $city->name;
            $page->page_title .= ' - ' . __('ITBazar');
            $page->meta_keywords = '';
            $page->meta_description = '';

            // Uses as h1 in page and breadcrumb
            $page->name = $page->label ? $page->label . ' ' . $city->name : $city->name;
            $page->parent->name = $page->parent->label ? $page->parent->label . ' ' . $state->name : $state->name;
            $page->title = $page->title ? $page->title . ' ' . $city->name : $city->name;

            // Load modules
            $modules = ModuleHelper::categoizeModulesByPosition($page, $route);

            // Return
            return [
                'page' => $page,
                // 'sellers' => $sellers,
                'state' => $state,
                'city' => $city,
                'modules' => $modules,
            ];
        });

        if (!$data)
            abort(404);

        // load sellers
        $data['q'] = $request->input('q', '');
        $data['sellers'] = Helper::siteSellerControllerItems($request, $data['state']->id, $data['city']->id);
        $data['sellers']->withPath(route($route->getName(), ['state_alias' => $state_alias, 'city_alias' => $city_alias, 'q' => $data['q']]));


        // This needed for filtering only modules for current user and by random
        $data['modules'] = ModuleHelper::filterModules($data['modules']);

        // Canonical
        $data['canonical'] = route('site.city.sellers',
            [
                'state_alias' => $state_alias,
                'city_alias' => $city_alias,
            ]
        );

        // Amp
        $data['amp'] = route('site.city.sellers.amp',
            [
                'state_alias' => $state_alias,
                'city_alias' => $city_alias,
            ]
        );

        return $data;
    }

}

