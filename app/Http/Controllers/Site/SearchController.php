<?php

namespace App\Http\Controllers\Site;

use App\Events\PageSpeedLogEvent;
use App\Helpers\Helper;
use App\Http\Controllers\SiteController;
use App\Lib\Traits\GetActiveSellersCountTrait;
use App\Lib\Traits\GetCategoriesTrait;
use App\Lib\Traits\GetGuarantiesTrait;
use App\Lib\Traits\GetPageTrait;
use App\Lib\Traits\MakeBreadcrumbTrait;
use App\Lib\Traits\SearchTrait;
use App\Models\Product;
use App\Models\Category;
use App\Models\Page;
use App\Models\Setting;
use App\Helpers\ModuleHelper;
use Elastic\Elasticsearch\Client;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * Class SearchController
 * @package App\Http\Controllers\Site
 */
class SearchController extends SiteController
{
    use GetCategoriesTrait;
    use GetActiveSellersCountTrait;
    use GetGuarantiesTrait;
    use MakeBreadcrumbTrait;
    use GetPageTrait;
    use SearchTrait;

    /**
     * @param Request $request
     * @return View
     */
    public function index(Request $request): View
    {
        $route = Route::current();
        $base_url = URL::to('/');

        $params = [
            'q' => $request->input('q', ''),
        ];
        $cache_key = URL::signedRoute('site.search', $params);
        $q = $request->input('q', null);
        $data = Cache::remember($cache_key, 900, function () use ($cache_key, $route, $q) {
            $page = Page::where('route_uri', $route->uri)->first();
            if (!$page) return null;
            $per_page = Setting::get('front.perpage', 20);
            // Uses as h1 in page and breadcrumb
            $page->name = __('Search result for :q', ['q' => $q]);
            $page->page_title = $page->page_title ? $page->page_title : $page->name;
            $page->page_title .= ' - ' . __('ITBazar');
            $modules = ModuleHelper::categoizeModulesByPosition($page, $route);
            return [
                'page' => $page,
                'modules' => $modules,
            ];
        });
        if (!$data) abort(404);
        $data['q'] = $q;
        //$data['modules'] = ModuleHelper::filterModules($data['modules']);
        $data['canonical'] = Str::lower(route('site.search'));
        $data['active_sellers_count'] = $this->getActiveSellersCount();
        $data['guaranties_count'] = $this->getGuarantiesCount();
        /****        -----         ***/
        $data['route'] = $route;

        $breadcrumb =
            [
                [
                    "name" => "آی تی بازار",
                    "icon" => "home",
                    "title" => "آی تی بازار",
                    "link" => $base_url,
                ],
                [
                    "name" => "جستجو",
                    "title" => "جستجو",
                    "link" => $base_url . '/search',
                ],
            ];
        if ($request->q) {
            $breadcrumb[] = [
                "name" => $request->q,
                "title" => $request->q,
                "link" => $base_url . $_SERVER['REQUEST_URI'],
            ];
        }
        $breadcrumb = $this->makeBreadcrumb($breadcrumb);
        $data['breadcrumb'] = $breadcrumb;
        $data['categories'] = $this->getCategories();

        // run page-speed-log event just before rendering view
        event(new PageSpeedLogEvent('search'));

        return view('search', $data);
    }

    ////////////////////////////////////////////////////new search/////////////////////////////////////////////


    /**
     * @param Request $request
     * @return View|JsonResponse
     */
    public function indexNew(Request $request): JsonResponse|View
    {
        // todo
        /**
         *  q                           E no cache
         *  page_number                 E no cache
         *  category_id                 E no cache
         *  brand_id                    E no cache
         *  sort                        E no cache
         *  cache_key                   E no cache
         */

        $extra = [];

        // q
        $extra['q'] = $request->input('q');

        // page_number
        $extra['page_number'] = (int)$request->input('page');
        $extra['page_number'] = $extra['page_number'] ? $extra['page_number'] : 1;

        // category_id
        $extra['category_id'] = (int)$request->input('category_id');

        // parent_category_id
        $extra['parent_category_id'] = 0;

        // brand_id
        $extra['brand_id'] = (int)$request->input('brand_id');

        // sort
        $extra['sort'] = 0;

        // cache_key
        $route = Route::current();
        $extra['route_name'] = $route->getName();

        $extra['cache_key'] = URL::signedRoute($extra['route_name'], array_merge($route->parameters(), [
            'q' => $extra['q'],
            'page' => $extra['page_number'],
            'category_id' => $extra['category_id'],
            'brand_id' => $extra['brand_id'],
            'sort' => $extra['sort'],
        ]));


        $ctrl = $request->input('ctrl', null);

        if ($ctrl == 'ajax' && $request->wantsJson()) {
            $data = $this->lazy1Data($extra, $request);

            return response()->json($data, 200);
        } else {
            $data = $this->eagerData($extra, $request);

            if (is_array($data)) {
                $data = array_merge($extra, $data);
            }

            return view('site.new.search', $data);
        }
    }

    /**
     * @param $extra
     * @param Request $request
     * @return array
     */
    private function lazy1Data($extra, Request $request): array
    {
        return [];
    }

    /**
     * @param $extra
     * @param Request $request
     * @return mixed
     */
    private function eagerData($extra, Request $request): mixed
    {
        /**
         *  parent_category_id          E
         *  page                        E
         *  products                    E
         *  canonical                   E
         *  active_sellers_count        E
         */

        // check cache state
        $this->checkCacheState($extra['cache_key']);
        $this->checkCacheState('all-categories-brands');
        $this->checkCacheState('categories');

        return Cache::remember($extra['cache_key'], 900, function () use ($extra) {
            $data = [
                'q' => $extra['q'],
                'page_number' => $extra['page_number'],
                'category_id' => $extra['category_id'],
                'brand_id' => $extra['brand_id'],
                'sort' => $extra['sort'],
            ];

            // page
            $data['page'] = $this->getPage($extra['cache_key'], [
                'name' => 'نتیجه جستجو برای ' . $data['q'],
                'page_title' => 'نتیجه جستجو برای ' . $data['q'],
            ]);

            // parent_category_id
            $data['parent_category_id'] = 0;

            // products

            dd($data);

            // canonical

            // active_sellers_count
            $active_sellers_count = $this->getActiveSellersCount();

            // breadcrumb
            $breadcrumb = $this->makeBreadcrumb([]);

            return [
                'page' => $page,
                'products' => null,
                'canonical' => null,
                'active_sellers_count' => $active_sellers_count,
                'breadcrumb' => $breadcrumb,
            ];
        });
    }


    /**
     * @param Request $request
     * @return LengthAwarePaginator|View|mixed
     */
    public function indexOld(Request $request): mixed
    {
        // Check ajax request
        if ($request->wantsJson()) {
            return $this->indexAjax($request);
        }


        // Get route
        $route = Route::current();

        // get cache_key
        $params = [
            'q' => $request->input('q', ''),
        ];
        $cache_key = URL::signedRoute('site.search', $params);


        $q = $request->input('q', null);


        // Load page component
        $data = Cache::remember($cache_key, 900, function () use ($cache_key, $route, $q) {
            // Load page
            $page = Page::where('route_uri', $route->uri)->first();
            if (!$page)
                return null;

            $per_page = Setting::get('front.perpage', 20);

            // Load all brands
            $allbrands = DB::table('api_brand_category')
                ->select('api_brands.id AS value', 'api_brand_category.category_id', 'api_brands.name AS text')
                ->leftJoin('api_brands', 'api_brands.id', '=', 'api_brand_category.brand_id')
                ->orderBy('api_brands.name', 'asc')
                ->get();

            // Load all categories
            $allcategories = Category::select('id AS value', 'name AS text')
                ->whereNull('parent_id')
                ->orderBy('ordering', 'asc')
                ->get();

            // Load all subcategories
            $allsubcategories = Category::select('id AS value', 'name AS text', 'parent_id')
                ->whereNotNull('parent_id')
                ->orderBy('ordering', 'asc')
                ->get();

            // Uses as h1 in page and breadcrumb
            $page->name = __('Search result for :q', ['q' => $q]);


            // SEO
            $page->page_title = $page->page_title ? $page->page_title : $page->name;
            $page->page_title .= ' - ' . __('ITBazar');


            // Load modules
            $modules = ModuleHelper::categoizeModulesByPosition($page, $route);


            // Return
            return [
                'page' => $page,
                //'products' => $products,
                'allbrands' => $allbrands,
                'allcategories' => $allcategories,
                'allsubcategories' => $allsubcategories,
                'modules' => $modules,
            ];
        });

        if (!$data)
            abort(404);

        // Load prices
        $data['products'] = Cache::remember($cache_key . '-price', 900, function () use ($data, $request) {

            return $this->loadProducts($request);
        });

        $data['q'] = $q;

        // This needed for filtering only modules for current user and by random
        $data['modules'] = ModuleHelper::filterModules($data['modules']);

        // Canonical
        $data['canonical'] = Str::lower(route('site.search'));

        $data['categories'] = $this->getCategories();

        $data['active_sellers_count'] = $this->getActiveSellersCount();
        $data['guaranties_count'] = $this->getGuarantiesCount();

        // component_data, modules_data
        return view('search', $data);
    }


    /**
     * @param Request $request
     * @return LengthAwarePaginator
     */
    public function indexAjax(Request $request): LengthAwarePaginator
    {
        return $this->loadProducts($request);
    }


    /**
     * @param Request $request
     * @return mixed
     */
    protected function loadProducts(Request $request): mixed
    {

        list($col, $dir) = explode('|', $request->input('sort', 'last_price_updated_at|desc'));
        $col = $col ? $col : 'last_price_updated_at';
        $dir = $dir ? $dir : 'desc';

        $col = 'api_products.' . $col;

        $per_page = Setting::get('front.perpage', 20);
        $q = $request->input('q', null);
        $category_id = $request->input('category_id', null);
        $parent_category_id = $request->input('parent_category_id', null);
        $brand_id = $request->input('brand_id', null);

        $date = now();
        $date->subDays(15);

        return Product::select(['api_products.id', 'api_products.name',
            //'api_products.title',
            //'api_products.robots',
            //'api_products.updated_at',
            DB::raw('IF(MIN(wp_price_bot.amount) IS NULL, MIN(wp_price_all.amount), MIN(wp_price_bot.amount)) AS amount')])
            ->leftJoin('api_prices AS price_bot', function ($join) use ($date) {
                $join
                    ->on('price_bot.product_id', '=', 'api_products.id')
                    ->where('price_bot.status', 'p')
                    ->where('price_bot.updated_at', '>=', $date->format('Y-m-d H:i:s'))
                    ->where('price_bot.last_updated_by', 'BOT');
            })
            ->leftJoin('api_prices AS price_all', function ($join) use ($date) {
                $join
                    ->on('price_all.product_id', '=', 'api_products.id')
                    ->where('price_all.status', '=', 'p')
                    ->where('price_all.updated_at', '>=', $date->format('Y-m-d H:i:s'));
            })
            ->with([
                'image' => function ($query) {
                    $query->select('id', 'fileable_id', 'fileable_type', 'path');
                }
            ])
            ->where('api_products.status', 'p')
            ->where(function ($query) use ($q) {
                if ($q !== null) {
                    if (stripos($q, 'id:') === 0) {
                        $query->where('api_products.id', (int)substr($q, 3));
                    } else {
                        $query
                            ->where('api_products.name', 'like', '%' . $q . '%')
                            ->orWhere('api_products.title', 'like', '%' . $q . '%')
                            ->orWhere('api_products.page_title', 'like', '%' . $q . '%')
                            ->orWhere('api_products.meta_keywords', 'like', '%' . $q . '%')
                            ->orWhere('api_products.meta_description', 'like', '%' . $q . '%');
                    }
                }
            })
            ->where(function ($query) use ($brand_id) {
                if ($brand_id !== null) {
                    $query->where('api_products.brand_id', $brand_id);
                }
            })
            ->where(function ($query) use ($category_id) {
                if ($category_id !== null) {
                    $category_ids = array_map(function ($c) {
                        return $c['id'];
                    }, Category::descendantsAndSelf($category_id)->toArray());

                    $query->whereIn('api_products.category_id', $category_ids);
                }
            })
            ->where(function ($query) use ($parent_category_id) {
                if ($parent_category_id !== null) {
                    $category_ids = array_map(function ($c) {
                        return $c['id'];
                    }, Category::descendantsAndSelf($parent_category_id)->toArray());

                    $query->whereIn('api_products.category_id', $category_ids);
                }
            })
            ->groupBy(['api_products.id'])
            ->orderBy($col, $dir)
            ->paginate($per_page);
    }


    /**
     * @param Request $request
     * @return RedirectResponse|Redirector
     */
    public function oldIndex(Request $request): Redirector|RedirectResponse
    {
        return redirect(route('site.search', ['q' => $request->input('q', '')]), 301);
    }

}
