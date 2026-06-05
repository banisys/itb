<?php

namespace App\Http\Controllers\Site;


use App\Models\File;
use App\Http\Controllers\SiteController;
use App\Models\ItTakhfifBanner;
use App\Models\Module;
use App\Models\Price;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use Illuminate\View\View;


/**
 * Class RedirectController
 * @package App\Http\Controllers\Site
 */
class RedirectController extends SiteController
{


    /**
     * @param Request $request
     * @param $id
     * @return Factory|View|null
     */
    public function buy(Request $request, $id): Factory|View|null
    {
        // Get route
        $route = Route::current();

        // get cache_key
        $params = [
            'id' => (integer)$id,
        ];
        $cache_key = URL::signedRoute('site.redirect.buy', $params);

        // Load page component
        $data = Cache::remember($cache_key, 900, function () use ($cache_key, $route, $id) {

            // find price
            $price = Price::findOrFail($id);

            if ($price->status <> 'p' || !$price->bot_url || !$price->user || !$price->user->seller) {
                return null;
            }

            // Return
            return [
                'url' => $price->bot_url,
                'page_title' => __('Buy From :n', ['n' => $price->user->seller->store_name])
            ];
        });

        if (!$data)
            return null;

        return view('html.redirect', $data);
    }


    /**
     * @param Request $request
     * @param $id
     * @return Application|Factory|View|null
     */
    public function banner(Request $request, $id): Factory|View|Application|null
    {
        // Get route
        $route = Route::current();

        // get cache_key
        $params = [
            'id' => (integer)$id,
        ];
        $cache_key = URL::signedRoute('site.redirect.banner', $params);

        // Load page component
        $data = Cache::remember($cache_key, 900, function () use ($cache_key, $route, $id) {
            // Get module
            $module = Module::findOrFail($id);


            if (!$module || $module->status <> 'p' || !$module->images()->count()) {
                return null;
            }

            $image = $module->images[0];

            // Return
            return [
                'url' => $image->link,
                'page_title' => __('Redirecting to seller site')
            ];
        });

        if (!$data)
            return null;

        return view('html.redirect', $data);
    }


    /**
     * @param Request $request
     * @param $id
     * @return Application|Factory|View|null
     */
    public function slider(Request $request, $id): Factory|View|Application|null
    {
        // Get route
        $route = Route::current();

        // get cache_key
        $params = [
            'id' => (integer)$id,
        ];
        $cache_key = URL::signedRoute('site.redirect.slider', $params);

        // Load page component
        $data = Cache::remember($cache_key, 900, function () use ($cache_key, $route, $id) {

            // find price
            $file = File::findOrFail($id);

            if (!$file->link || !$file->fileable || $file->fileable->status <> 'p' || !$file->fileable->widget ||
                !$file->fileable->widget->widgettype || $file->fileable->widget->widgettype->name !== 'slideshow') {
                return null;
            }

            $slide = $file;

            // Return
            return [
                'url' => $slide->link,
                'page_title' => __('Redirecting to seller site')
            ];
        });

        if (!$data)
            return null;

        return view('html.redirect', $data);
    }


    /**
     * @param Request $request
     * @param $id
     * @param $el
     * @return Application|Factory|View|null
     */
    public function offer(Request $request, $id, $el): Factory|View|Application|null
    {
        // Get route
        $route = Route::current();

        // get cache_key
        $params = [
            'id' => (integer)$id,
            'el' => $el,
        ];
        $cache_key = URL::signedRoute('site.redirect.offer', $params);

        // Load page component
        $data = Cache::remember($cache_key, 900, function () use ($cache_key, $route, $id, $el) {
            if (!in_array($el, ['green', 'orange', 'image'])) {
                return null;
            }

            // find offer
            $offer = ItTakhfifBanner::findOrFail($id);

            if ($offer->active == 0) {
                return null;
            }

            switch ($el) {
                case 'green':
                    $url = $offer->link_title;
                    break;
                case 'orange':
                    $url = $offer->link_owner;
                    break;
                case 'image':
                    $url = $offer->link_image;
                    break;
                default:
                    return null;
            }

            // Return
            return [
                'url' => $url,
                'page_title' => __('Redirecting to seller site')
            ];
        });

        if (!$data)
            return null;

        return view('html.redirect', $data);
    }
}

