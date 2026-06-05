<?php

namespace App\Http\Controllers\Site;

use App\Events\PageSpeedLogEvent;
use App\Helpers\Helper;
use App\Helpers\ModuleHelper;
use App\Http\Controllers\SiteController;
use App\Lib\Traits\AddDateToPageTitleTrait;
use App\Lib\Traits\GetActiveSellersCountTrait;
use App\Lib\Traits\GetBannersTrait;
use App\Lib\Traits\GetBrandsTrait;
use App\Lib\Traits\GetCategoriesTrait;
use App\Lib\Traits\GetCategoryPricesTrait;
use App\Lib\Traits\GetCategoryTrait;
use App\Lib\Traits\GetGuarantiesTrait;
use App\Lib\Traits\GetHeadLinksTrait;
use App\Lib\Traits\GetNewProductsTrait;
use App\Lib\Traits\GetPageTrait;
use App\Lib\Traits\MakeBreadcrumbTrait;
use App\Lib\Traits\GetModulesTrait;
use App\Lib\Traits\GetRelatedArticlesTrait;
use App\Lib\Traits\GetTopProductsTrait;
use App\Lib\Traits\GetUrlMetaTrait;
use App\Models\Category;
use App\Models\Page;
use App\Models\Product;
use App\Models\Redirect;
use App\Models\Setting;
use Exception;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use Illuminate\View\View;
use Morilog\Jalali\Jalalian;

/**
 * Class CategoryPricesController
 * @package App\Http\Controllers\Site
 */
class CategoryPricesController extends SiteController
{
    use GetCategoriesTrait, GetActiveSellersCountTrait, GetModulesTrait, GetCategoryPricesTrait, GetHeadLinksTrait,
        GetBrandsTrait, AddDateToPageTitleTrait, GetTopProductsTrait, GetNewProductsTrait, GetCategoryTrait,
        GetPageTrait, GetBannersTrait, GetUrlMetaTrait, GetRelatedArticlesTrait, GetGuarantiesTrait;
    use MakeBreadcrumbTrait;


    /**
     * @param Request $request
     * @param $category_id
     * @param $category_alias
     * @return RedirectResponse
     */
    public function index(Request $request, $category_id, $category_alias): RedirectResponse
    {
        return redirect()->route('site.category.products', ['category_id' => $category_id]);

        /*
        if ($category_id == 391) {
            $r = str_replace(route('site.index') . '/', '', URL::current());
            $d = Redirect::get($r);

            if ($d) {
                return redirect(route('site.index') . '/' . $d, 301);
            }
        }

        $route = Route::current();
        $route_name = $route->getName();
        $route_params = $route->parameters();

        $ctrl = $request->input('ctrl', null);

        if ($ctrl) {
            return $this->preparePageData($request, $category_id, $category_alias);
        } else {
            $data = $this->preparePageData($request, $category_id, $category_alias);
            if (isset($data['products']) && $data['products']->currentPage() > $data['products']->lastPage()) {
                abort(404);
            }

            if (stripos($route_name, '.amp') !== false) {
                return view('site.new.category.prices.amp', $data);
            } else {
                // run page-speed-log event just before rendering view
                event(new PageSpeedLogEvent('category-prices'));

                return view('site.new.category.prices', $data);
            }
        }
        */
    }

    /**
     * @param Request $request
     * @param $category_id
     * @param $category_alias
     * @return array|JsonResponse|RedirectResponse|Redirector
     * @throws Exception
     */
    protected function preparePageData(Request $request, $category_id, $category_alias): JsonResponse|array|Redirector|RedirectResponse
    {
        $route = Route::current();
        $route_name = $route->getName();
        $route_params = $route->parameters();

        $cacheKey = URL::signedRoute($route_name, $route_params);

        $sort = (int) $request->input('sort', -3);
        if (!in_array($sort, [1, -1, -2, -3])) {
            $sort = -3;
        }
        $q = $request->input('q', null);


        // category
        $category = $this->getCategory($category_id);


        if (!$category) {
            abort(404);
        }


        // main categories must not have prices
        if (!$category->parent_id) {
            $r = str_replace(route('site.index') . '/', '', URL::current());
            $d = Redirect::get($r);

            if ($d) {
                return redirect(route('site.index') . '/' . $d, 301);
            }

            abort(404);
        }

        // correct category_alias
        $route->setParameter('category_alias', $category->alias);

        // urlmeta
        $urlmeta = $this->getUrlMeta('prices', $category->id);

        // page
        $page = $this->getPage($cacheKey, [
            'name' => $category->name,
            'title' => $category->name,
            'page_title' => ($urlmeta && $urlmeta->page_title) ? $urlmeta->page_title : $category->name,
            'meta_keywords' => $urlmeta ? $urlmeta->meta_keywords : '',
        ]);
        // ajax for banners & related_articles
        $ctrl = $request->input('ctrl', null);
        if ($request->wantsJson() && $ctrl) {
            $ctrl = explode('.', $ctrl);
            if (isset($ctrl[0]) && isset($ctrl[1]) && $ctrl[0] === 'ajax') {
                switch ($ctrl[1]) {
                    case 'banners':
                        $position = $request->input('position', null);
                        if ($position) {
                            if (!$modules = $this->getBanners($cacheKey, $page, $category)) {
                                $modules = [];
                            }

                            return response()->json([
                                'modules' => $modules,
                            ], 200);
                        }

                        break;
                    case 'articles':
                        return response()->json([
                            'related_articles' => $this->getRelatedArticles($category->id)
                        ], 200);

                        break;
                    default:
                        return response()->json([], 200);
                }
            }
        }

        // products
        $products = $this->getCategoryPrices($category_id);

        // meta description
        if($urlmeta && $urlmeta->meta_description) {
            $meta_description = $urlmeta->meta_description;
        } else {
            $meta_description = 'لیست قیمت ' . $category->name .
                ' در آی تی بازار روزانه توسط فروشگاه های اینترنتی و نمایندگی های فروش انواع ' . $category->name . ' به روزرسانی می گردد';
        }
        $format = ' صفحه %s از %s';
        $meta_description = $meta_description . sprintf($format, $products->currentPage(), $products->lastPage());
        $page->setAttribute('meta_description', $meta_description);

        // head_links
        $head_links = $this->getHeadLinks($products);

        // brands
        $brands = $this->getBrands($category->id);

        // brands_component_data
        $brands_component_data = [
            'category' => $category,
            'brand' => null,
            'brands' => $brands,
            'type' => 'prices',
            'class' => 'mb-5',
        ];
        $brands_count = $brands->where('prices_count','>',0)->count();

        $breadcrumb = $this->makeBreadcrumb($category,false,(stripos($route_name, '.amp') !== false) ? true : false);
        if ($brands_count <= 5) {
            $brands_component_data['title'] = 'لیست قیمت ' . $category->name . ' در برند های موجود';
        } else {
            $brands_component_data['title'] = 'لیست قیمت ' . $category->name . ' در ' . $brands_count . ' برند';
        }
        $brands_component_data['description'] = 'شما در حال مشاهده لیست قیمت ' . $category->name .
            ' هستید. جهت مشاهده لیست قیمت سایر برند های ' . $category->nickname_1 . ' روی نام برند مورد نظرتان کلیک نمایید.';

        $data = [
            'user' => Auth::user(),
            'page' => $page,
            'route' => $route,
            //'canonical' => route($route_name, $route_params),
            'amp' => route('site.category.prices.amp', $route_params),
            'categories' => $this->getCategories(),
            'active_sellers_count' => $this->getActiveSellersCount(),
            'guaranties_count' => $this->getGuarantiesCount(),
            'modules' => $this->getModules($cacheKey, $page, $category),
            'category' => $category,
            'products' => $products,
            'q' => $q,
            'sort' => $sort,
            'head_links' => $head_links,
            'brands' => $brands,
            'current_url' => route($route_name, $route_params),
            'top_products' => $this->getTopProducts($category->id),
            'new_products' => $this->getNewProducts($category->id),
            'urlmeta' => $urlmeta,
            'brands_component_data' => $brands_component_data,
            'breadcrumb' => $breadcrumb
        ];
        if ($products->count()) {
            // get the latest price
            $latest = Helper::calc_attribute_in_array($products->items(), 'last_price_updated_at', 'max');

            $this->addDateToPageTitle($page, $latest->last_price_updated_at);
        }
        return $data;
    }

    public static function siteCategoryPricesControllerItems(Request $request, $category_id, $category_alias, $per_page = null)
    {
        $cat_ids = [$category_id];
        $category = Category::where('status', 'p')->findOrFail($category_id);
        foreach ($category->descendants as $i => $cat) {
            if ($cat->status == 'p')
                $cat_ids[] = $cat->id;
            else
                break;
        }

        $ifQuery = 'bot_status = \'a\' and bot_url is not null and exists(select * from wp_api_bots AS b where b.user_id = user_id and b.status = \'a\' and b.active = 1)';

        return Product::select('id', 'name', 'robots')
            ->with(
                [
                    'minPrice' => function ($query) use ($ifQuery) {
                        $query->select('id', 'product_id', 'user_id', 'amount', 'url', 'bot_url', 'updated_at',
                            DB::raw('(select IF(' . $ifQuery . ', \'online\', \'offline\')) as type'));
                    },
                    'minPrice.user' => function ($query) {
                        $query->select('id', 'city_id');
                    },
                    'minPrice.user.city' => function ($query) {
                        $query->select('id', 'name');
                    },
                    'minPrice.user.seller' => function ($query) {
                        $query->select('id', 'user_id', 'store_name', 'alias', 'website', 'tel');
                    },
                ])
            ->whereHas('minPrice')
            ->whereIn('category_id', $cat_ids)
            ->where('status', 'p')
            ->orderBy('last_price_updated_at', 'desc')
            ->paginate(20);
    }

    public static function siteCategoryPricesControllerData(Request $request, $category_id, $category_alias)
    {
        // Get route
        $route = Route::current();

        // get cache_key
        $params = [
            'category_id' => (integer)$category_id,
            'category_alias' => $category_alias,
            'page' => (integer)$request->input('page', 1),
        ];
        $cache_key = URL::signedRoute('site.category.prices', $params);

        $cachetime_price = (int)Setting::get('cachetime.price');
        $cachetime_page = (int)Setting::get('cachetime.page');

        // Load page component
        $data = Cache::remember($cache_key, 900, function () use ($cache_key, $route, $category_id, $category_alias, $request) {
            // Load page
            $page = Page::where('route_uri', 'price-list_{category_id}_{category_alias}.aspx')->first();
            if (!$page)
                return null;

            // Load category
            $category = Category::find($category_id);
            if (!$category || $category->status != 'p')
                return null;

            // Load brands
            $brands = $category->brands()->where('status', 'p')->orderBy('page_title', 'asc')->get();


            $category_ids = array_map(function ($c) {
                return $c['id'];
            }, Category::descendantsAndSelf($category_id)->toArray());


            // Load similars
            $similars = Helper::getSimilars($category);


            // Load news
            $news = Helper::getNewestProducts();


            // SEO
            $meta = Helper::getUrlMeta($request);
            if ($meta) {
                $page->page_title = $meta->page_title;
                $page->meta_keywords = $meta->meta_keywords;
                $page->meta_description = $meta->meta_description;
            } else {
                $page->page_title = $page->page_title ? ($page->page_title . ' ' . $category->name) : $category->name;
                $page->meta_keywords = $category->meta_keywords ? $category->meta_keywords : $page->meta_keywords;
                $page->meta_description = $category->meta_description ? $category->meta_description : $page->meta_description;
            }
            $page->page_title .= ' - ' . __('ITBazar');

            // Uses as h1 in page and breadcrumb
            $page->name = $page->label ? $page->label . ' ' . $category->name : $category->name;
            $page->title = $page->title ? $page->title . ' ' . $category->name : $category->name;

            // Load modules
            $modules = ModuleHelper::categoizeModulesByPosition($page, $route, $category);

            // Return
            return [
                'page' => $page,
                'category' => $category,
                'category_ids' => $category_ids,
                'brands' => $brands,
                'modules' => $modules,
                'similars' => $similars,
                'news' => $news,
                'cache_key' => URL::signedRoute('site.category.prices', [
                    'category_id' => $category->id,
                    'category_alias' => $category->alias,
                ]),
                'meta' => $meta,
            ];
        });


        if (!$data)
            abort(404);


        // Load prices
        $data['products'] = Cache::remember($cache_key . '-price', 900, function () use ($data, $request, $category_id, $category_alias) {
            return self::siteCategoryPricesControllerItems($request, $category_id, $category_alias);
        });


        // This needed for filtering only modules for current user and by random
        $data['modules'] = ModuleHelper::filterModules($data['modules']);

        // Canonical
        $data['canonical'] = route('site.category.prices',
            [
                'category_id' => (integer)$category_id,
                'category_alias' => $category_alias,
            ]
        );

        // AMP
        $data['amp'] = route('site.category.prices.amp',
            [
                'category_id' => (integer)$category_id,
                'category_alias' => $category_alias,
            ]
        );

        $data['pageNumber'] = (int)$request->input('page', 1);

        // Correct pagination links
        $data['products']->withPath(route($route->getName(), ['category_id' => $category_id, 'category_alias' => $category_alias]));


        if ($data['meta'] && stripos($data['meta']->page_title, '{date}') !== false) {
            $now = Jalalian::now()->format('d F Y');
            $data['page']->page_title = $data['page']->name = str_replace('{date}', 'امروز ' . $now, $data['meta']->page_title);
        }

        return $data;
    }

    /**
     * @param Request $request
     * @param $category_id
     * @param $category_alias
     * @return View
     */
    public function index1(Request $request, $category_id, $category_alias): View
    {
        $data = self::siteCategoryPricesControllerData($request, $category_id, $category_alias);


        //dd($data['products'][0]->minPrice->updated_at);
        $data['categories'] = $this->getCategories();
        $data['active_sellers_count'] = $this->getActiveSellersCount();

        // date
        if ($data['products']->count()) {
            $now = now();
            $date = Jalalian::forge($data['products'][0]->minPrice->updated_at);
            if ($now->format('Y-m-d') == $data['products'][0]->minPrice->updated_at->format('Y-m-d')) {
                $date = ' ' . $date->format('d F Y');
            } else {
                $now = $now->subSeconds(15 * 24 * 60 * 60);
                if ($now->format('Y-m-d H:i:s') > $data['products'][0]->minPrice->updated_at->format('Y-m-d H:i:s')) {
                    $date = ' ' . $date->format('F Y');
                } else {
                    $date = ' ' . $date->format('d F Y');
                }
            }

            $data['date'] = $date;
            $data['page']->page_title = $data['page']->name . ' ' . $date;

            $data['page']->page_title .= ' - ' . __('ITBazar');
        }

        return view('site.category.prices', $data);
    }


    /**
     * @param Request $request
     * @param $category_id
     * @param $category_alias
     * @return RedirectResponse
     */
    public function amp(Request $request, $category_id, $category_alias): RedirectResponse
    {
        return redirect()->route('site.category.prices',
            ['category_id' => $category_id, 'category_alias' => $category_alias], 301);


        /*if ($category_id == 391) {
            $r = str_replace(route('site.index') . '/', '', URL::current());
            $d = Redirect::get($r);

            if ($d) {
                return redirect(route('site.index') . '/' . $d, 301);
            }
        }
        $data = $this->prepareAmpPageData($request, $category_id, $category_alias);
        if (isset($data['products']) && $data['products']->currentPage() > $data['products']->lastPage()) {
            abort(404);
        }

        return view('site.new.category.prices.amp', $data);*/
    }

    /**
     * @param Request $request
     * @param $category_id
     * @param $category_alias
     * @return array|Application|RedirectResponse|Redirector
     * @throws Exception
     */
    protected function prepareAmpPageData(Request $request, $category_id, $category_alias): array|Redirector|Application|RedirectResponse
    {
        $route = Route::current();
        $route_name = $route->getName();
        $route_params = $route->parameters();

        $cacheKey = URL::signedRoute($route_name, $route_params);
        $sort = (int) $request->input('sort', null);
        $q = $request->input('q', null);

        // category
        $category = $this->getCategory($category_id);

        if (!$category) {
            abort(404);
        }

        // main categories must not have prices
        if (!$category->parent_id) {
            $r = str_replace(route('site.index') . '/', '', URL::current());
            $d = Redirect::get($r);

            if ($d) {
                return redirect(route('site.index') . '/' . $d, 301);
            }
            abort(404);
        }

        // correct category_alias
        $route->setParameter('category_alias', $category->alias);

        // urlmeta
        $urlmeta = $this->getUrlMeta('prices', $category->id);

        // page
        $page = $this->getPage($cacheKey, [
            'name' => $category->name,
            'title' => $category->name,
            'page_title' => ($urlmeta && $urlmeta->page_title) ? $urlmeta->page_title : $category->name,
            'meta_keywords' => $urlmeta ? $urlmeta->meta_keywords : '',
        ]);
        $products = $this->getCategoryPrices($category->id);
        if ($products->count()) {
            // get the latest price
            $latest = Helper::calc_attribute_in_array($products->items(), 'last_price_updated_at', 'max');

            $this->addDateToPageTitle($page, $latest->last_price_updated_at);
        }
        // brands
        $brands = $this->getBrands($category->id);
        // brands_component_data
        $brands_component_data = [
            'category' => $category,
            'brand' => null,
            'brands' => $brands,
            'type' => 'prices',
            'class' => 'mb-5',
        ];

        // head_links
        $head_links = $this->getHeadLinks($products);

        $brands_count = $brands->count();
        if ($brands_count <= 5) {
            $brands_component_data['title'] = 'لیست قیمت ' . $category->name . ' در برند های موجود';
        } else {
            $brands_component_data['title'] = 'لیست قیمت ' . $category->name . ' در ' . $brands_count . ' برند';
        }
        $brands_component_data['description'] = 'شما در حال مشاهده لیست قیمت ' . $category->name .
            ' هستید. جهت مشاهده لیست قیمت سایر برند های ' . $category->nickname_1 . ' روی نام برند مورد نظرتان کلیک نمایید.';
        $breadcrumb = $this->makeBreadcrumb($category,false,true);
        return [
            'pages' => Helper::getCustomPages($products->onEachSide(1)->links('pagination::bootstrap-4')->getData()['elements']),
            'user' => Auth::user(),
            'page' => $page,
            'route' => $route,
            'head_links' => $head_links,
//            'modules' => $this->getModules($cacheKey, $page, $category),
            'category' => $category,
            'productsTotal' => $products->total() ,
            'brands' => $brands,
            'products' => $products,
            'brands_component_data' => $brands_component_data,
            'currentPage' => $products->currentPage(),
            'q' => $q,
            'sort' => $sort,
            'current_url' => route($route_name, $route_params),
            'urlmeta' => $urlmeta,
            'breadcrumb' => $breadcrumb
        ];
    }

    /**
     * @param Request $request
     * @param $category_id
     * @return JsonResponse
     */
    protected function getAmpProducts(Request $request, $category_id): JsonResponse
    {
        $request->page = (int) $request->page;
        $products = $this->getCategoryPrices($category_id);
        $data = [];
        foreach ($products as $product){
            $data[] = [
                'amp_link' => $product->amp_link,
                'amount' => number_format($product->amount),
                'name' => $product->name,
                'sellers_count' => $product->sellers_count,
                'last_price_updated_at' =>  Helper::diffForHumans($product->last_price_updated_at)
            ];
        }
        return response()->json([
            'items' => $data,
        ],200);
    }

    /**
     * @param Request $request
     * @param $category_id
     * @return JsonResponse
     */
    public function lazyCategoryPrices(Request $request, $category_id): JsonResponse
    {
        $prices = $this->getCategoryPrices($category_id);
        foreach ($prices as $price){
            if ($price->amount){
                $price->amount = number_format($price->amount);
            }
        }
        $pages = [];
        if ($request->page > 1){
            $pages[]['value'] = '‹';
        }
        if($prices->onEachSide(2)->links('pagination::bootstrap-4')->getData()['elements']){
            foreach($prices->onEachSide(1)->links('pagination::bootstrap-4')->getData()['elements'] as $i => $items){
                if(gettype($items) == 'array'){
                    foreach($items as $k => $p){
                        if (!in_array($k,array_column($pages,'value'))){
                            $pages[]['value'] = $k;
                        }
                    }
                }else{
                    $pages[]['value'] = '...';
                }
            }
        }
        if ($request->page < $prices->lastPage()){
            $pages[]['value'] = '›';
        }

        return response()->json([
            'pages' => $pages,
            'total' => $prices->total(),
            'items' => $prices->items(),
        ],200);
    }

    /**
     * @param Request $request
     * @param $category_id
     * @return JsonResponse
     */
    protected function getAmpTopAndNewProducts(Request $request, $category_id): JsonResponse
    {
        $data = [];
        if ($request->type == 'top'){
            $data = $this->getTopProducts($category_id);
        }elseif ($request->type) {
            $data = $this->getNewProducts($category_id);
        }
        return response()->json([
            'items' => $data
        ],200);
    }

}
