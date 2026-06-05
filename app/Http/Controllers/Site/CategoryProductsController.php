<?php

namespace App\Http\Controllers\Site;

use App\Events\PageSpeedLogEvent;
use App\Helpers\Helper;
use App\Helpers\ModuleHelper;
use App\Http\Controllers\SiteController;
use App\Lib\Traits\GetActiveSellersCountTrait;
use App\Lib\Traits\GetBannersTrait;
use App\Lib\Traits\GetBrandsTrait;
use App\Lib\Traits\GetCategoriesTrait;
use App\Lib\Traits\GetCategoryProductsTrait;
use App\Lib\Traits\GetCategoryTrait;
use App\Lib\Traits\GetGuarantiesTrait;
use App\Lib\Traits\GetHeadLinksTrait;
use App\Lib\Traits\GetItTakhfifBannersTrait;
use App\Lib\Traits\GetModulesTrait;
use App\Lib\Traits\GetNewProductsTrait;
use App\Lib\Traits\GetPageTrait;
use App\Lib\Traits\GetRelatedArticlesTrait;
use App\Lib\Traits\GetTopProductsTrait;
use App\Lib\Traits\GetUrlMetaTrait;
use App\Lib\Traits\MakeBreadcrumbTrait;
use App\Lib\Traits\SearchTrait;
use App\Models\Category;
use App\Models\Page;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Foundation\Application as IlluminateFoundationApplication;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Illuminate\Contracts\View\View as ContractsView;
use App\Lib\Traits\AddDateToPageTitleTrait;

/**
 * Class CategoryProductsController
 * @package App\Http\Controllers\Site
 */
class CategoryProductsController extends SiteController
{
    use GetCategoriesTrait, GetActiveSellersCountTrait, GetCategoryTrait, GetPageTrait, GetBannersTrait,
        GetHeadLinksTrait, GetCategoryProductsTrait, GetModulesTrait, GetBrandsTrait, GetTopProductsTrait,
        GetNewProductsTrait, GetUrlMetaTrait, GetRelatedArticlesTrait, GetGuarantiesTrait, GetItTakhfifBannersTrait;

    use MakeBreadcrumbTrait;
    use AddDateToPageTitleTrait;
    use SearchTrait;

    /**
     * @param Request $request
     * @param int $category_id
     * @return array|Application|Factory|ContractsView|IlluminateFoundationApplication|JsonResponse
     */
    public function index(Request $request, int $category_id): IlluminateFoundationApplication|ContractsView|Factory|JsonResponse|array|Application
    {
        $default_sort = 'latest';
        $products = $this->getCategoryProducts($category_id, $default_sort);
        $is_desktop = Helper::device('isDesktop');
        if ($request->wantsJson()) {
            if ($request->ctrl && $request->ctrl === 'ajax.banners') {
                return $this->preparePageData($request, $category_id, $products, $default_sort);
            } else {
                $count = $is_desktop ? 1 : 0;
                $pagination = $products
                    ->onEachSide($count)
                    ->appends($request->query())
                    ->links('pagination::bootstrap-4')
                    ->render();
                return response()->json([
                    'products' => $products,
                    'pagination_html' => $pagination,
                    'total' => $products->total(),
                ]);
            }
        }
        $data = $this->preparePageData($request, $category_id, $products, $default_sort);
        $data['mode'] = $products->mode;
        $data['default_sort'] = $default_sort;
        $data['is_desktop'] = $is_desktop;
        event(new PageSpeedLogEvent('category'));
        return view('site.new.category.products', $data);
    }

    private function handleCtrlBannersArticles(Request $request, $cacheKey, $page, $category): array
    {
        $ctrl = explode('.', $request->input('ctrl'));

        if ($ctrl[0] !== 'ajax' || empty($ctrl[1])) {
            return [];
        }

        $action = $ctrl[1];

        // banners
        if ($action === 'banners') {
            $position = $request->input('position');

            if (!$position) {
                return [];
            }

            $modules = $this->getBanners($cacheKey, $page, $category) ?: [];

            return [
                'modules' => $modules
            ];
        }

        // articles
        if ($action === 'articles') {
            return [
                'related_articles' => $this->getRelatedArticles($category->id)
            ];
        }

        // default
        return [];
    }

    /**
     * @param Request $request
     * @param int $category_id
     * @param $products
     * @param $default_sort
     * @return JsonResponse|array
     */
    protected function preparePageData(Request $request, int $category_id, $products, $default_sort): JsonResponse|array
    {
        $route = Route::current();
        $route_name = $route->getName();
        $route_params = $route->parameters();
        $cacheKey = URL::signedRoute($route_name, $route_params);
        $category = $this->getCategory($category_id);
        if (!$category) abort(404);
        $sort = $request->input('sort', $default_sort);
        $q = $request->input('q');
        $meta = $this->getUrlMeta('products', $category->id);
        $brands = $this->getBrands($category->id);
        $page = $this->preparePage($category, $meta, $products);
        if (isset($products) && $products->currentPage() > $products->lastPage()) {
            abort(404);
        }
        $request['type'] = 'attribute';

        // ajax for banners & related_articles
        if ($request->filled('ctrl')) {
            $data = $this->handleCtrlBannersArticles($request, $cacheKey, $page, $category);
            return response()->json($data, 200);
        }

        return [
            'attributes' => json_encode($this->getAttrs($request)),
            'price_range' => $this->getCategoryPriceRange($category->id),
            'page' => $page,
            'route' => $route,
            'categories' => $this->getCategories(),
            'modules' => $this->getModules($cacheKey, $page, $category),
            'category' => $category,
            'products' => $products,
            'q' => $q,
            'sort' => $sort,
            'brands' => $brands,
            'new_products' => array_values($this->getNewProducts($category->id)->sortByDesc('id')->toArray()),
            'meta' => $meta,
            'current_url' => route($route_name, $route_params),
            'it_takhfif_banners' => $this->getItTakhfifBanners($page->id, $category->id),
            'brands_component_data' => $this->prepareBrandsData($category, $brands),
            'breadcrumb' => $this->makeBreadcrumb($category, false, str_contains($route_name, '.amp')),
        ];
    }

    protected function preparePage($category, $meta, $products)
    {
        $page = $this->getPage(
            URL::signedRoute(Route::current()->getName(), Route::current()->parameters()),
            [
                'name' => $category->name,
                'title' => 'قیمت و خرید ' . $category->name,
                'page_title' => $meta->page_title ?? 'مقایسه قیمت ' . $category->name,
                'meta_keywords' => $meta->meta_keywords ?? '',
            ]
        );

        $this->addDateToPageTitle($page, now(), 'روز');

        $page['jalaliDate'] = str_replace(")", "", explode("(", $page['title'])[1]);
        $page['title'] = explode("(", $page['title'])[0];

        $meta_description = $meta->meta_description ?? ('منصفانه ترین قیمت ' .
            $category->name . ' را در آی تی بازار از بین صدها فروشگاه بیابید و خرید ' . $category->name . ' خود را با قیمت مناسب و گارانتی اصلی انجام دهید.');

        $page->setAttribute('meta_description', $meta_description . sprintf(' صفحه %s از %s', $products->currentPage(), $products->lastPage()));

        return $page;
    }

    protected function prepareBrandsData($category, $brands): array
    {
        $brands_count = $brands->count();

        return [
            'category' => $category,
            'brand' => null,
            'brands' => $brands,
            'type' => 'products',
            'class' => 'mt-4',
            'title' => $brands_count <= 5
                ? 'مقایسه قیمت ' . $category->name . ' در انواع برند های موجود'
                : 'مقایسه قیمت ' . $category->name . ' در ' . $brands_count . ' برند',
            'description' => 'شما در حال مشاهده کالاهای گروه ' . $category->name .
                ' هستید. جهت مقایسه قیمت ' . $category->name . ' در انواع برند موجود در بازار ' .
                $category->nickname_1 . '، روی نام برند مورد نظرتان کلیک نمایید.',
        ];
    }

    protected function handleAjax($route_name, $request, $cacheKey, $page, $category)
    {
        $ctrl = $request->input('ctrl');
        $ctrl = explode('.', $ctrl);

        if ($ctrl[0] !== 'ajax') return response()->json([], 200);

        return match ($ctrl[1] ?? '') {
            'banners' => $this->ajaxBanners($route_name, $request, $cacheKey, $page, $category),
            'articles' => response()->json(['related_articles' => $this->getRelatedArticles($category->id)], 200),
            default => response()->json([], 200)
        };
    }

    protected function ajaxBanners($route_name, $request, $cacheKey, $page, $category)
    {
        $position = $request->input('position');
        if (!$position) return response()->json([], 200);

        $modules = $this->getBanners($cacheKey, $page, $category) ?? [];

        if (str_contains($route_name, '.amp')) {
            $modules = array_map(fn($m) => ['module_type' => $m['type'] === 'video'], $modules);
            shuffle($modules);
            $result = new \stdClass();
            if (isset($modules[0])) $result->items[] = $modules[0];
            return json_encode($result);
        }

        return response()->json(['modules' => $modules], 200);
    }

    //<=----------------------- here -----------------------=>//


    /**
     * Normalize the route based on category_id and URI
     */
    protected function normalizeRoute($category_id)
    {
        $route = Route::current();
        $uriHasUpperCase = preg_match('/[A-Z]/', $route->uri);

        if (!is_numeric($category_id) || $uriHasUpperCase) {
            Route::dispatch(Request::create('/sc_' . $category_id . '.aspx'));
            $route = Route::current();
        }

        return $route;
    }


//    public function index(Request $request, $category_id)
//    {
//        // get and clean route parameters
//        $route = Route::current();
//        if (!is_numeric($category_id)) {
//            $category_id = (int)$category_id;
//            Route::dispatch(Request::create('/sc_' . $category_id . '.aspx'));
//            $route = Route::current();
//        }
//        if (preg_match('/[A-Z]/', $route->uri)) {
//            Route::dispatch(Request::create('/sc_' . $category_id . '.aspx'));
//            $route = Route::current();
//        }
//        $route_name = $route->getName();
//        $route_params = $route->parameters();
//        $ctrl = $request->input('ctrl', null);
//        if ($ctrl) {
//            return $this->preparePageData($request, $category_id);
//        } else {
//            $data = $this->preparePageData($request, $category_id);
//            if (isset($data['products']) && $data['products']->currentPage() > $data['products']->lastPage()) {
//                abort(404);
//            }
//            $productsCount = count($data['products']);
//            $prefetchNumber = 4;
//            if ($productsCount < $prefetchNumber) {
//                $prefetchNumber = $productsCount;
//            }
//            for ($p = 0; $p < $prefetchNumber; $p++) {
//                $data['prefetches'][] = $data['products'][$p]->link;
//            }
//            // run page-speed-log event just before rendering view
//            event(new PageSpeedLogEvent('category'));
//            //dd($data['canonical']);
//            return view('site.new.category.products', $data);
//        }
//    }
//
//    /**
//     * @param Request $request
//     * @param $category_id
//     * @return array|false|JsonResponse|string
//     * @throws \Exception
//     *
//     * hadi
//     * March 09, 2024
//     * 15:33
//     */
//    protected function preparePageData(Request $request, $category_id): bool|JsonResponse|array|string
//    {
//        /**
//         *  page
//         *  category
//         *  brands
//         *  modules
//         *  cat_ids
//         *  meta
//         *  products
//         *  canonical
//         *  amp
//         *  pageNumber
//         *  sort
//         *  categories
//         *  active_sellers_count
//         */
//
//        // route
//        $route = Route::current();
//        $route_name = $route->getName();
//        $route_params = $route->parameters();
//
//        $cacheKey = URL::signedRoute($route_name, $route_params);
//
//        $sort = (int)$request->input('sort', -2);
//        $q = $request->input('q', null);
//
//        // category
//        $category = $this->getCategory($category_id);
//
//        if (!$category) {
//            abort(404);
//        }
//
//        // urlmeta
//        $meta = $this->getUrlMeta('products', $category->id);
//
//        // products
//        $products = $this->getCategoryProducts($category_id);
//
//        // page
//        $page = $this->getPage($cacheKey, [
//            'name' => $category->name,
//            'title' => 'قیمت و خرید' . ' ' . $category->name,
//            'page_title' => ($meta && $meta->page_title) ? $meta->page_title : 'مقایسه قیمت ' . $category->name,
//            'meta_keywords' => $meta ? $meta->meta_keywords : '',
//        ]);
//        $this->addDateToPageTitle($page, now(), $pre = 'روز');
//        $page['jalaliDate'] = str_replace(")", "", explode("(", $page['title'])[1]);
//        $page['title'] = explode("(", $page['title'])[0];
//
//        // meta description
//        if ($meta && $meta->meta_description) {
//            $meta_description = $meta->meta_description;
//        } else {
//            $meta_description = ('منصفانه ترین قیمت ' .
//                $category->name . ' را در آی تی بازار از بین صدها فروشگاه بیابید و خرید ' . $category->name . ' خود را با قیمت مناسب و گارانتی اصلی انجام دهید.');
//        }
//        $format = ' صفحه %s از %s';
//        $meta_description = $meta_description . sprintf($format, $products->currentPage(), $products->lastPage());
//        $page->setAttribute('meta_description', $meta_description);
//
//        // ajax for banners & related_articles
//        $ctrl = $request->input('ctrl', null);
//        if ($ctrl) {
//            //dd('p');
//            $ctrl = explode('.', $ctrl);
//            if (isset($ctrl[0]) && isset($ctrl[1]) && $ctrl[0] === 'ajax') {
//                switch ($ctrl[1]) {
//                    case 'banners':
//                        $position = $request->input('position', null);
//                        if ($position) {
//                            if (!$modules = $this->getBanners($cacheKey, $page, $category)) {
//                                $modules = [];
//                            }
//                            if (stripos($route_name, '.amp') !== false) {
//                                foreach ($modules as $key => $module) {
//                                    $modules[$key]['module_type'] = ($module['type'] === 'video' ? true : false);
//                                }
//                                $result = new \stdClass();
//                                $result->items = [];
//                                shuffle($modules);
//                                if (isset($modules[0])) {
//                                    $result->items[] = $modules[0];
//                                }
//
//                                return json_encode($result);
//                            } else {
//                                return response()->json([
//                                    'modules' => $modules,
//                                ], 200);
//                            }
//                        }
//
//                        break;
//                    case 'articles':
//                        return response()->json([
//                            'related_articles' => $this->getRelatedArticles($category->id)
//                        ], 200);
//
//                        break;
//                    default:
//                        return response()->json([], 200);
//                }
//            }
//        }
//
//        // head_links
//        $head_links = $this->getHeadLinks($products);
//        //dd($head_links);
//
//        // brands
//        $brands = $this->getBrands($category->id);
//
//        // brands_component_data
//        $brands_component_data = [
//            'category' => $category,
//            'brand' => null,
//            'brands' => $brands,
//            'type' => 'products',
//            'class' => 'mt-4',
//        ];
//
//        //$brands_count = $brands->where('prices_count','>',0)->count();
//        $brands_count = $brands->count();
//        //dd($brands);
//
//        //dd($brands[0]);
//
//        if ($brands_count <= 5) {
//            $brands_component_data['title'] = 'مقایسه قیمت ' . $category->name . ' در انواع برند های موجود';
//        } else {
//            $brands_component_data['title'] = 'مقایسه قیمت ' . $category->name . ' در ' . $brands_count . ' برند';
//        }
//        $brands_component_data['description'] = 'شما در حال مشاهده کالاهای گروه ' . $category->name .
//            ' هستید. جهت مقایسه قیمت ' . $category->name . ' در انواع برند موجود در بازار ' .
//            $category->nickname_1 . '، روی نام برند مورد نظرتان کلیک نمایید.';
//
//        $breadcrumb = $this->makeBreadcrumb($category, false, (stripos($route_name, '.amp') !== false) ? true : false);
//        return [
//            'pages' => Helper::getCustomPages($products->onEachSide(1)->links('pagination::bootstrap-4')->getData()['elements']),
//            'user' => Auth::user(),
//            'page' => $page,
//            'route' => $route,
//            'categories' => $this->getCategories(),
//            'active_sellers_count' => $this->getActiveSellersCount(),
//            'guaranties_count' => $this->getGuarantiesCount(),
//            'modules' => $this->getModules($cacheKey, $page, $category),
//            'category' => $category,
//            'products' => $products,
//            'q' => $q,
//            'sort' => $sort,
//            'head_links' => $head_links,
//            'brands' => $brands,
//            //'top_products' => array_values($this->getTopProducts($category->id)->sortByDesc('id')->toArray()),
//            'new_products' => array_values($this->getNewProducts($category->id)->sortByDesc('id')->toArray()),
//            'meta' => $meta,
//            'current_url' => route($route_name, $route_params),
//            'it_takhfif_banners' => $this->getItTakhfifBanners($page->id, $category->id),
//            'brands_component_data' => $brands_component_data,
//            'breadcrumb' => $breadcrumb
//        ];
//    }

    /**
     * @param Request $request
     * @param $category_id
     * @return RedirectResponse
     */
    public function amp(Request $request, $category_id): RedirectResponse
    {
        return redirect()->route('site.category.products', ['category_id' => $category_id], 301);

        //return $this->index($request, $category_id);
    }

    /**
     * @param Request $request
     * @param $category_id
     * @return false|string
     */
    public function jsonBanners(Request $request, $category_id): bool|string
    {
        $pos = $request->input('pos', null);

        $result = new \stdClass();
        $result->items = [];
        if (!in_array($pos, ['position-12', 'position-14', 'position-15'])) {
            return json_encode($result);
        }

        $data = self::siteCategoryProductsControllerData($request, $category_id);

        $result->items = isset($data['modules'][$pos]) && isset($data['modules'][$pos][0]) ? [$data['modules'][$pos][0]] : [];

        return json_encode($result);
    }

    /**
     * @param Request $request
     * @param $category_id
     * @return LengthAwarePaginator|Factory|View
     * @deprecated
     */
    public function index1(Request $request, $category_id): Factory|LengthAwarePaginator|View
    {
        // Check ajax request
        if ($request->wantsJson()) {
            return self::siteCategoryProductsControllerItems($request, $category_id);
        }

        $data = self::siteCategoryProductsControllerData($request, $category_id);

        $data['categories'] = $this->getCategories();
        $data['active_sellers_count'] = $this->getActiveSellersCount();

        return view('site.category.products', $data);
    }

    /**
     * @param Request $request
     * @param $category_id
     * @return JsonResponse
     */
    public function lazyCategoryProducts(Request $request, $category_id): JsonResponse
    {
        $products = $this->getCategoryProducts($category_id);
        foreach ($products as $product) {
            if ($product->minPrice) {
                $product->minPrice->amount = number_format($product->minPrice->amount);
            }
        }
        $pages = [];
        if ($request->page > 1) {
            $pages[]['value'] = '‹';
        }
        if ($products->onEachSide(2)->links('pagination::bootstrap-4')->getData()['elements']) {
            foreach ($products->onEachSide(1)->links('pagination::bootstrap-4')->getData()['elements'] as $i => $items) {
                if (gettype($items) == 'array') {
                    foreach ($items as $k => $p) {
                        if (!in_array($k, array_column($pages, 'value'))) {
                            $pages[]['value'] = $k;
                        }
                    }
                } else {
                    $pages[]['value'] = '...';
                }
            }
        }
        if ($request->page < $products->lastPage()) {
            $pages[]['value'] = '›';
        }
        return respolazyCategoryProductsnse()->json([
            'pages' => $pages,
            'total' => $products->total(),
            'items' => $products->items(),
        ], 200);
    }

    /**
     * @param Request $request
     * @param $category_id
     * @return mixed
     */
    public static function siteCategoryProductsControllerData(Request $request, $category_id): mixed
    {

        // Get route
        $route = Route::current();
        $sort = (int)$request->input('sort', '-1');


        // get cache_key
        $params = [
            'category_id' => (integer)$category_id,
            'sort' => $sort,
            'page' => (integer)$request->input('page', 1),
        ];
        $cache_key = URL::signedRoute('site.category.products', $params);
        $key = URL::route('site.category.products', $params);

        $cachetime_price = (int)Setting::get('cachetime.price');
        $cachetime_page = (int)Setting::get('cachetime.page');


        // Load page component
        $data = Cache::remember($cache_key, $cachetime_page, function () use ($cache_key, $route, $category_id, $request) {
            // Load page
            $page = Page::where('route_uri', 'sc_{category_id}.aspx')->first();
            if (!$page)
                return null;


            // Load category
            $category = Category::with([
                'faqs' => function ($query) {
                    $query->select('id', 'product_id', 'category_id', 'answer', 'question');
                }
            ])
                ->where('id', $category_id)
                ->where('status', 'p')
                ->first();
            if (!$category || strcmp($category->id, $category_id) !== 0)
                return null;

            //dd($category);

            $cat_ids = [$category->id];
            foreach ($category->descendants as $i => $cat) {
                if ($cat->status == 'p')
                    $cat_ids[] = $cat->id;
                else
                    break;
            }


            // Load brands
            $brands = $category->brands()->where('status', 'p')->orderBy('page_title', 'asc')->get();

            foreach ($brands as $i => $brand) {
                $brand->link = route('site.category.brand.products', ['category_id' => $category->id, 'brand_id' => $brand->id]);
                $brand->amp_link = route('site.category.brand.products.amp', ['category_id' => $category->id, 'brand_id' => $brand->id]);
            }


            // SEO
            $meta = Helper::getUrlMeta($request);

            //dd($meta);

            if ($meta) {
                $page->page_title = $meta->page_title;
                $page->meta_keywords = $meta->meta_keywords;
                $page->meta_description = $meta->meta_description;
            } else {
                $page->page_title = $category->page_title ? $category->page_title : ($page->page_title . ' ' . $category->name);
                $page->meta_keywords = $category->meta_keywords ? $category->meta_keywords : $page->meta_keywords;
                $page->meta_description = $category->meta_description ? $category->meta_description : $page->meta_description;
            }

            // $page->meta_description = self::correctLinks($page->meta_description, );
            $page->page_title .= ' - ' . __('ITBazar');

            // Uses as h1 in page and breadcrumb
            $page->name = $page->label ? ($page->label . ' ' . $category->name) : $category->name;
            $page->title = $page->title ? ($page->title . ' ' . $category->name) : $category->name;
            $page->description = $category->description ? $category->description : $page->description;

            // Load modules
            $modules = ModuleHelper::categoizeModulesByPosition($page, $route, $category);

            // Return
            return [
                'page' => $page,
                'category' => $category,
                'brands' => $brands,
                'modules' => $modules,
                'cat_ids' => $cat_ids,
                'meta' => $meta,
            ];
        });


        if (!$data)
            abort(404);


        // Load prices
        $data['products'] = Cache::remember($cache_key . '-price', $cachetime_price, function () use ($data, $request, $category_id) {
            return self::siteCategoryProductsControllerItems($request, $category_id);
        });

        // This needed for filtering only modules for current user and by random
        $data['modules'] = ModuleHelper::filterModules($data['modules']);

        // Canonical
        $data['canonical'] = Str::lower(route('site.category.products', ['category_id' => (integer)$category_id]));

        //dd($data['canonical']);

        // AMP
        $data['amp'] = Str::lower(route('site.category.products.amp', ['category_id' => (integer)$category_id]));

        $data['pageNumber'] = (int)$request->input('page', 1);

        $data['sort'] = $sort;
        // Correct pagination links
        $data['products']->withPath(route($route->getName(), ['category_id' => $data['category']->id, 'sort' => $data['sort']]));

        // Correct meta descriptions links for amp
        $route = Route::current();
        if ($data['meta'] && mb_strripos($route->getName(), '.amp') !== false) {
            $data['meta']->description_top = Helper::correctAmpLinks($data['meta']->description_top);
            $data['meta']->description_bottom = Helper::correctAmpLinks($data['meta']->description_bottom);
        }

        return $data;
    }


    /**
     * @param Request $request
     * @param $category_id
     * @param $per_page
     * @return mixed
     */
    public static function siteCategoryProductsControllerItems(Request $request, $category_id, $per_page = null): mixed
    {
        list($col, $dir) = Helper::prepareSort(['last_price_updated_at', 'id', 'name', 'clicks'], -1);

        $cat_ids = [$category_id];
        $category = Category::select('id', '_lft', '_rgt', 'parent_id')->where('status', 'p')->findOrFail($category_id);
        foreach ($category->descendants as $i => $cat) {
            if ($cat->status == 'p')
                $cat_ids[] = $cat->id;
            else
                break;
        }

        if (!$per_page) {
            $per_page = Setting::get('front.perpage', 20);
        }

        return Product::select('id', 'name', 'title', 'robots', 'updated_at')
            ->with([
                'maxPrice' => function ($query) {
                    $query->select('id', 'product_id', 'user_id', 'amount');
                },
                'minPrice' => function ($query) {
                    $query->select('id', 'product_id', 'user_id', 'amount');
                }
            ])
            ->withCount(['pricesOffline', 'pricesOnline'])
            ->whereIn('category_id', $cat_ids)
            ->where('status', 'p')
            ->orderBy($col, $dir)
            ->paginate($per_page);
    }
}




