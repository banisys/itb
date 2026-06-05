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
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Models\State;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use Illuminate\Foundation\Application as Application1;

/**
 * Class StateSellersController
 * @package App\Http\Controllers\Site
 */
class StateSellersController extends SiteController
{

    use GetCategoriesTrait;
    use GetActiveSellersCountTrait;
    use GetGuarantiesTrait;


    /**
     * @param $request
     * @param $state_alias
     * @return mixed
     */
    public static function siteStateSellersControllerData($request, $state_alias): mixed
    {
        // Get route
        $route = Route::current();

        // get cache_key
        $params = [
            'state_alias' => $state_alias,
        ];
        $cache_key = URL::signedRoute('site.state.sellers', $params);

        $cachetime_page = (int)Setting::get('cachetime.page');

        // Load page component
        $data = Cache::remember($cache_key, $cachetime_page, function () use ($cache_key, $route, $state_alias) {
            // Load page
            $page = Page::where('route_uri', '=', 'sellers/{state_alias}')->first();
            if (!$page)
                return null;

            // Load state
            $state = State::select('id', 'name', 'alias')
                ->where('alias', $state_alias)
                ->where('status', 'p')
                ->first();
            if (!$state)
                return null;

            // Load cities
            $cities = $state->cities()->select('id', 'name', 'state_id', 'alias')->get();

            // SEO
            $page->page_title = $page->page_title ? ($page->page_title . ' ' . $state->name) : $state->name;
            $page->page_title .= ' - ' . __('ITBazar');
            $page->meta_keywords = '';
            $page->meta_description = '';

            // Uses as h1 in page and breadcrumb
            $page->name = $page->label ? $page->label . ' ' . $state->name : $state->name;
            $page->title = $page->title ? $page->title . ' ' . $state->name : $state->name;


            // Load modules
            $modules = ModuleHelper::categoizeModulesByPosition($page, $route);


            // Return
            return [
                'page' => $page,
                //'sellers' => $sellers,
                'cities' => $cities,
                'state' => $state,
                'modules' => $modules,
            ];
        });

        if (!$data)
            abort(404);

        // load sellers
        $data['q'] = $request->input('q', '');
        $data['sellers'] = Helper::siteSellerControllerItems($request, $data['state']->id);
        $data['sellers']->withPath(route($route->getName(), ['state_alias' => $state_alias, 'q' => $data['q']]));


        // This needed for filtering only modules for current user and by random
        $data['modules'] = ModuleHelper::filterModules($data['modules']);

        // Canonical
        $data['canonical'] = route('site.state.sellers', ['state_alias' => $state_alias]);

        // Amp
        $data['amp'] = route('site.state.sellers.amp', ['state_alias' => $state_alias]);

        return $data;
    }

    /**
     * @param Request $request
     * @param $state_alias
     * @return false|Application|Factory|View|Application1|\stdClass|string
     */
    public function index(Request $request, $state_alias): Factory|View|Application1|bool|string|\stdClass|Application
    {
        $data = self::siteStateSellersControllerData($request, $state_alias);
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
        //dd($data['sellers'][1]->user);
        $data['categories'] = $this->getCategories();
        $data['active_sellers_count'] = $this->getActiveSellersCount();
        $data['guaranties_count'] = $this->getGuarantiesCount();
        $data['route_name'] = Route::currentRouteName();
        $data['route'] = Route::current();

        // run page-speed-log event just before rendering view
        event(new PageSpeedLogEvent('state'));

        return view('site.state.sellers', $data);
    }

    /**
     * @param Request $request
     * @param $state_alias
     * @return RedirectResponse
     */
    public function amp(Request $request, $state_alias): RedirectResponse
    {
        return redirect()->route('site.state.sellers', ['state_alias' => $state_alias], 301);

        /*$data = self::siteStateSellersControllerData($request, $state_alias);
        return view('site.state.sellers.amp', $data);*/
    }

    /**
     * @param Request $request
     * @param $state_id
     * @return RedirectResponse|Redirector
     */
    public function indexOldUrl(Request $request, $state_id): Redirector|RedirectResponse
    {
        $state = State::findOrFail($state_id);

        return redirect(route('site.state.sellers', ['state_alias' => $state->alias]), 301);
    }

}

