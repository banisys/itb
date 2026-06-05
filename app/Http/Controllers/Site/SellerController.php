<?php

namespace App\Http\Controllers\Site;

use App\Events\PageSpeedLogEvent;
use App\Helpers\Helper;
use App\Helpers\ModuleHelper;
use App\Http\Controllers\SiteController;
use App\Lib\Traits\GetActiveSellersCountTrait;
use App\Lib\Traits\GetCategoriesTrait;
use App\Lib\Traits\GetGuarantiesTrait;
use App\Lib\Traits\GetUserMenuTrait;
use App\Models\City;
use App\Models\Page;
use App\Models\Price;
use App\Models\Product;
use App\Models\Seller;
use App\Models\Setting;
use App\Models\State;
use Carbon\Carbon;
use Elibyy\TCPDF\Facades\TCPDF;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use Illuminate\View\View;
use Illuminate\Contracts\View\View as View1;
use Illuminate\Foundation\Application as Application1;


/**
 * Class SellerController
 * @package App\Http\Controllers\Site
 */
class SellerController extends SiteController
{

    use GetCategoriesTrait;
    use GetActiveSellersCountTrait;
    use GetUserMenuTrait;
    use GetGuarantiesTrait;

    /**
     * @param Request $request
     * @return RedirectResponse|Redirector
     */
    public function sellersOldUrl(Request $request): Redirector|RedirectResponse
    {
        return redirect(route('site.sellers'), 301);
    }

    public function sellers(Request $request)
    {
        $data = self::siteSellerControllerData($request);

        if ($request->wantsJson()) {
            $state = null;
            $city = null;
            if ($request->state_id) {
                $state = State::findOrFail($request->state_id);
            }

            if ($request->city_id) {
                $city = City::findOrFail($request->city_id);
            }

            $sellers = Seller::select(
                'alias',
                'manager_name',
                'manager_email',
                'website',
                'tel',
                'fax',
                'address',
                'telegram',
                'linkedin',
                'instagram',
                'pre_tel',
                'pre_fax',
                'id',
                'store_name',
                'user_id',
                'lat',
                'lon',
                'zoom',
                'activity_description',
                'users_score_average'
            )
                ->with('user')
                ->where('status', 'a')
                ->where(function ($q) use ($request, $state) {

                    if (filter_var($request->authenticated, FILTER_VALIDATE_BOOLEAN)) {
                        $q->whereHas('user.documents', function ($q) {
                            return $q->where('address_document', 'a');
                        });
                    }

                    if (filter_var($request->activated, FILTER_VALIDATE_BOOLEAN)) {
                        $q->where('status', 'a');
                    }

                    if ($request->selected_category_id) {

                        $category = Category::findOrFail($request->selected_category_id);

                        $category_ids = Category::flattenChildes($category)->pluck('id')->toArray();
                        $category_ids[] = $request->selected_category_id;
                        $q->whereHas('categories', function ($query) use ($category_ids) {
                            $query->whereIn('category_id', $category_ids);
                        });
                    }

                    if ($request->q) {
                        $q->where('store_name', 'like', '%' . $request->q . '%');
                    }
                    if ($request->type === 'map') {
                        $q->whereNotNull('lat')->whereNotNull('lon');
                    }

                    if ($request->city_id) {
                        $q->whereHas('user', function ($query) use ($request) {
                            $query->where('city_id', $request->city_id);
                        });
                    } else if ($state) {
                        $city_ids = $state->cities()->pluck('id')->toArray();
                        $q->whereHas('user', function ($query) use ($city_ids) {
                            $query->whereIn('city_id', $city_ids);
                        });
                    }
                })->orderBy('store_name');


            if ($request->type === 'map') {
                $sellers = $sellers->get()->map(function ($seller) use ($request) {
                    return [
                        'url' => 'sellers/seller-' . $seller->alias,
                        'store_name' => $seller->store_name,
                        'lat' => $seller->lat,
                        'lon' => $seller->lon,
                        'zoom' => $seller->zoom ?: 15,
                    ];
                });
            } else {
                $sellers = $sellers->paginate(24);
                $pagination = [
                    'total' => $sellers->total(),
                    'lastPage' => $sellers->lastPage(),
                    'currentPage' => $sellers->currentPage(),
                ];
                $sellers = $sellers->map(function ($seller) {
                    return [
                        'logo' => $seller->logo['url']['tiny'] ?? null,
                        'store_name' => $seller->store_name,
                        'description' => $seller->activity_description,
                        'lat' => $seller->lat,
                        'lon' => $seller->lon,
                        'score' => $seller->users_score_average,
                        'url' => 'sellers/seller-' . $seller->alias,
                        //<==
                        'connections' => [
                            'mobile' => $seller->user->mobile,
                            'website' => $seller->website,
                            'instagram' => $seller->instagram,
                            'linkedin' => $seller->linkedin,
                            'telegram' => $seller->telegram,
                            'tel' => $seller->pre_tel . $seller->tel,
                            'fax' => $seller->fax ? $seller->pre_fax . $seller->fax : null,
                            'manager_name' => $seller->manager_name,
                            'operator_name' => $seller->user->name,
                            'manager_email' => $seller->manager_email,
                            'operator_email' => $seller->user->email,
                            'city' => $seller->user->city->name,
                            'address' => $seller->address,
                        ],
                    ];
                });
            }

            return response(
                [
                    'pagination' => $pagination ?? null,
                    'sellers' => $sellers,
                    'state' => $state && $state->lat && $state->lon && $state->zoom ? [
                        'bounds' => $state->bounds,
                        'lat' => $state->lat,
                        'lon' => $state->lon,
                        'zoom' => $state->zoom,
                        'state_id' => $state->id,
                    ] : null,
                    'city' => $city
                ]
            );
        } else {

            foreach ($data['states'] as $key => $state) {
                $data['states'][$key]['sellers_count'] = $state->cities->sum('sellers_count');
            }
            $data['categories'] = $this->getCategories();
            $data['active_sellers_count'] = $this->getActiveSellersCount();
            $data['guaranties_count'] = $this->getGuarantiesCount();
            $route = Route::current();
            $data['route_name'] = $route->getName();
            $data['user'] = auth()->user() ? auth()->user()->load(['seller']) : '';

            if (last(request()->segments()) !== 'sellers') {
                $param = last(request()->segments());
                $location = City::where('alias', $param)->first() ?? State::where('alias', $param)->first();
                $name = $location ? ((get_class($location) == 'App\Models\State' ? 'استان ' : 'شهر ') . $location->name) : '';
                $name = 'فروشگاه های بازار کامپیوتر و موبایل ' . $name;
                $data['page']['page_title'] = $name;
                $data['page']['meta_description'] = $data['page']['meta_description'] . ($name ? ("-" . $name) : '');
            }

            return view('site.sellers', $data);
        }
    }

    /**
     * @param Request $request
     * @return RedirectResponse
     */
    public function sellersAmp(Request $request): RedirectResponse
    {
        return redirect()->route('site.sellers', [], 301);


        /*$data = self::siteSellerControllerData($request);

        $data['user_menu'] = $this->getUserMenu();

        return view('site.sellers.amp', $data);*/
    }

    /**
     * @param Request $request
     * @param $seller_alias
     * @return RedirectResponse
     */
    public function amp(Request $request, $seller_alias): RedirectResponse
    {
        return redirect()->route('site.seller', ['seller_alias' => $seller_alias], 301);

        /*$data = Helper::siteSellerControllerItem($request, $seller_alias);
        return view('site.seller.amp', $data);*/
    }

    /**
     * @param Request $request
     * @param $seller_alias
     * @return false|Application|Factory|View1|Application1|\stdClass|string
     */
    public function index(Request $request, $seller_alias): Factory|View1|Application1|bool|string|\stdClass|Application
    {
        $data = Helper::siteSellerControllerItem($request, $seller_alias);
        // Check ajax request
        if ($request->ctrl) {
            if ($request->ctrl === 'ajax.banners') {
                $pos = $request->input('position', null);
                $result = new \stdClass();
                if (!in_array($pos, ['position-12', 'position-14', 'position-15'])) {
                    return json_encode($result);
                }
                $result->modules = isset($data['modules'][$pos]) && isset($data['modules'][$pos][0]) ? [$data['modules'][$pos][0]->image] : [];
                return $result;
            }
        }
        $data['categories'] = $this->getCategories();
        $data['active_sellers_count'] = $this->getActiveSellersCount();
        $data['guaranties_count'] = $this->getGuarantiesCount();
        $route = Route::current();
        $data['route'] = $route;
        $data['route_name'] = $route->getName();

        // run page-speed-log event just before rendering view
        event(new PageSpeedLogEvent('seller'));

        return view('site.seller', $data);
    }

    /**
     * @param Request $request
     * @param $seller_alias
     * @return RedirectResponse|Redirector
     */
    public function indexOldUrl(Request $request, $seller_alias): Redirector|RedirectResponse
    {
        return redirect(route('site.seller', ['seller_alias' => $seller_alias]), 301);
    }

    /**
     * @param Request $request
     * @param $seller_alias
     * @return RedirectResponse|Redirector
     */
    public function pricesOldUrl(Request $request, $seller_alias): Redirector|RedirectResponse
    {
        return redirect(route('site.seller.prices', ['seller_alias' => $seller_alias]), 301);
    }

    /**
     * @param $seller_alias
     * @param Request $request
     * @return View
     */
    public function prices(Request $request, $seller_alias): View
    {
        $data = self::siteSellerControllerPrices($request, $seller_alias);

        $data['categories'] = $this->getCategories();
        $data['guaranties_count'] = $this->GetGuarantiesCount();
        $data['active_sellers_count'] = $this->GetActiveSellersCount();

        // run page-speed-log event just before rendering view
        event(new PageSpeedLogEvent('seller-prices'));

        return view('site.seller.prices', $data);
    }

    /**
     * @param Request $request
     * @param $seller_alias
     * @return RedirectResponse
     */
    public function pricesAmp(Request $request, $seller_alias): RedirectResponse
    {
        return redirect()->route('site.seller.prices', ['seller_alias' => $seller_alias], 301);

        /*$data = self::siteSellerControllerPrices($request, $seller_alias);
        return view('site.seller.prices.amp', $data);*/
    }

    /**
     * @param Request $request
     * @param $seller_alias
     * @return RedirectResponse|Redirector
     */
    public function pricesPdfOldUrl(Request $request, $seller_alias): Redirector|RedirectResponse
    {
        return redirect(route('site.seller.prices.pdf', ['seller_alias' => $seller_alias]), 301);
    }

    /**
     * @param Request $request
     * @param $seller_alias
     */
    public function pricesPdf(Request $request, $seller_alias)
    {
        self::siteSellerControllerPricesPdf($request, $seller_alias);
    }

    /**
     * @param $param
     * @param Request $request
     * @return RedirectResponse|Redirector
     * @deprecated
     */
    public function redirectAdresses($param, Request $request): Redirector|RedirectResponse
    {
        $seller = Seller::findOrFail($param);


        if (!$seller || !$seller->alias) {
            abort('404');
        }


        return redirect(route('site.seller', ['seller_alias' => $seller->alias]), 301);
    }

    /**
     * @param $user_id
     * @return array
     */
    protected function getCategoriesByUserId($user_id): array
    {
        $db_prefix = Config::get('database.connections.mysql.prefix');
        $temp = DB::table('api_categories')
            ->select('api_categories.id as category_id', 'api_brands.id as brand_id',
                'api_categories.name as category_name', 'api_brands.name as brand_name',
                DB::raw('(SELECT updated_at FROM ' . $db_prefix . 'api_prices WHERE product_id = ' . $db_prefix .
                    'api_products.id AND ' . $db_prefix . 'api_prices.status = \'p\' ORDER BY updated_at desc LIMIT 1) AS updating'))
            ->leftJoin('api_products', 'api_products.category_id', '=', 'api_categories.id')
            ->leftJoin('api_brands', 'api_brands.id', '=', 'api_products.brand_id')
            ->leftJoin('api_prices', 'api_prices.product_id', '=', 'api_products.id')
            ->where('api_prices.user_id', $user_id)
            ->orderBy('updating', 'desc')
            ->distinct()
            ->get();

        //dd($user_id);

        $categories = [];
        foreach ($temp as $i => $item) {
            $found_c = Helper::find($categories, 'id', $item->category_id);
            if (!$found_c) {
                $category = new \stdClass();
                $category->id = $item->category_id;
                $category->name = $item->category_name;
                $category->brands = [];
                $categories[] = $category;
                $found_c = $category;
            }

            $found_b = Helper::find($found_c->brands, 'id', $item->brand_id);
            if (!$found_b) {
                $brand = new \stdClass();
                $brand->id = $item->brand_id;
                $brand->name = $item->brand_name;
                $brand->prices = [];
                $found_c->brands[] = $brand;
            }
        }

        return $categories;
    }

    /**
     * @param $categories
     * @param $user_id
     * @return mixed
     */
    protected function loadPrices($categories, $user_id): mixed
    {
        $category_ids = array_map(function ($c) {
            return $c->id;
        }, $categories);


        $prices = Price::select('api_categories.id as category_id', 'api_brands.id as brand_id',
            'api_prices.guaranty_duration', 'api_prices.amount', 'api_prices.updated_at',
            'api_products.id as product_id', 'api_products.name AS product_name', 'api_prices.guaranty_id',
            'api_guaranties.name as guaranty_name')
            ->leftJoin('api_products', 'api_products.id', '=', 'api_prices.product_id')
            ->leftJoin('api_brands', 'api_brands.id', '=', 'api_products.brand_id')
            ->leftJoin('api_categories', 'api_categories.id', '=', 'api_products.category_id')
            ->leftJoin('api_guaranties', 'api_guaranties.id', '=', 'api_prices.guaranty_id')
            ->where('api_prices.user_id', $user_id)
            ->whereIn('api_categories.id', $category_ids)
            ->where('api_prices.status', 'p')
            ->orderBy('api_prices.updated_at', 'desc')
            ->take(300)
            ->get();


        foreach ($prices as $i => $price) {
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

    /**
     * @param $request
     * @return mixed
     */
    public static function siteSellerControllerData($request): mixed
    {
        // Get route
        $route = Route::current();
        // get cache_key
        $params = [];
        $cache_key = URL::signedRoute('site.sellers', $params);
        $cachetime_page = (int)Setting::get('cachetime.page');

        // Load page component
        $data = Cache::remember($cache_key, 900, function () use ($cache_key, $route) {
            // Load page
            $page = Page::select('id', 'name', 'label', 'title', 'route_uri', 'route_name', 'type', 'page_title', 'meta_keywords',
                'meta_description', 'description', 'css_class', 'status', 'created_at', 'updated_at', '_lft', '_rgt', 'parent_id'
            )->where('route_uri', 'sellers')->first();
            if (!$page)
                return null;

            // Load states
            $states = State::select('id', 'name', 'alias')
                ->with([
                    'cities' => function ($query) {
                        $query
                            ->select('id', 'name', 'state_id', 'alias')
                            ->withCount([
                                'sellers' => function ($query) {
                                    $query->where('status', 'a');
                                }
                            ])
                            ->where('status', 'p')
                            ->orderBy('name', 'asc');
                    }
                ])
                ->where('status', 'p')
                ->orderBy('name', 'asc')
                ->get();

            $allstates = State::select('id AS value', 'name AS text', 'alias')->orderBy('name', 'asc')->get();
            $allcities = City::select('id AS value', 'name AS text', 'state_id', 'alias')->orderBy('name', 'asc')->get();

            // SEO
            $page->page_title .= ' - ' . __('ITBazar');

            // Load modules
            $modules = ModuleHelper::categoizeModulesByPosition($page, $route);

            // Return
            return [
                'page' => $page,
                'states' => $states,
                'modules' => $modules,
                'allstates' => $allstates,
                'allcities' => $allcities,
            ];
        });


        if (!$data)
            abort(404);

        $data['user'] = Auth::user();

        $data['q'] = $request->input('q', '');

        if ($data['q']) {
            $data['sellers'] = Helper::siteSellerControllerItems($request);
            $data['sellers']->withPath(route($route->getName(), ['q' => $data['q']]));
        }


        // This needed for filtering only modules for current user and by random
        $data['modules'] = ModuleHelper::filterModules($data['modules']);

        // Canonical
        $data['canonical'] = route('site.sellers');

        // Amp
        $data['amp'] = route('site.sellers.amp');

        return $data;
    }

    /**
     * @param Request $request
     * @param $seller_alias
     * @return void
     */
    public static function siteSellerControllerPricesPdf(Request $request, $seller_alias): void
    {
        $data = self::siteSellerControllerPrices($request, $seller_alias);
        $filename = storage_path('app/pdf/sellers/seller-' . $data['seller']->id . '.pdf');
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
            TCPDF::SetMargins(5, 67, 5);
            TCPDF::SetHeaderMargin(5);
            TCPDF::SetFooterMargin(10);

            $title = 'قیمت کالاهای ' . $data['seller']->store_name;
            TCPDF::SetTitle($title . ' (چاپ)');
            TCPDF::SetFont('dejavusans', '', 10);

            // set auto page breaks
            TCPDF::SetAutoPageBreak(true, 15);

            // set image scale factor
            TCPDF::setImageScale(1);

            // Logos
            $itb_logo = file_get_contents(storage_path('app/itbazar.com-logo-black-250x118.png'));

            if ($sellerLogo = $data['seller']->logo) {
                $seller_logo = file_get_contents($sellerLogo['complete_path']['medium']);
            } else {
                $seller_logo = file_get_contents(storage_path('app/seller-logo-placeholder.png'));
            }

            // Header
            TCPDF::setHeaderCallback(function ($pdf) use ($data, $now, $title, $itb_logo, $seller_logo) {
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
                            <td>نام مدیر: ' . $data['seller']->manager_name . '</td>
                            <td></td>
                            <td style="text-align: left;">نام مسئول: ' . $data['seller']->user->name . '</td>
                        </tr>
                        <tr>
                            <td colspan="3" style="border-top:1px solid #000000;">' . $data['seller']->address . ' - تلفن: ' .
                    $data['seller']->pre_tel . $data['seller']->tel .
                    (($data['seller']->user->mobile_public) ? ' - موبایل: ' . $data['seller']->user->mobile : '')
                    . '</td>
                        </tr>
                        <tr>
                            <td colspan="3" style="text-align:left;" dir="ltr">' . $data['seller']->website . '</td>
                        </tr>
                    </thead>
                </table>';

                // The '@' character is used to indicate that follows an image data stream and not an image file name
                //public function Image($file, $x='', $y='', $w=0, $h=0, $type='', $link='', $align='', $resize=false, $dpi=300, $palign='', $ismask=false, $imgmask=false, $border=0, $fitbox=false, $hidden=false, $fitonpage=false, $alt=false, $altimgs=array()) {

                $pdf->Image('@' . $itb_logo, 5, 5, 40);
                $pdf->Image('@' . $seller_logo, 165, 5, 30, 23);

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
            foreach ($data['seller_prices_categories'] as $cat) {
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
                                <th style="border:1px solid #000000;text-align:center;font-weight:bold;" width="90">' . __('Guaranty') . '</th>
                                <th style="border:1px solid #000000;text-align:center;font-weight:bold;" width="50">' . __('Duration (Month)') . '</th>
                            </tr>
                        </thead><tbody>';

                    foreach ($brand->products as $product) {
                        $html .= '<tr><td style="border:1px solid #000000;" width="247">' . $product->name . '</td>';

                        $d = explode(' ', $product->minPriceNewOld->last_update);
                        $html .= '<td' . $td_style . ' width="80">' . $d[0] . __('DATE-' . $d[1]) . '</td>';

                        $html .=
                            '<td' . $td_style . ' width="100">' . number_format($product->minPriceNewOld->amount) . '</td>
                            <td' . $td_style . ' width="90">';

                        if ($product->minPriceNewOld->guaranty_id) {
                            $html .= $product->minPriceNewOld->guaranty->name;
                        }

                        $html .= '</td>
                            <td' . $td_style . ' width="50">' . ($product->minPriceNewOld->guaranty_duration > 0 ? $product->minPriceNewOld->guaranty_duration : '') . '</td>
                        </tr>';
                    }

                    $html .= '</tbody></table>';
                }
            }

            TCPDF::WriteHTML($html, true, 0, true, 0);

            // Canonical
            header('Link: <' . $data['canonical'] . '>; rel="canonical"');

            TCPDF::output(storage_path('app/pdf/sellers/' . 'seller-' . $data['seller']->id . '.pdf'), 'F');
        }

        $filenameOut = 'Seller-' . $data['seller']->alias . '_' . str_replace('/', '-', $now) . '.pdf';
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


    public static function siteSellerControllerPrices(Request $request, $seller_alias)
    {
        // Get route
        $route = Route::current();

        // get cache_key
        $params = [
            'seller_alias' => (int)$seller_alias,
        ];
        $cache_key = URL::signedRoute('site.seller.prices', $params);


        $cachetime_price = (int)Setting::get('cachetime.price');
        $cachetime_page = (int)Setting::get('cachetime.page');


        // Load page component
        $data = Cache::remember($cache_key, 900, function () use ($cache_key, $route, $seller_alias) {
            // Load page
            $page = Page::select('id', 'name', 'label', 'title', 'route_uri', 'route_name', 'type', 'page_title', 'meta_keywords',
                'meta_description', 'description', 'css_class', 'status', 'created_at', 'updated_at', '_lft', '_rgt', 'parent_id'
            )
                ->where('route_uri', 'sellers/seller-{seller_alias}/pricelist')->first();
            if (!$page)
                return null;

            // Load seller
            $seller = Seller::select('id', 'user_id', 'store_name', 'alias', 'manager_name', 'manager_email', 'website', 'tel',
                'pre_tel', 'fax', 'pre_fax', 'address', 'activity_description', 'telegram', 'linkedin', 'instagram', 'status',
                'page_title', 'meta_keywords', 'meta_description')
                ->with([
                    'user' => function ($query) {
                        $query->select('id', 'name', 'email', 'mobile', 'city_id', 'mobile_public');
                    },
                    'user.city' => function ($query) {
                        $query->select('id', 'name', 'alias', 'state_id');
                    },
                    'user.city.state' => function ($query) {
                        $query->select('id', 'name', 'alias');
                    },
                    'user.activeMembershipService' => function ($query) {
                        $query->select('id', 'user_id', 'active');
                    },
                    'user.activeBannerService' => function ($query) {
                        $query->select('id', 'user_id', 'active');
                    },
                ])
                ->where('alias', $seller_alias)
                ->first();

            if (!$seller)
                return null;

            $city = $seller->user->city;
            $state = $seller->user->city->state;

            // Load news
            $news = Helper::getNewestProducts();

            // load active services
            $activeMembershipService = $seller->user->activeMembershipService;
            $activeBannerService = $seller->user->activeBannerService;

            // Load last-products
            $last_products_ids = array_map(function ($p) {
                return $p['product_id'];
            }, $seller->user->prices()
                ->select('product_id')
                ->where('status', 'p')
                ->orderBy('updated_at', 'desc')
                ->take(10)
                ->get()->toArray());

            if (!count($last_products_ids)) {
                $last_products_ids = array_map(function ($p) {
                    return $p['product_id'];
                }, $seller->user->prices()
                    ->select('product_id')
                    ->orderBy('updated_at', 'desc')
                    ->take(10)
                    ->get()->toArray());
            }

            // Load new products of this seller
            $last_products = Product::select('id', 'name')
                ->whereIN('id', $last_products_ids)
                ->with('images')
                ->get();

            $temp = [];
            foreach ($last_products as $i => $item) {
                $img = $item->images[0] ?? null;
                $temp[$i] = new \stdClass();
                $temp[$i]->caption = $item->name;
                $temp[$i]->link = $item->link;
                $temp[$i]->amp_link = $item->amp_link;
                $temp[$i]->url = $img ? $img->url['small'] : '';
                $temp[$i]->title = $img ? ($img->title ? $img->title : $item->title) : '';
                $temp[$i]->alt = $img ? ($img->alt ? $img->alt : $item->name) : '';
                $temp[$i]->robots = $item->robots;
            }
            $last_products = $temp;


            // SEO
            $page->page_title = $page->page_title ? ($page->page_title . ' ' . $seller->store_name) : $seller->store_name;
            $page->page_title .= ' - ' . __('ITBazar');
            $page->meta_keywords = __('Price list') . ' ' . $seller->store_name;
            $page->meta_description = '';


            // Uses as h1 in page and breadcrumb
            $page->name = $page->label ? $page->label . ' ' . $seller->store_name : $seller->store_name;
            $page->parent->name = $page->parent->label ? $page->parent->label . ' ' . $seller->store_name : $seller->store_name;
            $page->parent->parent->name = $page->parent->parent->label ? $page->parent->parent->label . ' ' . $city->name : $city->name;
            $page->parent->parent->parent->name = $page->parent->parent->parent->label ? $page->parent->parent->parent->label . ' ' . $state->name : $state->name;
            $page->title = $page->title ? $page->title . ' ' . $seller->store_name : $seller->store_name;


            // Load modules
            $route->parameters['state_alias'] = $state->alias;
            $route->parameters['city_alias'] = $city->alias;
            $modules = ModuleHelper::categoizeModulesByPosition($page, $route);


            // Return
            return [
                'page' => $page,
                'seller' => $seller,
                'city' => $city,
                'state' => $state,
                //'seller_prices_categories' => $categories,
                'modules' => $modules,
                'news' => $news,
                'last_products' => $last_products,
                'activeMembershipService' => $activeMembershipService,
                'activeBannerService' => $activeBannerService,
            ];
        });

        if (!$data)
            abort(404);

        $auth_user = Auth::user();
        if (!$auth_user || $auth_user->group !== 'admin') {
            if ($data['seller']->status != 'a') {
                abort(404);
            }
        }

        // Load prices
        $categories = Cache::remember($cache_key . '-price', 900, function () use ($data) {
            $user_id = $data['seller']->user_id;
            $categories = self::getPricesGroupByCategoryAndBrandByUserId($user_id);

            if (!count($categories)) {
                $categories = self::getPricesGroupByCategoryAndBrandByUserId($user_id, 100, false);
            }
            return $categories;
        });


        $data['seller_prices_categories'] = $categories;


        // This needed for filtering only modules for current user and by random
        $data['modules'] = ModuleHelper::filterModules($data['modules']);

        //dd($data['modules']);

        // Canonical
        $data['canonical'] = route('site.seller.prices', ['seller_alias' => (int)$seller_alias]);

        // Amp
        $data['amp'] = route('site.seller.prices.amp', ['seller_alias' => (int)$seller_alias]);

        return $data;
    }

    /**
     * @param $user_id
     * @param int $count
     * @param bool $fifteenDays
     * @return array
     */
    public static function getPricesGroupByCategoryAndBrandByUserId($user_id, int $count = 300, bool $fifteenDays = true): array
    {
        $now = Carbon::now();
        $now->subDays(15);
        $now = $now->format('Y-m-d H:i:s');

        $products = Product::select('id', 'name', 'robots', 'category_id', 'brand_id', 'last_price_updated_at')
            ->with(
                [
                    'minPriceNewOld' => function ($query) use ($fifteenDays, $user_id, $now) {
                        $query
                            ->select('id', 'product_id', 'user_id', 'amount', 'url', 'bot_url', 'updated_at', 'guaranty_duration', 'guaranty_id')
                            ->where('user_id', $user_id);

                        if ($fifteenDays) {
                            $query->where('updated_at', '>', $now);
                        }
                    },
                    'minPriceNewOld.guaranty' => function ($query) {
                        $query->select('id', 'name', 'alias');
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
            ->whereHas('minPriceNewOld', function ($query) use ($user_id, $fifteenDays, $now) {
                $query->where('user_id', $user_id);

                if ($fifteenDays) {
                    $query->where('updated_at', '>', $now);
                }
            })
            ->where('status', 'p')
            ->take($count)
            ->get()
            ->sortByDesc(function ($product) {
                return $product->minPriceNewOld->updated_at->format('Y-m-d H:i:s');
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

        return $result;
    }
}

