<?php

namespace App\Http\Controllers\Site;

use App\Events\PageSpeedLogEvent;
use App\Helpers\ModuleHelper;
use App\Models\Brand;
use App\Models\BreadcrumbItem;
use App\Helpers\Helper;
use App\Http\Controllers\SiteController;
use App\Lib\Traits\AddDateToPageTitleTrait;
use App\Lib\Traits\GetActiveSellersCountTrait;
use App\Lib\Traits\GetBannersTrait;
use App\Lib\Traits\GetBrandsTrait;
use App\Lib\Traits\GetBrandTrait;
use App\Lib\Traits\GetCategoriesTrait;
use App\Lib\Traits\GetCategoryBrandPricesTrait;
use App\Lib\Traits\GetCategoryTrait;
use App\Lib\Traits\GetGuarantiesTrait;
use App\Lib\Traits\GetHeadLinksTrait;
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
use App\Models\Redirect;
use App\Models\Setting;
use Exception;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Elibyy\TCPDF\Facades\TCPDF;
use Illuminate\Support\Facades\Config;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Morilog\Jalali\Jalalian;
use Illuminate\Contracts\View\Factory;
use Illuminate\View\View;

/**
 * Class CategoryBrandPricesController
 * @package App\Http\Controllers\Site
 */
class CategoryBrandPricesController extends SiteController
{

    use GetCategoryBrandPricesTrait;
    use GetModulesTrait;
    use GetHeadLinksTrait;
    use GetCategoriesTrait;
    use GetActiveSellersCountTrait;
    use GetBrandsTrait;
    use AddDateToPageTitleTrait;
    use GetBrandTrait;
    use GetTopProductsTrait;
    use GetNewProductsTrait;
    use GetCategoryTrait;
    use GetPageTrait;
    use GetBannersTrait;
    use GetUrlMetaTrait;
    use GetRelatedArticlesTrait;
    use GetGuarantiesTrait;
    use MakeBreadcrumbTrait;


    /**
     * @param Request $request
     * @param $category_id
     * @param $brand_id
     * @param $categorybrand_aliases
     * @return RedirectResponse
     */
    public function index(Request $request, $category_id, $brand_id, $categorybrand_aliases): RedirectResponse
    {
        return redirect()->route('site.category.brand.products',
            ['category_id' => $category_id, 'brand_id' => $brand_id], 301);

        /*
        if ($category_id === 391) {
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

        $relatedCategoryBrand = DB::table('api_brand_category')->where([
            'brand_id' => $brand_id,
            'category_id' => $category_id
        ])->count();

        if ($relatedCategoryBrand == 0) {
            abort(404);
        }

        if ($ctrl) {
            return $this->preparePageData($request, $category_id, $brand_id, $categorybrand_aliases);
        } else {

            $data = $this->preparePageData($request, $category_id, $brand_id, $categorybrand_aliases);

            if (isset($data['products']) && $data['products']->currentPage() > $data['products']->lastPage()) {
                abort(404);
            }
            if (stripos($route_name, '.amp') !== false) {
                return view('site.new.category.brand.prices.amp', $data);
            } else {
                // run page-speed-log event just before rendering view
                event(new PageSpeedLogEvent('category-brand-prices'));

                return view('site.new.category.brand.prices', $data);
            }
        }
        */
    }

    public static function siteCategoryBrandPricesControllerItems(Request $request, $category_id, $brand_id, $categorybrand_aliases, $per_page = null)
    {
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

        $ifQuery = 'bot_status = \'a\' and bot_url is not null and exists(select * from wp_api_bots AS b where b.user_id = user_id and b.status = \'a\' and b.active = 1)';

        return Product::select('id', 'name', 'robots', 'last_price_updated_at')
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
            ->where('brand_id', $brand_id)
            ->orderBy('last_price_updated_at', 'desc')
            ->paginate($per_page);

        /*$prices = DB::table('api_products')
            ->select('api_products.id AS product_id', 'api_products.name AS product_name',
                'api_prices.amount', 'api_prices.updated_at', 'api_products.robots')
            ->join('api_prices', function ($join) {
                $join
                    ->on('api_products.id', '=', 'api_prices.product_id')
                    ->where('api_prices.amount', '=',
                        DB::raw('(select min(amount) from wp_api_prices where product_id = wp_api_products.id AND status = \'p\')'));
            })
            ->where('api_products.status', 'p')
            ->where('api_products.brand_id', $brand_id)
            ->whereIn('category_id', $category_ids)
            ->where('api_prices.amount', '>', 0)
            ->orderBy('api_prices.updated_at', 'desc');


        if ($with_pagination) {
            $per_page = Setting::get('front.perpage', 20);
            $prices = $prices->paginate($per_page);
        } else {
            $prices = $prices->get();
        }


        foreach ($prices as $i => $price) {
            $price->last_update = Helper::formatLastUpdate($price->updated_at);
        }


        return $prices;*/
    }

    public static function siteCategoryBrandPricesControllerData(Request $request, $category_id, $brand_id, $categorybrand_aliases)
    {


        // Get route
        $route = Route::current();


        // get cache_key
        $params = [
            'category_id' => (integer)$category_id,
            'brand_id' => (integer)$brand_id,
            'categorybrand_aliases' => $categorybrand_aliases,
            'page' => (integer)$request->input('page', 1),
        ];
        $cache_key = URL::signedRoute('site.category.brand.prices', $params);
        $key = URL::route('site.category.brand.prices', $params);

        $cachetime_price = (int)Setting::get('cachetime.price');
        $cachetime_page = (int)Setting::get('cachetime.page');


        // Load page component
        $data = Cache::remember($cache_key, 900, function () use ($cache_key, $route, $category_id, $brand_id, $categorybrand_aliases, $request) {
            // Load page
            $page = Page::where('route_uri', 'price-list_{category_id}_{brand_id}_{categorybrand_aliases}.aspx')->first();
            if (!$page)
                return null;

            // Load category
            $category = Category::find($category_id);
            if (!$category || $category->status != 'p')
                return null;


            // Load brand
            $brand = Brand::find($brand_id);
            if (!$brand || $brand->status != 'p')
                return null;


            //$categorybrand_aliases = str_replace(' ', '-', $categorybrand_aliases);

            // Check aliases
            //if (mb_strtolower($category->alias . $brand->alias) != mb_strtolower($categorybrand_aliases))
            //return null;


            // Load brands
            $brands = $category->brands()->where('status', 'p')->orderBy('page_title', 'asc')->get();


            $category_ids = array_map(function ($c) {
                return $c['id'];
            }, Category::descendantsAndSelf($category_id)->toArray());


            //dd($category_ids);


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
                $page->page_title = $page->page_title ? ($page->page_title . ' ' . $category->name . ' ' . $brand->page_title) : ($category->name . ' ' . $brand->page_title);
            }

            $page->page_title .= ' - ' . __('ITBazar');


            // Uses as h1 in page and breadcrumb
            $page->name = $page->label ? ($page->label . ' ' . $category->name . ' ' . $brand->page_title) : ($category->name . ' ' . $brand->page_title);
            $page->title = $page->title ? ($page->title . ' ' . $category->name . ' ' . $brand->page_title) : ($category->name . ' ' . $brand->page_title);


            // Load modules
            $modules = ModuleHelper::categoizeModulesByPosition($page, $route, $category);


            // Return
            return [
                'page' => $page,
                'category' => $category,
                'category_ids' => $category_ids,
                'brands' => $brands,
                'modules' => $modules,
                'brand' => $brand,
                'similars' => $similars,
                'news' => $news,
                'meta' => $meta,
            ];
        });

        //dd($data);

        if (!$data)
            abort(404);


        // Load prices
        $data['products'] = Cache::remember($cache_key . '-price', 900, function () use ($data, $request, $category_id, $brand_id, $categorybrand_aliases) {
            return self::siteCategoryBrandPricesControllerItems($request, $category_id, $brand_id, $categorybrand_aliases);
        });

        //dd($data);

        // This needed for filtering only modules for current user and by random
        $data['modules'] = ModuleHelper::filterModules($data['modules']);

        // Canonical
        $data['canonical'] = route('site.category.brand.prices',
            [
                'category_id' => (integer)$category_id,
                'brand_id' => (integer)$brand_id,
                'categorybrand_aliases' => $categorybrand_aliases,
            ]
        );

        // AMP
        $data['amp'] = route('site.category.brand.prices.amp',
            [
                'category_id' => (integer)$category_id,
                'brand_id' => (integer)$brand_id,
                'categorybrand_aliases' => $categorybrand_aliases,
            ]
        );

        $data['pageNumber'] = (int)$request->input('page', 1);

        // Correct pagination links
        $data['products']->withPath(route($route->getName(), ['category_id' => $category_id, 'brand_id' => $brand_id,
            'categorybrand_aliases' => $categorybrand_aliases]));


        if ($data['meta'] && stripos($data['meta']->page_title, '{date}') !== false) {
            $now = Jalalian::now()->format('d F Y');
            $data['page']->page_title = $data['page']->name = str_replace('{date}', 'امروز ' . $now, $data['meta']->page_title);
        }

        return $data;
    }

    /**
     * price-list_{category_id}_{brand_id}_{categorybrand_aliases}.aspx
     *
     * @param $category_id
     * @param $brand_id
     * @param $categorybrand_aliases
     * @param Request $request
     * @return View
     * @deprecated
     */
    public function index1(Request $request, $category_id, $brand_id, $categorybrand_aliases): View
    {
        $data = self::siteCategoryBrandPricesControllerData($request, $category_id, $brand_id, $categorybrand_aliases);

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

        return view('site.category.brand.prices', $data);
    }


    public function indexPdf(Request $request, $category_id, $brand_id, $categorybrand_aliases)
    {
        $data = $this->preparePageData($request, $category_id, $brand_id, $categorybrand_aliases);

        // Get route
        $route = Route::current();

        // Set tcpdf config
        Config::set('tcpdf.page_orientation', 'P');

        // set some language dependent data:
        $lg = array();
        $lg['a_meta_charset'] = 'UTF-8';
        $lg['a_meta_dir'] = 'rtl';
        $lg['a_meta_language'] = 'fa';
        $lg['w_page'] = 'page';
        TCPDF::setLanguageArray($lg);

        // set margins
        TCPDF::SetMargins(5, 23, 5);
        TCPDF::SetHeaderMargin(5);
        TCPDF::SetFooterMargin(10);

        $title = 'لیست قیمت ' . $data['category']->name . ' ' . $data['brand']->page_title;
        TCPDF::SetTitle($title . ' (چاپ)');
        TCPDF::SetFont('dejavusans', '', 10);

        // set auto page breaks
        TCPDF::SetAutoPageBreak(true, 15);

        // set image scale factor
        TCPDF::setImageScale(1);

        $now = substr(Helper::toJalali(Carbon::now()), 0, 10);

        // Logos
        $itb_logo = file_get_contents(storage_path('app/itbazar.com-logo-black-250x118.png'));

        // Header
        TCPDF::setHeaderCallback(function ($pdf) use ($data, $now, $title, $itb_logo) {
            $html =
                '<table cellpadding="3" cellspacing="0">
                    <thead>
                        <tr>
                            <th width="132" height="70"></th>
                            <th style="text-align:center;" width="300" height="70">
                                <span style="font-size:14px;font-weight:bold;"><a style="text-decoration:none;" href="' .
                route('site.category.brand.prices', ['category_id' => $data['category']->id, 'brand_id' => $data['brand']->id, 'categorybrand_aliases' => $data['category']->alias . $data['brand']->alias]) .
                '" target="_blank">' . $title . '</a></span>
                                <p>تاریخ ' . $now . '</p>
                            </th>
                            <th width="135" height="70"></th>
                        </tr>
                    </thead>
                </table>';


            // The '@' character is used to indicate that follows an image data stream and not an image file name
            //public function Image($file, $x='', $y='', $w=0, $h=0, $type='', $link='', $align='', $resize=false, $dpi=300, $palign='', $ismask=false, $imgmask=false, $border=0, $fitbox=false, $hidden=false, $fitonpage=false, $alt=false, $altimgs=array()) {
            if ($itb_logo) {
                // $pdf->Image('@' . $itb_logo, 52, 6, 45, 14);
                $pdf->Image('@' . $itb_logo, 5, 5, 35);
            }


            $pdf->SetFont('dejavusans', '', 10, '', 'false');
            $pdf->writeHTML($html, true, 0, true, 0);
        });


        // Footer
        TCPDF::setFooterCallback(function ($pdf) {
            $html = '<table><tr><td style="text-align:center;" width="510">' . $pdf->getAliasNumPage() . ' / ' . $pdf->getAliasNbPages() . '</td></tr></table>';

            $pdf->SetFont('times', '', 11, '', 'false');
            $pdf->writeHTML($html, true, 0, true, 0);
        });


        TCPDF::AddPage();

        $html = '';


        $td_style = ' style="border:1px solid #000000;text-align:center;"';


        // Loop into prices
        $html .=
            '<table cellpadding="3" cellspacing="0">
                <thead>
                    <tr>
                        <th style="border:1px solid #000000;text-align:center;font-weight:bold;" width="40"></th>
                        <th style="border:1px solid #000000;text-align:center;font-weight:bold;" width="312">' . __('Product Name') . '</th>
                        <th style="border:1px solid #000000;text-align:center;font-weight:bold;" width="125">' . __('Min Price (Rial)') . '</th>
                        <th style="border:1px solid #000000;text-align:center;font-weight:bold;" width="90">' . __('Updated At') . '</th>
                    </tr>
                </thead><tbody>';

        foreach ($data['products'] as $i => $product) {
            $html .= '<tr>
                <td' . $td_style . ' width="40">' . ($i + 1) . '</td>' .
                '<td style="border:1px solid #000000;" width="312">' . $product->name . '</td>' .
                '<td' . $td_style . ' width="125">' . number_format($product->amount) . '</td>';


            $html .= '<td' . $td_style . ' width="90">' .
                (Helper::diffForHumans($product->last_price_updated_at))
                . '</td>';

            $html .= '</tr>';
        }


        $html .= '</tbody></table>';


        $filename = $data['category']->id . '_' . $data['brand']->id . '_' . str_replace('/', '-', $now);
        TCPDF::WriteHTML($html, true, 0, true, 0);


        // Canonical
        $canonical = Str::lower(route('site.category.brand.prices',
            [
                'category_id' => (integer)$category_id,
                'brand_id' => (integer)$brand_id,
                'categorybrand_aliases' => strtolower($categorybrand_aliases),
            ]
        ));
        header('X-Robots-Tag: noindex', true);
        header('Link: <' . $canonical . '>; rel="canonical"');


        TCPDF::output($filename);

        die();
    }


    /**
     * @param $cat_ids
     * @param $brand_id
     * @param bool $with_pagination
     * @return LengthAwarePaginator|Collection
     * @throws Exception
     */
    protected function loadPrices($cat_ids, $brand_id,bool $with_pagination = false): LengthAwarePaginator|Collection
    {
        //dd($brand_id);

        $prices = DB::table('api_products')
            ->select('api_products.id AS product_id', 'api_products.name AS product_name',
                'api_prices.amount', 'api_prices.updated_at', 'api_products.robots')
            ->join('api_prices', function ($join) {
                $join
                    ->on('api_products.id', '=', 'api_prices.product_id')
                    ->where('api_prices.amount', '=',
                        DB::raw('(select min(amount) from wp_api_prices where product_id = wp_api_products.id AND status = \'p\')'));
            })
            ->where('api_products.status', 'p')
            ->where('api_products.brand_id', $brand_id)
            ->whereIn('category_id', $cat_ids)
            ->where('api_prices.amount', '>', 0)
            ->orderBy('api_prices.updated_at', 'desc');


        if ($with_pagination) {
            $per_page = Setting::get('front.perpage', 20);
            $prices = $prices->paginate($per_page);
        } else {
            $prices = $prices->get();
        }


        foreach ($prices as $i => $price) {
            $price->last_update = Helper::formatLastUpdate($price->updated_at);
        }

        return $prices;
    }

    /**
     * @param Request $request
     * @param $category_id
     * @param $brand_id
     * @param $categorybrand_aliases
     * @return array|JsonResponse
     * @throws Exception
     */
    protected function preparePageData(Request $request, $category_id, $brand_id, $categorybrand_aliases): JsonResponse|array
    {

        $route = Route::current();
        $route_name = $route->getName();
        $route_params = $route->parameters();

        $cacheKey = URL::signedRoute($route_name, $route_params);
        $sort = (int)$request->input('sort',null);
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

        // correct categorybrand_aliases
        $route->setParameter('categorybrand_aliases', $category->alias . $brand->alias);

        // urlmeta
        $urlmeta = $this->getUrlMeta('prices', $category->id, $brand->id);

        // page
        $page = $this->getPage($cacheKey, [
            'name' => $category->name . ' ' . $brand->page_title,
            'title' => $category->name . ' ' . $brand->page_title,
            'page_title' => ($urlmeta && $urlmeta->page_title) ? $urlmeta->page_title : $category->name . ' ' . $brand->page_title,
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
        $products = $this->getCategoryBrandPrices($category_id, $brand_id);

        if ($page) {
            // meta description
            if ($urlmeta && $urlmeta->meta_description) {
                $meta_description = $urlmeta->meta_description;
            } else {
                $meta_description = 'لیست قیمت ' . $category->name . ' ' . $brand->page_title .
                    ' در آی تی بازار روزانه توسط فروشگاه های اینترنتی انواع ' . $category->name . ' و نمایندگی های فروش ' .
                    $brand->name . ' به روزرسانی می گردد';
            }
            $format = ' صفحه %s از %s';
            $meta_description = $meta_description . sprintf($format, $products->currentPage(), $products->lastPage());
            $page->setAttribute('meta_description', $meta_description);
        }

        // head_links
        $head_links = [];

        if ($route_name !== 'site.category.brand.prices.pdf') {
            $head_links = $this->getHeadLinks($products);
        }

        // brands
        $brands = $this->getBrands($category->id);
        // brands_component_data
        $brands_component_data = [
            'category' => $category,
            'brand' => $brand,
            'brands' => $brands,
            'type' => 'prices',
            'class' => 'mb-5',
        ];

        $brands_count = $brands->where('prices_count','>',0)->count();

        if ($brands_count == 1) {
            $brands_component_data['title'] = 'لیست قیمت ' . $category->name . ' ' . $brand->page_title;
        } elseif ($brands_count == 2) {
            $brands_component_data['title'] = 'لیست قیمت ' . $category->name . ' ' . $brand->page_title . ' و ' . ($brand->id === $brands[0]->id ? $brands[1]->page_title : $brands[0]->page_title);
        } else {
            $brands_component_data['title'] = 'لیست قیمت ' . $category->name . ' ' . $brand->page_title . ' و ' . $brands_count . ' برند دیگر';
        }
        $brands_component_data['description'] = 'شما در حال مشاهده لیست قیمت ' . $category->name . ' ' . $brand->page_title .
            ' هستید. جهت مشاهده لیست قیمت سایر برند های ' . $category->nickname_1 . ' روی نام برند مورد نظرتان کلیک نمایید.';

        // modules
        $modules = [];
        if ($route_name !== 'site.category.brand.prices.pdf') {
            $modules = $this->getModules($cacheKey, $page, $category);
        }
        if (stripos($route_name, '.amp') !== false){
            $breadcrumb = $this->makeBreadcrumb($category,false,true);
            $link = route('site.category.brand.prices.amp',['category_id' => $category->id,'categorybrand_aliases' => $categorybrand_aliases, 'brand_id' => $brand->id]);
        }else{
            $breadcrumb = $this->makeBreadcrumb($category,false);
            $link = route('site.category.brand.prices',['category_id' => $category->id,'categorybrand_aliases' => $categorybrand_aliases, 'brand_id' => $brand_id]);
        }

        $last_item_breadcrumb = new BreadcrumbItem();
        $last_item_breadcrumb->name = $category->name . ' ' . $brand->page_title;
        $last_item_breadcrumb->icon = null;
        $last_item_breadcrumb->title = $brand->name;
        $last_item_breadcrumb->link = $link;
        $breadcrumb->push($last_item_breadcrumb);
        $data = [
            'pages' => Helper::getCustomPages($products->onEachSide(1)->links('pagination::bootstrap-4')->getData()['elements']),
            'page' => $page,
            'user' => Auth::user(),
            'route' => $route,
            'categories' => $this->getCategories(),
            'active_sellers_count' => $this->getActiveSellersCount(),
            'guaranties_count' => $this->getGuarantiesCount(),
            'modules' => $modules,
            'category' => $category,
            'products' => $products,
            'q' => $q,
            'sort' => $sort,
            'head_links' => $head_links,
            'brands' => $brands,
            'brand' => $brand,
            'current_url' => route($route_name, $route_params),
            'top_products' => $this->getTopProducts($category->id, $brand->id),
            'new_products' => $this->getNewProducts($category->id),
            'urlmeta' => $urlmeta,
            'brands_component_data' => $brands_component_data,
            'breadcrumb' => $breadcrumb,
        ];

        if ($route_name !== 'site.category.brand.prices.pdf' && $products->count()) {
            // get the latest price
            $latest = Helper::calc_attribute_in_array($products->items(), 'last_price_updated_at', 'max');

            $this->addDateToPageTitle($page, $latest->last_price_updated_at);
        }

        return $data;
    }


    /**
     * @param Request $request
     * @param $category_id
     * @param $brand_id
     * @param $categorybrand_aliases
     * @return RedirectResponse
     */
    public function amp(Request $request, $category_id, $brand_id, $categorybrand_aliases): RedirectResponse
    {
        return redirect()->route('site.category.brand.prices',
            ['category_id' => $category_id, 'brand_id' => $brand_id, 'categorybrand_aliases' => $categorybrand_aliases], 301);

        //return $this->index($request, $category_id, $brand_id, $categorybrand_aliases);
    }

    /**
     * @param Request $request
     * @param $category_id
     * @param $brand_id
     * @return JsonResponse
     */
    public function lazyCategoryBrandPrices(Request $request, $category_id, $brand_id): JsonResponse
    {
        $prices = $this->getCategoryBrandPrices($category_id,$brand_id);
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

}
