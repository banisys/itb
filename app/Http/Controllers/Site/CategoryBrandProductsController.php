<?php

namespace App\Http\Controllers\Site;

use App\Events\PageSpeedLogEvent;
use App\Helpers\ModuleHelper;
use App\Models\Brand;
use App\Models\BreadcrumbItem;
use App\Helpers\Helper;
use App\Http\Controllers\SiteController;
use App\Lib\Traits\GetActiveSellersCountTrait;
use App\Lib\Traits\GetBannersTrait;
use App\Lib\Traits\GetBrandsTrait;
use App\Lib\Traits\GetBrandTrait;
use App\Lib\Traits\GetCategoriesTrait;
use App\Lib\Traits\GetCategoryBrandProductsTrait;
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
use App\Models\Category;
use App\Models\Page;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use App\Lib\Traits\AddDateToPageTitleTrait;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * Class CategoryBrandProductsController
 * @package App\Http\Controllers\Site
 */
class CategoryBrandProductsController extends SiteController
{
    use GetCategoriesTrait;
    use GetActiveSellersCountTrait;
    use GetBrandTrait;
    use GetCategoryTrait;
    use GetUrlMetaTrait;
    use GetPageTrait;
    use GetCategoryProductsTrait;
    use GetBannersTrait;
    use GetHeadLinksTrait;
    use GetModulesTrait;
    use GetBrandsTrait;
    use GetTopProductsTrait;
    use GetNewProductsTrait;
    use GetCategoryBrandProductsTrait;
    use GetRelatedArticlesTrait;
    use GetGuarantiesTrait;
    use GetItTakhfifBannersTrait;
    use MakeBreadcrumbTrait;
    use AddDateToPageTitleTrait;

    /**
     * @param Request $request
     * @param $category_id
     * @param $brand_id
     * @return array|false|View|JsonResponse|string
     */
    public function index(Request $request, $category_id, $brand_id): array|false|View|JsonResponse|string
    {
        // get and clean route parameters
        $route = Route::current();

        if (!is_numeric($category_id)) {
            $category_id = (int)$category_id;
            Route::dispatch(Request::create('/sc_' . $category_id . '_' . $brand_id . '.aspx'));
            $route = Route::current();
        }

        if (!is_numeric($brand_id)) {
            $brand_id = (int)$brand_id;
            Route::dispatch(Request::create('/sc_' . $category_id . '_' . $brand_id . '.aspx'));
            $route = Route::current();
        }

        if (preg_match('/[A-Z]/', $route->uri)) {
            Route::dispatch(Request::create('/sc_' . $category_id . '_' . $brand_id . '.aspx'));
            $route = Route::current();
        }


        $route_name = $route->getName();
        $route_params = $route->parameters();

        $ctrl = $request->input('ctrl', null);

        if ($ctrl) {
            return $this->preparePageData($request, $category_id, $brand_id);
        } else {
            //if (Auth::check()) {
            $data = $this->preparePageData($request, $category_id, $brand_id);

            if (isset($data['products']) && $data['products']->currentPage() > $data['products']->lastPage()) {
                abort(404);
            }

            if (stripos($route_name, '.amp') !== false) {
                return view('site.new.category.brand.products.amp', $data);
            } else {
                // run page-speed-log event just before rendering view
                event(new PageSpeedLogEvent('category-brand'));

                return view('site.new.category.brand.products', $data);
            }
        }
    }


    /**
     * @param Request $request
     * @param $category_id
     * @param $brand_id
     * @return array|false|JsonResponse|string
     * @throws \Exception
     *
     * hadi
     * March 09, 2024
     * 15:50
     */
    protected function preparePageData(Request $request, $category_id, $brand_id): bool|JsonResponse|array|string
    {
        // route
        $route = Route::current();
        $route_name = $route->getName();
        $route_params = $route->parameters();

        $cacheKey = URL::signedRoute($route_name, $route_params);

        // [amount, updated_at]
        $sort = (int)$request->input('sort', -2);

        $q = $request->input('q', null);

        // category
        $category = $this->getCategory($category_id);

        if (!$category) {
            abort(404);
        }

        // brand
        $brand = $this->getBrand($brand_id);

        if (!$brand) {
            abort(404);
        }

//        $relatedCategoryBrand = DB::table('api_brand_category')->where([
//            'brand_id' => $brand_id,
//            'category_id' => $category_id
//        ])->count();
//
//        if ($relatedCategoryBrand == 0) {
//            abort(404);
//        }

        // urlmeta
        $meta = $this->getUrlMeta('products', $category->id, $brand->id);

        //dd($cacheKey);

        // page
        $page = $this->getPage($cacheKey, [
            'name' => $category->name . ' ' . $brand->page_title,
            'title' => 'قیمت و خرید' . ' ' . $category->name . ' ' . $brand->page_title,
            'page_title' => ($meta && $meta->page_title) ? $meta->page_title : (' قیمت ' . $category->name . ' ' . $brand->page_title),
            'meta_keywords' => $meta ? $meta->meta_keywords : $category->name . ' ' . $brand->page_title . ', ' .
                $category->name . ' ' . $brand->name . ', ' .
                __('Price') . ' ' . $category->name . ' ' . $brand->page_title . ', ' .
                __('Price') . ' ' . $category->name . ' ' . $brand->name . ', ' .
                __('Buy') . ' ' . $category->name . ' ' . $brand->page_title,
        ]);
        $this->addDateToPageTitle($page, now(), $pre = 'روز');

        $page['jalaliDate'] = str_replace(")", "", explode("(", $page['title'])[1]);
        $page['title'] = explode("(", $page['title'])[0];


        // ajax for banners & related_articles
        $ctrl = $request->input('ctrl', null);
        if ($ctrl) {
            $ctrl = explode('.', $ctrl);
            if (isset($ctrl[0]) && isset($ctrl[1]) && $ctrl[0] === 'ajax') {
                switch ($ctrl[1]) {
                    case 'banners':
                        $position = $request->input('position', null);
                        if ($position) {
                            if (!$modules = $this->getBanners($cacheKey, $page, $category)) {
                                $modules = [];
                            }

                            if (stripos($route_name, '.amp') !== false) {
                                foreach ($modules as $key => $module) {
                                    $modules[$key]['module_type'] = ($module['type'] === 'video' ? true : false);
                                }
                                $result = new \stdClass();
                                $result->items = [];
                                if (isset($modules[0])) {
                                    $result->items[] = $modules[0];
                                }

                                return json_encode($result);
                            } else {
                                return response()->json([
                                    'modules' => $modules,
                                ], 200);
                            }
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
        $products = $this->getCategoryBrandProducts($category_id, $brand_id);

        // meta description
        if ($meta && $meta->meta_description) {
            $meta_description = $meta->meta_description;
        } else {
            $meta_description = (' قیمت ' .
                $category->name . ' ' . $brand->page_title . ' در آی تی بازار از میان صدها فروشگاه و خرید هوشمندانه ' .
                $category->name . ' ' . $brand->name . ' با گارانتی اصلی');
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
            'brand' => $brand,
            'brands' => $brands,
            'type' => 'products',
            'class' => 'mt-4',
        ];

        //$brands_count = $brands->where('prices_count','>',0)->count();
        $brands_count = $brands->count();

        if ($brands_count == 1) {
            $brands_component_data['title'] = ' قیمت ' . $category->name . ' ' . $brand->page_title;
        } elseif ($brands_count == 2) {
            $brands_component_data['title'] = ' قیمت ' . $category->name . ' ' . $brand->page_title . ' و ' . ($brand->id === $brands[0]->id ? $brands[1]->page_title : $brands[0]->page_title);
        } else {
            $brands_component_data['title'] = ' قیمت ' . $category->name . ' ' . $brand->page_title . ' و ' . $brands_count . ' برند دیگر';
        }
        $brands_component_data['description'] = 'شما در حال مشاهده کالاهای گروه ' . $category->name . ' ' . $brand->page_title .
            ' هستید. جهت  قیمت ' . $category->name . ' ' . $brand->name . ' با سایر برند های ' .
            $category->nickname_1 . '، روی نام برند مورد نظرتان کلیک نمایید.';
        if (stripos($route_name, '.amp') !== false) {
            $breadcrumb = $this->makeBreadcrumb($category, false, true);
            $link = route('site.category.products.amp', ['category_id' => $category->id, 'brand_id' => $brand->id]);
        } else {
            $breadcrumb = $this->makeBreadcrumb($category, false);
            $link = route('site.category.products', ['category_id' => $category->id, 'brand_id' => $brand->id]);
        }
        $last_item_breadcrumb = new BreadcrumbItem();
        $last_item_breadcrumb->name = $category->name . ' ' . $brand->page_title;
        $last_item_breadcrumb->icon = null;
        $last_item_breadcrumb->title = $brand->name;
        $last_item_breadcrumb->link = $link;
        $breadcrumb->push($last_item_breadcrumb);

        $breadcrumb = $this->makeBreadcrumb($category);
        $last_item_breadcrumb = new BreadcrumbItem();
        $last_item_breadcrumb->name = $category->name . ' ' . $brand->page_title;
        $last_item_breadcrumb->icon = null;
        $last_item_breadcrumb->title = $brand->name;
        $last_item_breadcrumb->link = route('site.category.brand.products',
            ['category_id' => $category->id, 'brand_id' => $brand->id]);
        $breadcrumb->push($last_item_breadcrumb);

        return [
            'pages' => Helper::getCustomPages($products->onEachSide(1)->links('pagination::bootstrap-4')->getData()['elements']),
            'user' => Auth::user(),
            'page' => $page,
            'route' => $route,
            'categories' => $this->getCategories(),
            'active_sellers_count' => $this->getActiveSellersCount(),
            'guaranties_count' => $this->getGuarantiesCount(),
            'modules' => $this->getModules($cacheKey, $page, $category),
            'category' => $category,
            'brand' => $brand,
            'products' => $products,
            'q' => $q,
            'sort' => $sort,
            'head_links' => $head_links,
            'brands' => $brands,
             //'top_products' => array_values($this->getTopProducts($category->id, $brand->id)->sortByDesc('id')->toArray()),
            'new_products' => array_values($this->getNewProducts($category->id, $brand->id)->sortByDesc('id')->toArray()),
            'meta' => $meta,
            'current_url' => route($route_name, $route_params),
            'it_takhfif_banners' => $this->getItTakhfifBanners($page->id, $category->id),
            'brands_component_data' => $brands_component_data,
            'breadcrumb' => $breadcrumb,
        ];
    }


    /**
     * @param Request $request
     * @param $category_id
     * @param $brand_id
     * @return RedirectResponse
     */
    public function amp(Request $request, $category_id, $brand_id): RedirectResponse
    {
        return redirect()->route('site.category.brand.products',
            ['category_id' => $category_id, 'brand_id' => $brand_id], 301);


        //return $this->index($request, $category_id, $brand_id);
    }

    /**
     * @param Request $request
     * @param $category_id
     * @param $brand_id
     * @return false|string
     */
    public function jsonBanners(Request $request, $category_id, $brand_id): bool|string
    {
        $pos = $request->input('pos', null);

        $result = new \stdClass();
        $result->items = [];
        if (!in_array($pos, ['position-12', 'position-14', 'position-15'])) {
            return json_encode($result);
        }

        $data = self::siteCategoryBrandProductsControllerData($request, $category_id, $brand_id);

        $result->items = isset($data['modules'][$pos]) && isset($data['modules'][$pos][0]) ? [$data['modules'][$pos][0]] : [];

        return json_encode($result);
    }

    /**
     * @param Request $request
     * @param $category_id
     * @param $brand_id
     * @return Factory|View
     *
     * @deprecated
     */
    public function index1(Request $request, $category_id, $brand_id): Factory|View
    {
        // Check ajax request
        if ($request->wantsJson()) {
            return self::siteCategoryBrandProductsControllerItems($request, $category_id, $brand_id);
        }
        $data = self::siteCategoryBrandProductsControllerData($request, $category_id, $brand_id);
        $data['categories'] = $this->getCategories();
        $data['active_sellers_count'] = $this->getActiveSellersCount();

        return view('site.category.brand.products', $data);
    }

    /**
     * @param Request $request
     * @param $category_id
     * @param $brand_id
     * @return JsonResponse
     */
    public function lazyCategoryBrandProducts(Request $request, $category_id, $brand_id): JsonResponse
    {
        $products = $this->getCategoryBrandProducts($category_id, $brand_id);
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
        return response()->json([
            'pages' => $pages,
            'total' => $products->total(),
            'items' => $products->items(),
        ], 200);
    }

    /**
     * @param Request $request
     * @param $category_id
     * @param $brand_id
     * @return mixed
     */
    public static function siteCategoryBrandProductsControllerData(Request $request, $category_id, $brand_id): mixed
    {
        // Get route
        $route = Route::current();
        $sort = (int)$request->input('sort', '-1');

        // get cache_key
        $params = [
            'category_id' => (integer)$category_id,
            'brand_id' => (integer)$brand_id,
            'sort' => $sort,
            'page' => (integer)$request->input('page', 1),
        ];
        $cache_key = URL::signedRoute('site.category.brand.products', $params);
        $key = URL::route('site.category.brand.products', $params);

        $cachetime_price = (int)Setting::get('cachetime.price');
        $cachetime_page = (int)Setting::get('cachetime.page');


        // Load page component
        $data = Cache::remember($cache_key, $cachetime_page, function () use ($cache_key, $route, $category_id, $brand_id, $request) {
            // Load page
            $page = Page::where('route_uri', 'sc_{category_id}_{brand_id}.aspx')->first();
            if (!$page)
                return null;


            // Load category
            $category = Category::where('id', $category_id)
                ->where('status', 'p')
                ->first();
            if (!$category || strcmp($category->id, $category_id) !== 0)
                return null;

            // Load brand
            $brand = Brand::where('id', $brand_id)
                ->first();
            if (!$brand || strcmp($brand->id, $brand_id) !== 0)
                return null;


            $cat_ids = [$category->id];
            foreach ($category->descendants as $i => $cat) {
                if ($cat->status == 'p')
                    $cat_ids[] = $cat->id;
                else
                    break;
            }

            // Load brands
            $brands = $category->brands()->where('status', 'p')->orderBy('page_title', 'asc')->get();
            foreach ($brands as $i => $temp_brand) {
                $temp_brand->link = route('site.category.brand.products', ['category_id' => $category->id, 'brand_id' => $temp_brand->id]);
                $temp_brand->amp_link = route('site.category.brand.products.amp', ['category_id' => $category->id, 'brand_id' => $temp_brand->id]);
            }

            // SEO
            $meta = Helper::getUrlMeta($request);

            if ($meta) {
                $page->page_title = $meta->page_title;
                $page->meta_keywords = $meta->meta_keywords;
                $page->meta_description = $meta->meta_description;
            } else {
                $page->page_title = $page->page_title ? ($page->page_title . ' ' . $category->name . ' ' . $brand->page_title) : $category->name . ' ' . $brand->page_title;
            }

            if (empty($page->page_title)) {
                $page->page_title = $category->name . ' ' . $brand->page_title;
            }

            $page->page_title .= ' - ' . __('ITBazar');

            if (empty($page->meta_keywords)) {
                $page->meta_keywords =
                    $category->name . ' ' . $brand->page_title . ', ' .
                    $category->name . ' ' . $brand->name . ', ' .
                    __('Price') . ' ' . $category->name . ' ' . $brand->page_title . ', ' .
                    __('Price') . ' ' . $category->name . ' ' . $brand->name . ', ' .
                    __('Buy') . ' ' . $category->name . ' ' . $brand->page_title;
            }

            if (empty($page->meta_description)) {
                $page->meta_description =
                    __('Price') . ' ' . $category->name . ' ' . $brand->page_title . ' ' .
                    __('Buy') . ' ' . $category->name . ' ' . $brand->name . ' ' .
                    __('from sales source') . ' ' . $category->name . ' ' . __('IT Market');
            }

            // Uses as h1 in page and breadcrumb
            $page->name = $page->label ? ($page->label . ' ' . $category->name . ' ' . $brand->page_title) : ($category->name . ' ' . $brand->page_title);
            $page->title = $page->title ? ($page->title . ' ' . $category->name . ' ' . $brand->page_title) : ($category->name . ' ' . $brand->page_title);

            // Load modules
            $modules = ModuleHelper::categoizeModulesByPosition($page, $route, $category);

            // Return
            return [
                'page' => $page,
                'category' => $category,
                'brands' => $brands,
                'brand' => $brand,
                'modules' => $modules,
                'cat_ids' => $cat_ids,
                'meta' => $meta,
            ];
        });


        if (!$data)
            abort(404);


        // Load prices
        $data['products'] = Cache::remember($cache_key . '-price', $cachetime_price, function () use ($data, $request, $category_id, $brand_id) {
            return self::siteCategoryBrandProductsControllerItems($request, $category_id, $brand_id);
        });

        // This needed for filtering only modules for current user and by random
        $data['modules'] = ModuleHelper::filterModules($data['modules']);

        // Canonical
        $data['canonical'] = Str::lower(route('site.category.brand.products',
            [
                'category_id' => (integer)$category_id,
                'brand_id' => (integer)$brand_id,
            ]
        ));

        // AMP
        $data['amp'] = Str::lower(route('site.category.brand.products.amp',
            [
                'category_id' => (integer)$category_id,
                'brand_id' => (integer)$brand_id,
            ]
        ));

        $data['pageNumber'] = (int)$request->input('page', 1);
        $data['sort'] = $sort;

        // Correct pagination links
        $data['products']->withPath(route($route->getName(), ['category_id' => $data['category']->id, 'brand_id' => $data['brand']->id, 'sort' => $data['sort']]));

        return $data;
    }

    /**
     * @param Request $request
     * @param $category_id
     * @param $brand_id
     * @param $per_page
     * @return mixed
     */
    public static function siteCategoryBrandProductsControllerItems(Request $request, $category_id, $brand_id, $per_page = null): mixed
    {
        list($col, $dir) = Helper::prepareSort(['last_price_updated_at', 'id', 'name', 'clicks'], -1);

        $cat_ids = [$category_id];
        $category = Category::where('status', 'p')->findOrFail($category_id);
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
            ->with(['maxPrice', 'minPrice'])
            ->withCount(['pricesOffline', 'pricesOnline'])
            ->whereIn('category_id', $cat_ids)
            ->where('brand_id', $brand_id)
            ->where('status', 'p')
            ->orderBy($col, $dir)
            ->paginate($per_page);
    }
}
