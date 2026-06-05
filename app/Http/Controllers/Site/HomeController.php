<?php

namespace App\Http\Controllers\Site;

use App\Events\PageSpeedLogEvent;
use App\Helpers\Helper;
use App\Helpers\ModuleHelper;
use App\Http\Controllers\SiteController;
use App\Lib\Traits\GetActiveSellersCountTrait;
use App\Lib\Traits\GetBannersTrait;
use App\Lib\Traits\GetCategoriesTrait;
use App\Lib\Traits\GetCategoryTrait;
use App\Lib\Traits\GetGuarantiesTrait;
use App\Lib\Traits\GetHeadLinksTrait;
use App\Lib\Traits\GetModulesTrait;
use App\Lib\Traits\GetNewProductsTrait;
use App\Lib\Traits\GetPageTrait;
use App\Lib\Traits\GetPricesListLinksTrait;
use App\Lib\Traits\GetPricesTrait;
use App\Lib\Traits\GetProductTrait;
use App\Lib\Traits\GetRelatedArticlesTrait;
use App\Lib\Traits\GetRelatedProductsTrait;
use App\Lib\Traits\GetSellersProductsUpdatesTrait;
use App\Lib\Traits\GetTopProductsTrait;
use App\Lib\Traits\GetWidgetTrait;
use App\Lib\Traits\GetWonderSuggestionsTrait;
use App\Models\Category;
use App\Models\Page;
use App\Models\SbBotlog;
use App\Models\SbToken;
use App\Models\Setting;
use FFMpeg\Coordinate\Dimension;
use FFMpeg\Format\Video\WebM;
use FFMpeg\Format\Video\X264;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Illuminate\View\View;
use App\Lib\Traits\GetItTakhfifBannersTrait;
use ProtoneMedia\LaravelFFMpeg\Support\FFMpeg;

/**
 * Class HomeController
 * @package App\Http\Controllers\Site
 */
class HomeController extends SiteController
{

    use GetCategoriesTrait;
    use GetActiveSellersCountTrait;
    use GetPricesListLinksTrait;
    use GetTopProductsTrait;
    use GetNewProductsTrait;
    use GetSellersProductsUpdatesTrait;
    use GetWonderSuggestionsTrait;
    use GetModulesTrait;
    use GetPageTrait;
    use GetBannersTrait;
    use GetCategoryTrait;
    use GetProductTrait;
    use GetRelatedArticlesTrait;
    use GetPricesTrait;
    use GetHeadLinksTrait;
    use GetRelatedProductsTrait;
    use GetGuarantiesTrait;
    use GetItTakhfifBannersTrait;
    use GetWidgetTrait;

    /**
     * @param Request $request
     * @return JsonResponse|View
     */
    public function index(Request $request): JsonResponse|View
    {
        $route = Route::current();
        $route_name = $route->getName();
        $route_params = $route->parameters();

        $cacheKey = URL::signedRoute($route_name, $route_params);

        // page
        $page = $this->getPage($cacheKey);


        // ajax for banners
        if ($request->wantsJson()) {
            if (!$modules = $this->getBanners($cacheKey, $page)) {
                return response()->json([], 500);
            }

            return response()->json(['modules' => $modules], 200);
        }

        /*$popular_products = Cache::remember('site.home.popular_products', 900, function () {
            return $this->getPopularProducts('site');
        });*/

        //dd($popular_products);

        $popular_products = $this->getPopularProducts();
        //dd($popular_products);

        $shuffle = function (&$instance) {
            $instance = $instance->shuffle();
            $temp = new Collection();
            foreach ($instance as $item) {
                $item['products'] = $item['products']->shuffle();
                $temp->push($item);
            }
            $instance = $temp;
        };
        $shuffle($popular_products['pinned']);
        $shuffle($popular_products['unpinned']);

        $newest_products = $this->getNewestProducts(20)->shuffle();
        $best_selling_products = $this->getBestSellingProducts(20)->shuffle();

        //dd($this->getTopProducts());

        $data = [
            'popular_products' => $popular_products,
            'best_selling_products' => $best_selling_products,
            'newest_products' => $newest_products,
            'shortcuts_category_brand' => $this->getImageShortcutsCategoryBrand(),
            'user' => Auth::user(),
            'page' => $page,
            'canonical' => Str::lower(route($route_name, $route_params)),
            'route' => $route,
            'active_sellers_count' => $this->getActiveSellersCount(),
            'guaranties_count' => $this->getGuarantiesCount(),
            //'modules' => $this->getModules($cacheKey, $page),
            'it_takhfif_banners' => $this->getItTakhfifBanners($page->id),
            'is_desktop' => Helper::device('isDesktop'),

            //'top_products' => $this->getTopProducts(),
            //'new_products' => $this->getNewProducts(),
            //'prices_list_links' => $this->getPricesListLinks(),
            //'today' => Jalalian::now(),
            //'categories' => $this->getCategories(),
            'mobile_categories' => $this->getMobileCategories(),
        ];

        //dd($cacheKey);

        //dd($data['popular_products']['pinned'][0]['products']);

        // run page-speed-log event just before rendering view
        event(new PageSpeedLogEvent('home'));

        //dd($data);

        return view('site.new.index', $data);
    }

    /**
     * @return array
     * January 29, 2024
     */
    private function getPopularProducts(): array
    {
        return Cache::remember('home.popular', 900, function () {
            $result = [
                'pinned' => null,
                'unpinned' => null,
                'setting' => null
            ];

            // get settings
            if (!$widget_popular_products_setting = Setting::get('widget.popular.products', null)) {
                abort(500, 'widget.popular.products setting not sets!');
            }
            $widget_popular_products_setting = json_decode($widget_popular_products_setting, true);

            $result['setting']['pinned_count'] = $widget_popular_products_setting['pinned_count'];
            $result['setting']['unpinned_count'] = $widget_popular_products_setting['unpinned_count'];
            $result['setting']['pinned_items_count'] = $widget_popular_products_setting['pinned_items_count'];
            $result['setting']['unpinned_items_count'] = $widget_popular_products_setting['unpinned_items_count'];

            $types = ['pinned', 'unpinned'];
            foreach ($types as $type) {
                $selected_category_ids = array_map(function ($cat) {
                    return $cat['id'];
                }, $widget_popular_products_setting["{$type}_selected_categories"]);

                $result[$type] = Category::select(['id', 'name'])
                    ->whereIn('api_categories.id', $selected_category_ids)
                    ->take($widget_popular_products_setting["{$type}_count"])
                    ->get();

                foreach ($result[$type] as &$category) {
                    $category->products = $category->getLimitedProducts(10);
                    foreach ($category->products as $product) {
                        $min = $product->minimumPriceAll();
                        $product->amount = $min ? $min->amount : 0;
                    }
                }
            }

            return $result;
        });
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function storeReport(Request $request): JsonResponse
    {
        $itb_token = $request->input('itb_token', null);

        $validRequest = false;
        if (SbToken::where('token', $itb_token)->count()) {
            $itb_log = $request->input('itb_log', null);

            SbBotlog::create([
                'text' => $itb_log
            ]);
            $validRequest = true;
        }

        return response()->json($validRequest, 403);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function getValidity(Request $request): JsonResponse
    {
        if (SbToken::where('token', $request->input('itb_token', null))->count()) {
            return response()->json([], 200);
        }

        return response()->json([], 403);
    }


    /**
     * @param Request $request
     * @return RedirectResponse
     */
    public function test1(Request $request): RedirectResponse
    {
        $mp4Format = (new X264)->setKiloBitrate(32);
        $webmFormat = (new WebM);//->setKiloBitrate(32);

        $path = 'public/video-test';
        $width = 810;
        $ratio = 6.75;


        // Mp4
        FFMpeg::fromDisk('local')
            ->open($path . '/' . '03.gif')
            ->addFilter(function ($filters) use ($width, $ratio) {
                $filters->resize(new Dimension($width, (int)($width / $ratio)));
            })
            ->export()
            ->toDisk('local')
            ->inFormat($mp4Format)
            ->save($path . '/' . 'video.mp4');

        // Webm
        FFMpeg::fromDisk('local')
            ->open($path . '/' . 'video.mp4')
            ->addFilter(function ($filters) use ($width, $ratio) {
                $filters->resize(new Dimension($width, (int)($width / $ratio)));
            })
            ->export()
            ->toDisk('local')
            ->inFormat($webmFormat)
            ->save($path . '/' . 'video.webm');

        return redirect()->route('site.test');
    }

    /**
     * @param Request $request
     * @return View|null
     */
    public function itagahi(Request $request): View|null
    {
        $route = Route::current();

        // Load page
        $page = Page::where('route_uri', $route->uri)->first();
        if (!$page)
            return null;

        // Load modules
        $modules = ModuleHelper::categoizeModulesByPosition($page, $route);

        $data = [
            'route' => $route,
            'page' => $page,
            'modules' => $modules,
            'categories' => $this->getCategories(),
            'active_sellers_count' => $this->getActiveSellersCount(),
            'it_takhfif_banners' => $this->getItTakhfifBanners($page->id),
        ];

        return view('site.itagahi', $data);
    }

    /**
     * @param Request $request
     * @return Application|\Illuminate\Foundation\Application|RedirectResponse|Redirector
     */
    public function tariff(Request $request): \Illuminate\Foundation\Application|Redirector|RedirectResponse|Application
    {
        return redirect(route('site.tariff'), 301);
    }

    /**
     * @param Request $request
     * @return View|null
     */
    public function gift(Request $request): View|null
    {
        $route = Route::current();

        // Load page
        $page = Page::where('route_uri', 'tariff')->first();
        if (!$page)
            return null;

        // Load modules
        $modules = ModuleHelper::categoizeModulesByPosition($page, $route);

        $data = [
            'route' => $route,
            'page' => $page,
            'modules' => $modules,
            'categories' => $this->getCategories(),
            'active_sellers_count' => $this->getActiveSellersCount(),
            'it_takhfif_banners' => $this->getItTakhfifBanners($page->id),
        ];

        return view('site.tariff', $data);
    }
}
