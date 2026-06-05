<?php

namespace App\Http\Controllers\Site;

use App\Events\PageSpeedLogEvent;
use App\Helpers\ModuleHelper;
use App\Models\Guaranty;
use App\Helpers\Helper;
use App\Http\Controllers\SiteController;
use App\Lib\Traits\GetActiveSellersCountTrait;
use App\Lib\Traits\GetCategoriesTrait;
use App\Lib\Traits\GetGuarantiesTrait;
use App\Lib\Traits\GetGuarantyCategoryBrandsTrait;
use App\Lib\Traits\GetGuarantyProductsTrait;
use App\Lib\Traits\GetGuarantyTrait;
use App\Lib\Traits\GetHeadLinksTrait;
use App\Lib\Traits\GetModulesTrait;
use App\Lib\Traits\GetNewProductsTrait;
use App\Lib\Traits\GetPageTrait;
use App\Lib\Traits\GetTopProductsTrait;
use App\Lib\Traits\GetUserMenuTrait;
use App\Models\Page;
use App\Models\Price;
use App\Models\Product;
use App\Models\Redirect;
use App\Models\Setting;
use Carbon\Carbon;
use Elibyy\TCPDF\Facades\TCPDF;
use Exception;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Foundation\Application as Application1;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Illuminate\Contracts\View\Factory;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Illuminate\Contracts\View\View as View1;

/**
 * Class GuarantyController
 * @package App\Http\Controllers\Site
 */
class GuarantyController extends SiteController
{

    use GetCategoriesTrait;
    use GetActiveSellersCountTrait;
    use GetModulesTrait;
    use GetGuarantiesTrait;
    use GetGuarantyTrait;
    use GetTopProductsTrait;
    use GetNewProductsTrait;
    use GetGuarantyProductsTrait;
    use GetUserMenuTrait;
    use GetGuarantyCategoryBrandsTrait;
    use GetHeadLinksTrait;
    use GetPageTrait;


    public function __construct()
    {
        parent::__construct();

        $this->middleware('throttle:6,1')->only('vote');
    }

    /**
     * @param Request $request
     * @param null $per_page
     * @return mixed
     */
    public static function siteGuarantyControllerItems(Request $request, $per_page = null): mixed
    {
        $q = $request->input('q', null);
        list($col, $dir) = Helper::prepareSort(['name', 'score'], -2);

        if (!$per_page) {
            $per_page = Setting::get('front.perpage', 20);
        }

        return Guaranty::select('id', 'name', 'alias', 'score', 'users_score_average', 'users_score_count')
            ->with([
                'image' => function ($query) {
                    $query->select('id', 'fileable_id', 'fileable_type', 'path', 'title', 'alt', 'link', 'link_target',
                        'ordering', 'rel');
                }
            ])
            ->where(function ($query) use ($q) {
                if ($q !== null) {
                    $query
                        ->orWhere('name', 'like', '%' . $q . '%')
                        ->orWhere('page_title', 'like', '%' . $q . '%')
                        ->orWhere('company_name', 'like', '%' . $q . '%')
                        ->orWhere('tel', 'like', '%' . $q . '%')
                        ->orWhere('fax', 'like', '%' . $q . '%')
                        ->orWhere('address', 'like', '%' . $q . '%')
                        ->orWhere('email', 'like', '%' . $q . '%')
                        ->orWhere('website', 'like', '%' . $q . '%');
                }
            })
            ->where('status', 'p')
            ->orderBy($col, $dir)
            ->paginate($per_page);
    }

    /**
     * @param Request $request
     * @return mixed
     */
    public static function siteGuarantyControllerData(Request $request): mixed
    {
        // Get route
        $route = Route::current();
        $sort = (int)$request->input('sort', '-2');

        // get cache_key
        $params = [
            'sort' => $sort,
            'page' => (int)$request->input('page', 1),
        ];
        $cache_key = URL::signedRoute('site.guaranties', $params);
        $cachetime_page = (int)Setting::get('cachetime.page');

        // Load page component
        $data = Cache::remember($cache_key, 900, function () use ($cache_key, $route) {
            // Load page
            $page = Page::select('id', 'name', 'label', 'title', 'route_uri', 'route_name', 'type', 'page_title', 'meta_keywords',
                'meta_description', 'description', 'css_class', 'status', 'created_at', 'updated_at', '_lft', '_rgt', 'parent_id'
            )->where('route_uri', 'guaranties')->first();

            if (!$page)
                return null;

            // SEO
            $page->page_title .= ' - ' . __('ITBazar');

            // Uses as h1 in page and breadcrumb
            $page->name = $page->label;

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

        // Load guaranties
        $data['q'] = $request->input('q', '');
        $data['sort'] = $sort;
        $data['guaranties'] = self::siteGuarantyControllerItems($request);
        // Correct pagination links
        $data['guaranties']->withPath(route($route->getName(), ['sort' => $data['sort'], 'q' => $data['q']]));
        $data['pageNumber'] = (int)$request->input('page', 1);


        // This needed for filtering only modules for current user and by random
        $data['modules'] = ModuleHelper::filterModules($data['modules']);

        // Canonical
        $data['canonical'] = Str::lower(route('site.guaranties'));

        // AMP
        $data['amp'] = Str::lower(route('site.guaranties.amp'));

        return $data;
    }


    /**
     * @param Request $request
     * @param $guaranty_alias
     * @return mixed
     */
    public static function siteGuarantyControllerItem(Request $request, $guaranty_alias): mixed
    {
        // Get route
        $route = Route::current();

        // get cache_key
        $params = [
            'guaranty_alias' => $guaranty_alias
        ];
        $cache_key = URL::signedRoute('site.guaranty', $params);
        $cachetime_page = (int)Setting::get('cachetime.page');

        // Load page component
        $data = Cache::remember($cache_key, $cachetime_page, function () use ($cache_key, $route, $guaranty_alias) {
            // Load page
            $page = Page::where('route_uri', 'guaranties/{guaranty_alias}')->first();
            if (!$page)
                return null;

            // Load guaranty
            $guaranty = Guaranty::select('id', 'name', 'alias', 'company_name', 'website', 'tel', 'fax', 'address', 'email', 'status',
                'score', 'users_score_average', 'users_score_count', 'description', 'page_title', 'meta_keywords', 'meta_description')
                ->with(['image'])
                ->where('alias',
                    $guaranty_alias)
                ->first();


            if (!$guaranty || $guaranty->status != 'p')
                return null;

            // SEO
            $page->page_title = $guaranty->page_title ? $guaranty->page_title : ($page->page_title ? ($page->page_title . ' ' . $guaranty->name . ' ' . __('address and tel')) : $guaranty->name . ' ' . __('address and tel'));
            $page->page_title .= ' - ' . __('ITBazar');
            $page->meta_keywords = $guaranty->meta_keywords ? $guaranty->meta_keywords : $page->meta_keywords;
            $page->meta_description = $guaranty->meta_description ? $guaranty->meta_description : $page->meta_description;

            // Uses as h1 in page and breadcrumb
            $page->name = $page->label ? $page->label . ' ' . $guaranty->name : $guaranty->name;
            $page->title = $page->title ? $page->title . ' ' . $guaranty->name : $guaranty->name;

            // Set page properties
            $page->parent->name = __('Guaranties - 1');

            // Load modules
            $modules = ModuleHelper::categoizeModulesByPosition($page, $route);


            // Return
            return [
                'page' => $page,
                'guaranty' => $guaranty,
                'modules' => $modules,
            ];
        });

        if (!$data)
            abort(404);

        // This needed for filtering only modules for current user and by random
        $data['modules'] = ModuleHelper::filterModules($data['modules']);

        // Canonical
        $data['canonical'] = route('site.guaranty', ['guaranty_alias' => $guaranty_alias]);

        // AMP
        $data['amp'] = route('site.guaranty.amp', ['guaranty_alias' => $guaranty_alias]);

        $voteState = 0; // 0:user not login, 1: user login and can vote,  2: user login but can not vote
        $user = Auth::user();
        if ($user) {
            $voteState = 2;
            if (!$user->guaranties()->where('id', $data['guaranty']->id)->first()) {
                $voteState = 1;
            }
        }
        $data['voteState'] = $voteState;

        return $data;
    }

    private static function getPricesGroupByCategoryAndBrandByGuarantyId($guaranty_id, $count = 100, $fifteenDays = true): array
    {
        $ifQuery = 'bot_status = \'a\' and bot_url is not null and exists(select * from wp_api_bots AS b where b.user_id = user_id and b.status = \'a\' and b.active = 1)';

        $now = Carbon::now();
        $now->subDays(15);
        $now = $now->format('Y-m-d H:i:s');


        $products = Product::select('id', 'name', 'robots', 'category_id', 'brand_id', 'last_price_updated_at')
            ->with(
                [
                    'minPriceNewOld' => function ($query) use ($ifQuery, $fifteenDays, $guaranty_id, $now) {
                        $query
                            ->select('id', 'product_id', 'user_id', 'amount', 'url', 'bot_url', 'updated_at', 'guaranty_duration',
                                DB::raw('(select IF(' . $ifQuery . ', \'online\', \'offline\')) as type'))
                            ->where('guaranty_id', $guaranty_id);

                        if ($fifteenDays) {
                            $query->where('updated_at', '>', $now);
                        }
                    },
                    'minPriceNewOld.user' => function ($query) {
                        $query->select('id', 'city_id');
                    },
                    'minPriceNewOld.user.city' => function ($query) {
                        $query->select('id', 'name');
                    },
                    'minPriceNewOld.user.seller' => function ($query) {
                        $query->select('id', 'user_id', 'store_name', 'alias', 'website', 'tel');
                    },
                    'category' => function ($query) {
                        $query->select('id', 'name');
                    },
                    'brand' => function ($query) {
                        $query->select('id', 'page_title');
                    },
                ])
            ->whereHas('minPriceNewOld', function ($query) use ($guaranty_id, $fifteenDays, $now) {
                $query->where('guaranty_id', $guaranty_id);

                if ($fifteenDays) {
                    $query->where('updated_at', '>', $now);
                }
            })
            ->where('status', 'p')
            ->take($count)
            ->get()
            ->sortByDesc(function ($product) {
                return $product->minPriceNewOld->updated_at->format('Y-m-d H:i:s');
            })
            ->sortByDesc(function ($product) {
                return $product->minPriceNewOld->type;
            });

        $result = [];
        foreach ($products as $i => $product) {
            if (!isset($result[$product->category_id])) {
                $category = new \stdClass();
                $category->id = $product->category_id;
                $category->name = $product->category->name;

                $result[$product->category_id] = $category;
            } else {
                $category = $result[$product->category_id];
            }

            if (!isset($category->brands)) {
                $category->brands = [];
            }

            if (!isset($category->brands[$product->brand_id])) {
                $brand = new \stdClass();
                $brand->id = $product->brand_id;
                $brand->page_title = $product->brand->page_title;
                $brand->amp_link = $product->brand->amp_link;

                $category->brands[$product->brand_id] = $brand;
            } else {
                $brand = $category->brands[$product->brand_id];
            }

            if (!isset($brand->products)) {
                $brand->products = [];
            }

            if (!isset($brand->products[$product->id])) {
                $brand->products[$product->id] = $product;
            }
        }

        //dd($result);


        return $result;
    }

    /**
     * @param Request $request
     * @param $guaranty_alias
     * @return mixed
     */
    public static function siteGuarantyControllerPrices(Request $request, $guaranty_alias): mixed
    {
        // Get route
        $route = Route::current();
        // get cache_key
        $params = [
            'guaranty_alias' => $guaranty_alias,
        ];
        $cache_key = URL::signedRoute('site.guaranty.prices', $params);
        $cachetime_price = (int)Setting::get('cachetime.price');
        $cachetime_page = (int)Setting::get('cachetime.page');

        // Load page component
        $data = Cache::remember($cache_key, $cachetime_page, function () use ($cache_key, $route, $guaranty_alias, $request) {
            // Load page

            $page = Page::select('id', 'name', 'label', 'title', 'route_uri', 'route_name', 'type', 'page_title', 'meta_keywords',
                'meta_description', 'description', 'css_class', 'status', 'created_at', 'updated_at', '_lft', '_rgt', 'parent_id'
            )
                ->where('route_uri', 'guaranties/{guaranty_alias}/pricelist')->first();
            if (!$page)
                return null;


            // Load guaranty
            $guaranty = Guaranty::select('id', 'name', 'alias', 'company_name', 'website', 'tel', 'fax', 'address', 'email', 'status',
                'score', 'users_score_average', 'users_score_count', 'description', 'page_title', 'meta_keywords', 'meta_description')
                ->with(['image'])
                ->where('alias', $guaranty_alias)
                ->published()
                ->first();
            if (!$guaranty)
                return null;

            // Load news
            $news = Helper::getNewestProducts();


            // SEO
            $meta = Helper::getUrlMeta($request);
            if ($meta) {
                $page->page_title = $meta->page_title;
                $page->meta_keywords = $meta->meta_keywords;
                $page->meta_description = $meta->meta_description;
            } else {
                $page->page_title = $page->page_title ? $page->page_title . ' ' . $guaranty->name : $guaranty->name;
                $page->meta_keywords = '';
                $page->meta_description = '';
            }
            $page->page_title .= ' - ' . __('ITBazar');


            // Uses as h1 in page and breadcrumb
            $page->name = $page->label ? $page->label . ' ' . $guaranty->name : $guaranty->name;
            $page->title = $page->title ? $page->title . ' ' . $guaranty->name : $guaranty->name;
            $page->parent->name = $page->parent->label ? $page->parent->label . ' ' . $guaranty->name : $guaranty->name;
            $page->parent->parent->name = __('Guaranties - 1');

            // Load modules
            $modules = ModuleHelper::categoizeModulesByPosition($page, $route);


            // Return data
            return [
                'page' => $page,
                'guaranty' => $guaranty,
                //'guaranty_prices_categories' => $categories,
                'modules' => $modules,
                'news' => $news,
                'meta' => $meta,
            ];
        });


        if (!$data)
            abort(404);

        // Load prices
        $categories = Cache::remember($cache_key . '-price', $cachetime_price, function () use ($data) {

            $guaranty_id = $data['guaranty']->id;

            $categories = self::getPricesGroupByCategoryAndBrandByGuarantyId($guaranty_id);

            if (!count($categories)) {
                $categories = self::getPricesGroupByCategoryAndBrandByGuarantyId($guaranty_id, 100, false);
            }
            return $categories;
        });

        $data['guaranty_prices_categories'] = $categories;

        // This needed for filtering only modules for current user and by random
        $data['modules'] = ModuleHelper::filterModules($data['modules']);

        // Canonical
        $data['canonical'] = route('site.guaranty.prices',
            [
                'guaranty_alias' => $guaranty_alias,
            ]
        );

        // AMP
        $data['amp'] = route('site.guaranty.prices.amp',
            [
                'guaranty_alias' => $guaranty_alias,
            ]
        );

        return $data;
    }


    /**
     * @param Request $request
     * @param $guaranty_alias
     * @return void
     */
    public static function siteGuarantyControllerPricesPdf(Request $request, $guaranty_alias): void
    {
        $data = self::siteGuarantyControllerPrices($request, $guaranty_alias);
        $filename = storage_path('app/pdf/guaranties/guaranty-' . $data['guaranty']->id . '.pdf');
        $now = substr(Helper::toJalali(Carbon::now()), 0, 10);

        $readFromCache = false;
        if (file_exists($filename)) {
            $cdate = new Carbon(filemtime($filename));
            $ndate = Carbon::now();

            if ($ndate->diffInSeconds($cdate) < 900) {
                $readFromCache = true;
            }
        }
        if ($readFromCache === false) {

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
            TCPDF::SetMargins(5, 50, 5);
            TCPDF::SetHeaderMargin(5);
            TCPDF::SetFooterMargin(10);

            $title = 'لیست قیمت محصولات گارانتی ' . $data['guaranty']->name;
            TCPDF::SetTitle($title . ' (چاپ)');
            TCPDF::SetFont('dejavusans', '', 10);

            // set auto page breaks
            TCPDF::SetAutoPageBreak(true, 15);

            // set image scale factor
            TCPDF::setImageScale(1);


            // Logos
            $itb_logo = file_get_contents(storage_path('app/itbazar.com-logo-black-250x118.png'));

            if ($guarantyImage = $data['guaranty']->image) {
                $guaranty_logo = file_get_contents($guarantyImage['complete_path']['medium']);
            } else {
                $guaranty_logo = file_get_contents(storage_path('app/guarantee-logo-placeholder.png'));
            }

            // Header
            TCPDF::setHeaderCallback(function ($pdf) use ($data, $now, $title, $itb_logo, $guaranty_logo) {
                $html =
                    '<table cellpadding="3" cellspacing="0">
                    <thead>
                        <tr>
                            <th width="132" height="70"></th>
                            <th style="text-align:center;" width="300" height="70">
                                <span style="font-size:14px;font-weight:bold;">' . $title . '</span>
                                <p>تاریخ ' . $now . '</p>
                            </th>
                            <th width="135" height="70"></th>
                        </tr>
                        <tr>
                            <td colspan="3" style="border-top:1px solid #000000;">' . $data['guaranty']->address . ' - تلفن: ' . $data['guaranty']->tel . '</td>
                        </tr>
                        <tr>
                            <td colspan="3" style="text-align:left;" dir="ltr">' . $data['guaranty']->website . '</td>
                        </tr>
                    </thead>
                </table>';

                // The '@' character is used to indicate that follows an image data stream and not an image file name
                //public function Image($file, $x='', $y='', $w=0, $h=0, $type='', $link='', $align='', $resize=false, $dpi=300, $palign='', $ismask=false, $imgmask=false, $border=0, $fitbox=false, $hidden=false, $fitonpage=false, $alt=false, $altimgs=array()) {
                $pdf->Image('@' . $itb_logo, 5, 5, 40);
                $pdf->Image('@' . $guaranty_logo, 165, 5, 30, 23);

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


            // Loop into prices
            foreach ($data['guaranty_prices_categories'] as $cat) {
                $link = route('site.category.products', ['category_id' => $cat->id]);
                $html .= '<h2 style="text-align:center;"><a href="' . $link . '" style="text-decoration:none;">' . 'خرید ' . $cat->name . '</a></h2>';

                foreach ($cat->brands as $brand) {
                    $html .= '<h3>' . $brand->page_title . '</h3>';

                    $html .=
                        '<table cellpadding="3" cellspacing="0">
                        <thead>
                            <tr>
                                <th style="border:1px solid #000000;text-align:center;font-weight:bold;" width="247">' . __('Product Name') . '</th>
                                <th style="border:1px solid #000000;text-align:center;font-weight:bold;" width="80">' . __('Updated At') . '</th>
                                <th style="border:1px solid #000000;text-align:center;font-weight:bold;" width="100">' . __('Price (Rial)') . '</th>
                                <th style="border:1px solid #000000;text-align:center;font-weight:bold;" width="90">' . __('Store') . '</th>
                                <th style="border:1px solid #000000;text-align:center;font-weight:bold;" width="50">' . __('Duration (Month)') . '</th>
                            </tr>
                        </thead><tbody>';

                    foreach ($brand->products as $product) {
                        $html .= '<tr><td style="border:1px solid #000000;font-size:10px;" width="247">' . $product->name . '</td>';

                        $d = explode(' ', $product->minPriceNewOld->last_update);
                        $html .= '<td style="border:1px solid #000000;text-align:center;font-size:10px;" width="80">' . $d[0] . __('DATE-' . $d[1]) . '</td>';


                        $html .= '<td style="border:1px solid #000000;text-align:center;font-size:10px;" width="100">' . number_format($product->minPriceNewOld->amount) . '</td>
                            <td style="border:1px solid #000000;text-align:center;font-size:10px;" width="90">' . $product->minPriceNewOld->user->seller->store_name . '</td>';


                        $html .= '<td style="border:1px solid #000000;text-align:center;font-size:10px;" width="50">' . ($product->minPriceNewOld->guaranty_duration > 0 ? $product->minPriceNewOld->guaranty_duration : '') . '</td>
                        </tr>';
                    }

                    $html .= '</tbody></table>';
                }
            }

            TCPDF::WriteHTML($html, true, 0, true, 0);
            header('Link: <' . $data['canonical'] . '>; rel="canonical"');

            TCPDF::output(storage_path('app/pdf/guaranties/' . 'guaranty-' . $data['guaranty']->id . '.pdf'), 'F');
        }

        $filenameOut = 'guaranty-' . $data['guaranty']->id . '_' . str_replace('/', '-', $now) . '.pdf';
        $length = filesize($filename);

        header('X-Robots-Tag: noindex', true);
        header('Content-Type: application/pdf');
        header('Cache-Control: private, must-revalidate, post-check=0, pre-check=0, max-age=1');
        header('Pragma: public');
        header('Expires: Sat, 26 Jul 1997 05:00:00 GMT'); // Date in the past
        header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT');
        header('Content-Disposition: inline; filename="' . $filenameOut . '"');
        header('Content-Length: ' . $length);
        header('Link: <' . $data['canonical'] . '>; rel="canonical"');
        readfile($filename);

        die();
    }

    /**
     * @param Request $request
     * @param $guaranty_alias
     * @return Application|Factory|View1|Application1|RedirectResponse|Redirector
     */
    public function index(Request $request, $guaranty_alias): Application1|View1|Factory|Redirector|RedirectResponse|Application
    {
        $route = Route::current();
        $route_name = $route->getName();
        $route_params = $route->parameters();
        $cacheKey = URL::signedRoute($route_name, $route_params);
        $main_url = URL::to('/') . '/';
        //<==urldecode
        $url = str_replace($main_url, '', URL::current());
        $decoded = urldecode($url);
        if ($decoded !== $url) {
            $url = $decoded;
        }
        $redirect = Redirect::where('request', $url)->first();
        if ($redirect) {
            $url = $main_url . $redirect->destination;
            return redirect($url, 301);
        }
        // guaranty
        $guaranty = $this->getGuaranty($guaranty_alias);
        if (!$guaranty) {
            abort(404);
        }

        // page
        $page = $this->getPage($cacheKey, [
            'name' => $guaranty->name,
            'title' => $guaranty->name . ' (آدرس و تلفن)',
            'page_title' => $guaranty->name . ' (آدرس و تلفن)'
        ]);

        // products
        $products = $this->getGuarantyProducts($guaranty->id);
        // percents
        $percents = $guaranty->getUsersScoresPercents();

        $data = [
            'user' => Auth::user(),
            'page' => $page,
            'route' => Route::current(),
            'canonical' => route($route_name, $route_params),
            'amp' => route('site.guaranty.amp', $route_params),
            'guaranty' => $guaranty,
            'percents' => $percents,
            'categories' => $this->getCategories(),
            'products' => $products,
            'active_sellers_count' => $this->getActiveSellersCount(),
            'guaranties_count' => $this->getGuarantiesCount(),
            'modules' => $this->getModules($cacheKey, $page),
            'user_menu' => $this->getUserMenu(),
            'category_brands' => $this->getGuarantyCategoryBrands($guaranty->id),
        ];

        // run page-speed-log event just before rendering view
        event(new PageSpeedLogEvent('guaranty'));

        return view('site.new.guaranty', $data);
    }

    /**
     * @param Request $request
     * @return Factory|View
     */
    public function guaranties(Request $request): Factory|View
    {
        $route_name = 'site.guaranties';
        $route_params = [];
        $cache_key = URL::signedRoute($route_name, $route_params);

        $sort = (int)$request->input('sort', -2);
        $q = $request->input('q', null);

        // page
        $page = $this->getPage($cache_key);

        // guaranties
        $guaranties = $this->getGuaranties();

        // head_links
        $head_links = $this->getHeadLinks($guaranties);

        $data = [
            'page' => $page,
            'route' => Route::current(),
            'modules' => $this->getModules($cache_key, $page),
            'categories' => $this->getCategories(),
            'active_sellers_count' => $this->getActiveSellersCount(),
            'guaranties_count' => $this->getGuarantiesCount(),
            'guaranties' => $guaranties,
            'sort' => $sort,
            'q' => $q,
            'head_links' => $head_links,
        ];

        // run page-speed-log event just before rendering view
        event(new PageSpeedLogEvent('guaranties'));

        return view('site.new.guaranties', $data);
    }

    /**
     * @param Request $request
     * @return Factory|View|mixed
     *
     * @deprecated
     */
    public function guaranties1(Request $request): mixed
    {
        // Check ajax request
        if ($request->wantsJson()) {
            return self::siteGuarantyControllerItems($request);
        }

        $data = self::siteGuarantyControllerData($request);

        $data['categories'] = $this->getCategories();
        $data['active_sellers_count'] = $this->getActiveSellersCount();

        return view('site.guaranties', $data);
    }

    /**
     * @param Request $request
     * @return RedirectResponse
     */
    public function ampGuaranties(Request $request): RedirectResponse
    {
        return redirect()->route('site.guaranties', [], 301);

        /*$data = self::siteGuarantyControllerData($request);

        $data['user'] = Auth::user();
        $data['categories'] = $this->getCategories();

        //$data
        return view('site.guaranties.amp', $data);*/
    }

    /**
     * @param Request $request
     * @return Application|RedirectResponse|Redirector
     */
    public function guarantiesOldUrl(Request $request): Redirector|RedirectResponse|Application
    {
        return redirect(route('site.guaranties'), 301);
    }

    /**
     * @param Request $request
     * @param $guaranty_id
     * @return Application|RedirectResponse|Redirector
     */
    public function indexOldUrl(Request $request, $guaranty_id): Redirector|RedirectResponse|Application
    {
        $guaranty = Guaranty::findOrFail($guaranty_id);

        return redirect(route('site.guaranty', ['guaranty_alias' => $guaranty->alias]), 301);
    }

    /**
     * @param Request $request
     * @param $guaranty_alias
     * @return Factory|View
     *
     * @deprecated
     */
    public function index1(Request $request, $guaranty_alias): Factory|View
    {
        $data = self::siteGuarantyControllerItem($request, $guaranty_alias);

        $data['categories'] = $this->getCategories();
        $data['active_sellers_count'] = $this->getActiveSellersCount();

        return view('site.guaranty', $data);
    }

    /**
     * @param Request $request
     * @param $guaranty_alias
     * @return RedirectResponse
     */
    public function amp(Request $request, $guaranty_alias): RedirectResponse
    {
        return redirect()->route('site.guaranty', ['guaranty_alias' => $guaranty_alias], 301);

        /*$data = self::siteGuarantyControllerItem($request, $guaranty_alias);

        $data['user'] = Auth::user();
        $data['user_menu'] = $this->getUserMenu();
        $data['category_brands'] = $this->getGuarantyCategoryBrands($data['guaranty']->id);

        return view('site.guaranty.amp', $data);*/
    }

    /**
     * @param Request $request
     * @param $guaranty_alias
     * @return JsonResponse
     */
    public function vote(Request $request, $guaranty_alias): JsonResponse
    {
        $score = min($request->score, 5);
        $guaranty = Guaranty::where('alias', $guaranty_alias)->first();
        if (!$guaranty || !$score) {
            abort(404);
        }
        if (Auth::check()) {
            $user = Auth::user();
            $user->guaranties()->sync([$guaranty->id => ['score' => $score]]);
        } else {
            $table = DB::table('api_guaranty_user');
            $row = $table
                ->where('ip', $request->ip())
                ->where('guaranty_id', $guaranty->id);
            $row->exists() ? $row->update(['score' => $score]) : $table->insert([
                'score' => $score,
                'ip' => $request->ip(),
                'guaranty_id' => $guaranty->id
            ]);
        }
        $guaranty->reCalculateUsersScores();
        session(['cache:clear' => 1]);
        return response()->json([
            'score' => $guaranty->users_score_average ?: round($guaranty->score, 1),
            'count' => $guaranty->users_score_count ?: 1,
            'percents' => $guaranty->getUsersScoresPercents()
        ]);
    }

    /**
     * @param Request $request
     * @param $guaranty_id
     * @param $guaranty_alias
     * @return Application|RedirectResponse|Redirector
     */
    public function pricesOldUrl(Request $request, $guaranty_id, $guaranty_alias): Redirector|RedirectResponse|Application
    {
        $guaranty = Guaranty::findOrFail($guaranty_id);
        return redirect(route('site.guaranty.prices', ['guaranty_alias' => $guaranty->alias]), 301);
    }


    /**
     * @param Request $request
     * @param $guaranty_alias
     * @return Application|Factory|View
     */
    public function prices(Request $request, $guaranty_alias): Factory|View|Application
    {
        $data = self::siteGuarantyControllerPrices($request, $guaranty_alias);
        $data['active_sellers_count'] = $this->GetActiveSellersCount();
        $data['guaranties_count'] = $this->GetGuarantiesCount();
        $data['categories'] = $this->getCategories();

        // run page-speed-log event just before rendering view
        event(new PageSpeedLogEvent('guaranty-prices'));

        return view('site.guaranty.prices', $data);
    }

    /**
     * @param Request $request
     * @param $guaranty_id
     * @param $guaranty_alias
     * @return Application|RedirectResponse|Redirector
     */
    public function pricesPdfOldUrl(Request $request, $guaranty_id, $guaranty_alias): Redirector|RedirectResponse|Application
    {
        $guaranty = Guaranty::findOrFail($guaranty_id);

        return redirect(route('site.guaranty.prices.pdf', ['guaranty_alias' => $guaranty->alias]), 301);
    }

    /**
     * @param Request $request
     * @param $guaranty_alias
     * @throws Exception
     */
    public function pricesPdf(Request $request, $guaranty_alias)
    {
        self::siteGuarantyControllerPricesPdf($request, $guaranty_alias);
    }

    /**
     * @param Request $request
     * @param $guaranty_alias
     * @return RedirectResponse
     */
    public function pricesAmp(Request $request, $guaranty_alias): RedirectResponse
    {
        return redirect()->route('site.guaranty.prices', ['guaranty_alias' => $guaranty_alias], 301);

        /*$data = self::siteGuarantyControllerPrices($request, $guaranty_alias);
        return view('site.guaranty.prices.amp', $data);*/
    }


    /**
     * @param $categories
     * @param $guaranty_id
     * @return mixed
     *
     * @deprecated
     */
    protected function loadPrices1($categories, $guaranty_id): mixed
    {
        $category_ids = array_map(function ($c) {
            return $c->id;
        }, $categories);


        $prices = Price::select('api_categories.id as category_id', 'api_brands.id as brand_id',
            'api_prices.guaranty_duration', 'api_prices.amount', 'api_prices.updated_at',
            'api_products.id as product_id', 'api_products.name AS product_name',
            'api_sellers.store_name', 'api_sellers.alias as seller_alias', 'api_products.robots')
            ->leftJoin('api_products', 'api_products.id', '=', 'api_prices.product_id')
            ->leftJoin('api_brands', 'api_brands.id', '=', 'api_products.brand_id')
            ->leftJoin('api_categories', 'api_categories.id', '=', 'api_products.category_id')
            ->leftJoin('api_sellers', 'api_sellers.user_id', '=', 'api_prices.user_id')
            ->where('api_prices.guaranty_id', $guaranty_id)
            ->whereIn('api_categories.id', $category_ids)
            ->orderBy('api_prices.updated_at', 'desc')
            ->take(300)
            ->get();


        foreach ($prices as $price) {
            $found_c = Helper::find($categories, 'id', $price->category_id);
            $found_b = Helper::find($found_c->brands, 'id', $price->brand_id);
            $found_b->prices[] = $price;
        }

        // Remove empty prices
        foreach ($categories as $i => $category) {
            foreach ($category->brands as $j => $brand) {
                if (count($brand->prices) == 0) {
                    unset($categories[$i]->brands[$j]);
                }
            }

            if (count($category->brands) == 0) {
                unset($categories[$i]);
            }
        }

        return $categories;
    }

}
