<?php

namespace App\Http\Controllers\Site;

use App\Events\PageSpeedLogEvent;
use App\Lib\Traits\GetNewProductsTrait;
use App\Models\Announce;
use App\Models\Comment;
use App\Models\Faq;
use App\Models\Favorite;
use App\Helpers\Helper;
use App\Http\Controllers\SiteController;
use App\Models\ItTakhfifBanner;
use App\Jobs\ProcessProductClicksUpdates;
use App\Models\LastModified;
use App\Lib\Traits\GetActiveSellersCountTrait;
use App\Lib\Traits\GetBannersTrait;
use App\Lib\Traits\GetBrandTrait;
use App\Lib\Traits\GetCategoriesTrait;
use App\Lib\Traits\GetCategoryTrait;
use App\Lib\Traits\GetGuarantiesTrait;
use App\Lib\Traits\GetHeadLinksTrait;
use App\Lib\Traits\GetModulesTrait;
use App\Lib\Traits\GetPageTrait;
use App\Lib\Traits\GetPricesTrait;
use App\Lib\Traits\GetProductGuarantiesTrait;
use App\Lib\Traits\GetProductTrait;
use App\Lib\Traits\GetRelatedArticlesTrait;
use App\Lib\Traits\GetSameProductsTrait;
use App\Lib\Traits\GetTopProductsTrait;
use App\Lib\Traits\MakeBreadcrumbTrait;
use App\Models\Price;
use App\Models\PricesSnapshot;
use App\Models\Product;
use App\Models\Page;
use App\Helpers\ModuleHelper;
use App\Models\Redirect;
use Carbon\Carbon;
use Exception;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Illuminate\Contracts\View\Factory;
use Illuminate\View\View;
use App\Lib\Traits\GetItTakhfifBannersTrait;
use JetBrains\PhpStorm\ArrayShape;
use Morilog\Jalali\CalendarUtils;
use Morilog\Jalali\Jalalian;
use App\Lib\TimeDifferenceCalculator;

/**
 * Class ProductController
 * @package App\Http\Controllers\Site
 */
class ProductController extends SiteController
{

    use GetCategoriesTrait;
    use GetActiveSellersCountTrait;
    use GetModulesTrait;
    use GetCategoryTrait;
    use GetTopProductsTrait;
    use GetPricesTrait;
    use GetRelatedArticlesTrait;
    use GetPageTrait;
    use GetHeadLinksTrait;
    use GetBannersTrait;
    use GetBrandTrait;
    use GetProductTrait;
    use GetGuarantiesTrait;
    use GetItTakhfifBannersTrait;
    use GetProductGuarantiesTrait;
    use MakeBreadcrumbTrait;
    use GetSameProductsTrait;
    use GetNewProductsTrait;

    /**
     * @param Request $request
     * @param $product_id
     * @return Application|Factory|\Illuminate\Contracts\View\View|\Illuminate\Foundation\Application|JsonResponse|RedirectResponse|Redirector
     */
    public function index_202110(Request $request, $product_id): Factory|\Illuminate\Contracts\View\View|\Illuminate\Foundation\Application|JsonResponse|Redirector|Application|RedirectResponse
    {
        if ($product_id == '38350' && auth('sanctum')->check() && 'ajax' !== $request->input('ctrl')) {
            Log::info('page-speed-test: ' . (microtime(true) - LARAVEL_START));
        }
        $route = Route::current();
        if (preg_match('/[A-Z]/', $route->uri)) {
            Route::dispatch(Request::create('/p_' . $product_id . '.aspx'));
        }
        if (!is_numeric($product_id)) {
            abort(404);
        }
        $product_id = (int)$product_id;
        $extra = $this->getExtra($route, $product_id);
        if ($request->wantsJson()) {
            $data = [];
            switch ($request->input('lazy')) {
                case '1':
                    $data = $this->lazy1Data($extra, $product_id);
                    $data['real_time'] = Carbon::now()->toDateTimeString();
                    $data['is_favorite'] = false;
                    $data['must_announce'] = false;
                    if ($extra['user']) {
                        $data['is_favorite'] = Favorite::where('user_id', $extra['user']->id)->where('product_id', $product_id)->count() > 0;
                        $data['must_announce'] = Announce::where('user_id', $extra['user']->id)->where('product_id', $product_id)->count() > 0;
                    }
                    ProcessProductClicksUpdates::dispatchAfterResponse(['product_id' => $product_id, 'price_ids' => $data['prices_ids'], 'user_ip' => $request->ip()]);
                    break;
                case '2':
                    $data = $this->lazy2Data_202110($extra, $product_id);
                    break;
                case '3':
                    $data = $this->lazy3Data_202110($extra, $product_id);
                    break;
                case '4':
                    $data = $this->lazy4Data_202110($extra, $product_id);
                    break;
            }
            return response()->json($data);
        } else {
            $main_url = URL::to('/') . '/';
            $destination = Redirect::get(str_replace($main_url, '', URL::current()));
            if ($destination) {
                return redirect($main_url . $destination, 301);
            }
            $data = $this->eagerData($extra, $product_id);
            $data['real_time'] = Carbon::now()->toDateTimeString();;
            if (is_array($data)) {
                $data = array_merge($extra, $data);
            }
            $data['priceHeight'] = $this->calculatePriceHeight($product_id, $extra);

            LastModified::set($this->getProductLastModified($data));
            event(new PageSpeedLogEvent('product'));

            return view('site.product.index202110', $data);
        }
    }

    private function calculatePriceHeight($product_id, $extra)
    {
        $price_details = $this->getPriceDetails($product_id, $extra);
        $countPrice = count($price_details['offline_prices']) + count($price_details['online_prices']);
        $pirceHeader = 0;
        $pirceHeader += count($price_details['offline_prices']) ? 104 : 0;
        $pirceHeader += count($price_details['online_prices']) ? 104 : 0;

        return $pirceHeader + (($countPrice - 2) * 5) + ($countPrice * 162) + 16;
    }

    /**
     * @param $extra
     * @param $product_id
     * @return mixed
     */
    private function eagerData($extra, $product_id): mixed
    {
        $this->checkCacheState($extra['cache_key']);
        $this->checkCacheState('lazy1-' . $extra['cache_key']);
        $this->checkCacheState('lazy2-' . $extra['cache_key']);
        $this->checkCacheState('lazy3-' . $extra['cache_key']);
        $this->checkCacheState('lazy4-' . $extra['cache_key']);
        $this->checkCacheState('categories');
        $result = Cache::remember($extra['cache_key'], 900, function () use ($extra, $product_id) {
            $data = [];
            $data['product'] = $this->getProduct($product_id, $extra);
            $data['page'] = $this->getPage($extra['cache_key'], [
                'name' => $data['product']->name,
                'title' => $data['product']->name,
                'page_title' => $data['product']->page_title,
                'meta_keywords' => $data['product']->meta_keywords,
                'meta_description' => $data['product']->meta_description,
            ]);
            $data['page']->name = $data['page']->label ? $data['page']->label . ' ' . $data['product']->name : $data['product']->name;
            $data['page']->parent->name = $data['page']->parent->label ? $data['page']->parent->label . ' ' . $data['product']->name : $data['product']->name;
            $data['head_links'] = $this->getHeadLinks();
            $data['active_sellers_count'] = $this->getActiveSellersCount();
            $data['guaranties_count'] = $this->getGuarantiesCount();
            $data['category'] = $data['product']->category;
            $data['brand'] = $data['product']->brand;
            $data['image'] = $data['product']->images[0] ?? null;
            $data['images'] = $this->getImages($data['product']);
            $data['primary_attributes'] = $data['product']->primaryAttributes();
            $data['breadcrumb'] = $this->makeBreadcrumb($data['product']);
            $data['description'] = $data['product']->productDescription;
            $data['attributes'] = $data['product']->newCfields();
            $data['pros_and_cons'] = [
                'pros' => $data['product']->pros,
                'cons' => $data['product']->cons
            ];
            $data['guaranties'] = $this->getGuaranties($product_id);
            $data['faqs'] = $this->getFaqs($product_id, $extra);
            $price_details = $this->getPriceDetails($product_id, $extra);
            $data['old'] = $price_details['old'];
            $data['all_prices'] = $price_details['all_prices'];
            $data['last_price'] = $price_details['last_price'];
            $data['min_price'] = $price_details['min_price'];
            $data['max_price'] = $price_details['max_price'];


            $data['prices_ids'] = $price_details['prices_ids'];
            $data['online_prices'] = $price_details['online_prices'];
            $data['offline_prices'] = $price_details['offline_prices'];


            $data['prices_valid_until'] = $price_details['prices_valid_until'];
            $data['comments'] = $this->getComments($product_id, $extra);
            $data['categories'] = $this->getCategories();
            return $data;
        });
        if (!$result || (in_array($extra['role'], ['G', 'U', 'S']) && $result['product']->status !== 'p')) {
            abort(404);
        }
        $result['has_it_takhfif'] = $this->getHasItTakhfif($result['category']);
        $result['has_banner'] = $this->getHasBanner($result['category']);
        return $result;
    }

    /**
     * @param $extra
     * @param $product_id
     * @return mixed
     */
    private function lazy1Data($extra, $product_id): mixed
    {
        $result = Cache::remember('lazy1-' . $extra['cache_key'], 900, function () use ($product_id, $extra) {
            $temps = PricesSnapshot::select(['min', 'date', 'avg'])
                ->where('product_id', $product_id)
                ->orderBy('date', 'desc')
                ->take(30)
                ->get()
                ->reverse();
            $prices_snapshot_labels = [];
            $prices_snapshot_mins = [];
            $prices_snapshot_avgs = [];
            foreach ($temps as $temp) {
                $prices_snapshot_labels[] = Jalalian::forge($temp->date)->format('m/d');
                $prices_snapshot_mins[] = $temp->min;
                if ($temp->avg) {
                    $prices_snapshot_avgs[] = $temp->avg;
                } else {
                    $prices_snapshot_avgs[] = null;
                }
            }
            if (count(array_unique($prices_snapshot_avgs)) > 1) {
                $prices_snapshot = [
                    'labels' => $prices_snapshot_labels,
                    'min' => $prices_snapshot_mins,
                    'avg' => $prices_snapshot_avgs
                ];
            } else {
                $prices_snapshot = null;
            }
            $price_details = $this->getPriceDetails($product_id, $extra);
            return [
                'prices_snapshot' => $prices_snapshot,
                'faqs' => $this->getFaqs($product_id, $extra),
                'min_price' => $price_details['min_price'],
                'max_price' => $price_details['max_price'],
                'old' => $price_details['old'],
                'offline_prices' => $price_details['offline_prices'],
                'online_prices' => $price_details['online_prices'],
                'comments' => $this->getComments($product_id, $extra),
                'prices_ids' => $price_details['prices_ids'],
                'prices_valid_until' => $price_details['prices_valid_until'],
                'last_price' => $price_details['last_price'],
            ];
        });
        $result['role'] = $extra['role'];
        $result['price'] = null;
        if ($result['role'] === 'S') {
            $price = Price::select(['id', 'amount'])
                ->where('product_id', $product_id)
                ->where('user_id', $extra['user']->id)
                ->first();

            if ($price) {
                $result['price'] = [
                    'id' => $price->id,
                    'value' => $price->amount,
                ];
            }
        }
        return $result;
    }


    private function getProductLastModified(array $data)
    {
        $product = $data['product'] ?? null;
        $description = $data['description'] ?? null;
        $attributes = $data['attributes'] ?? null;
        $images = $data['images'] ?? null;
        $faqs = $data['faqs'] ?? null;
        $prices = $data['all_prices'] ?? null;
        $pros_and_cons = $data['pros_and_cons'] ?? null;
        $updated_at = now();

        if ($product) {
            $updated_at = $this->carbonDate($product->updated_at);
        }

        if ($description) {
            $newUpdatedAt = $description->updated_at;
            if ($newUpdatedAt->gt($updated_at)) $updated_at = $newUpdatedAt;
        }

        if ($attributes && count($attributes)) {
            $newUpdatedAt = null;
            foreach ($attributes as $attribute) {
                foreach ($attribute['cfields'] as $cfields) {
                    if ($cfields['updated_at'] > $newUpdatedAt) $newUpdatedAt = $cfields['updated_at'];
                }
            }
            $newUpdatedAt = Carbon::create($newUpdatedAt);
            if ($newUpdatedAt->gt($updated_at)) $updated_at = $newUpdatedAt;
        }


        if ($images && count($images)) {
            $newUpdatedAt = null;
            foreach ($images as $image) {
                if ($image->updated_at > $newUpdatedAt) $newUpdatedAt = $image->updated_at;
            }
            $newUpdatedAt = Carbon::create($newUpdatedAt);
            if ($newUpdatedAt->gt($updated_at)) $updated_at = $newUpdatedAt;
        }


        if ($faqs && $faqs->count()) {
            $newUpdatedAt = $updated_at;
            foreach ($faqs as $faq) {
                if ($faq->updated_at->gt($newUpdatedAt)) $newUpdatedAt = $faq->updated_at;
            }
            if ($newUpdatedAt->gt($updated_at)) $updated_at = $newUpdatedAt;
        }


        if ($prices && count($prices)) {
            $newUpdatedAt = $updated_at->timestamp;
            foreach ($prices as $price) {
                if ($price['updated_timestamp'] > $newUpdatedAt) $newUpdatedAt = $price['updated_timestamp'];
            }
            $newUpdatedAt = Carbon::createFromTimestamp($newUpdatedAt);
            if ($newUpdatedAt->gt($updated_at)) $updated_at = $newUpdatedAt;
        }

        if ($pros_and_cons && count($pros_and_cons)) {
            $newUpdatedAt = $updated_at;
            foreach ($pros_and_cons as $pro_and_con) {
                foreach ($pro_and_con as $pro_n_con) {
                    if ($pro_n_con->updated_at->gt($newUpdatedAt)) $newUpdatedAt = $pro_n_con->updated_at;
                }
            }
            if ($newUpdatedAt->gt($updated_at)) $updated_at = $newUpdatedAt;
        }


        return $updated_at;
    }

    /**
     * @param $extra
     * @param $product_id
     * @return mixed
     */
    private function lazy3Data_202110($extra, $product_id)
    {
        /**
         * articles                 L
         */

        return Cache::remember('lazy3-' . $extra['cache_key'], 900, function () use ($product_id, $extra) {
            // articles
            $articles = $this->getRelatedArticles(null, $product_id);

            return [
                'articles' => $articles,
            ];
        });
    }

    /**
     * @param $extra
     * @param $product_id
     * @return mixed
     */
    private function lazy2Data_202110($extra, $product_id)
    {
        /**
         * related_top_products     L
         * banners                  L
         * it_takhfif               L
         */

        return Cache::remember('lazy2-' . $extra['cache_key'], 900, function () use ($product_id, $extra) {
            // product
            $product = Product::select(['id', 'category_id', 'brand_id'])
                ->with([
                    'category' => function ($query) {
                        $query->select(['id', 'name']);
                    },
                    'category.modules' => function ($query) {
                        $query
                            ->select(['id', 'moduleposition_id', 'banner_service_id'])
                            ->where('status', 'p')
                            ->whereHas('moduleposition', function ($query) {
                                $query->where('name', 'position-14');
                            })
                            ->whereHas('bannerService', function ($query) {
                                $query->where('active', 1);
                            });
                    },
                    'category.modules.moduleposition' => function ($query) {
                        $query->select(['id', 'label']);
                    },
                    'category.modules.bannerService' => function ($query) {
                        $query->select(['id', 'user_id', 'title']);
                    },
                    'category.modules.bannerService.user' => function ($query) {
                        $query->select(['id']);
                    },
                    'category.modules.bannerService.user.seller' => function ($query) {
                        $query->select(['id', 'user_id', 'store_name']);
                    },
                    'category.modules.image' => function ($query) {
                        $query->select(['id', 'fileable_id', 'fileable_type', 'path', 'link', 'type', 'title', 'alt']);
                    },
                    'brand' => function ($query) {
                        $query->select(['id', 'name', 'page_title']);
                    },
                ])
                ->where('id', $product_id)
                ->first();


            // banners
            $banners = [];
            if ($product->category) {
                foreach ($product->category->modules as $module) {
                    $banners[] = [
                        'link' => $module->image->link,
                        'type' => $module->image->type,
                        'url' => $module->image->url,
                        'poster' => $module->image->type === 'video' ? str_replace('-xx.mp4', '-poster-xx.jpg', $module->image->url['xx']) : '',
                        'title' => $module->image->title ? $module->image->title : $module->bannerService->user->seller->store_name,
                        'alt' => $module->image->alt ? $module->image->alt : $module->bannerService->user->seller->store_name,
                        'analytics' => join('-', [
                            'id' => $module->bannerService->user->seller->id,
                            'store_name' => $module->bannerService->user->seller->store_name,
                            'position' => $module->moduleposition->label,
                            'url' => '/p_' . $product->id,
                        ]),
                    ];
                }
            }


            // related_top_products
            $related_top_products = [];
            if ($product && $product->category && $product->brand) {
                //$top_products = $this->getTopProducts($product->category->id, $product->brand->id);
                $related_products = $this->getNewProducts($product->category->id, $product->brand->id);
                $related_top_products = [
                    [
                        'id' => 'related',
                        'label' => 'جدید ترین ' . $product->category->name . ' های ' . $product->brand->page_title . ' ' . \Carbon\Carbon::now()->format('Y'),
                        'products' => array_values($related_products->sortByDesc('id')->toArray()),
                        'heading' => 'h3'
                    ],
                ];
            }

            //dd($top_products[20]);

            return [
                'related_top_products' => $related_top_products,
                'banners' => $banners,
                'it_takhfif' => $this->getItTakhfifBanners(null, $product->category_id),
            ];
        });
    }

    /**
     * @param $extra
     * @param $product_id
     * @return mixed
     */
    private function lazy4Data_202110($extra, $product_id)
    {
        /**
         * same_products            L
         */
        $result = Cache::remember('lazy4-' . $extra['cache_key'], 900, function () use ($product_id, $extra) {
            // same_products
            $same_products = $this->getSameProducts($product_id);

            return [
                'same_products' => $same_products,
            ];
        });

        return $result;
    }

    /**
     * @param Request $request
     * @param $product_id
     * @return Application|array|Factory|JsonResponse|View
     *
     * @deprecated
     */
    public function index(Request $request, $product_id)
    {
        $route = Route::current();
        $route_name = $route->getName();
        $route_params = $route->parameters();

        $ctrl = $request->input('ctrl', null);

        $product_id = (int)$product_id;
        if (stripos($route_name, '.amp') !== false) {
            $data = $this->preparePageDataForAmp($request, $product_id);
        } else {
            $data = $this->preparePageData($request, $product_id);
        }

        if ($ctrl) {
            return $data;
        } else {
            if (Auth::check()) {
                if (stripos($route_name, '.amp') !== false) {
                    return view('site.new.product.amp', $data);
                } else {
                    return view('site.new.product', $data);
                }
            } else {

                if (stripos($route_name, '.amp') !== false) {
                    return view('site.new.product.amp', $data);
                } else {
                    return view('site.new.product', $data);
                }
            }
        }

    }


    /**
     * @param Request $request
     * @param $product_id
     * @return array|JsonResponse
     *
     * @deprecated
     */
    protected function preparePageData(Request $request, $product_id)
    {

        $route = Route::current();
        $route_name = $route->getName();
        $route_params = $route->parameters();

        $cacheKey = URL::signedRoute($route_name, $route_params);

        // product
        $product = $this->getProduct($product_id);

        if (!$product || (!$product->visible && !Auth::check())) {
            abort(404);
        }

        // category
        $category = $this->getCategory($product->category_id);
        if (!$category) {
            abort(404);
        }

        // page
        $page = $this->getPage($cacheKey, [
            'name' => $product->name,
            'title' => $product->name,
            'page_title' => $product->page_title,
            'meta_keywords' => $product->meta_keywords,
            'meta_description' => $product->meta_description,
        ]);

        //dd($cacheKey);

        // ajax for banners & related_articles
        $ctrl = $request->input('ctrl', null);
        if ($ctrl) {
            $ctrl = explode('.', $ctrl);

            if (isset($ctrl[0]) && isset($ctrl[1]) && $ctrl[0] === 'ajax') {
                switch ($ctrl[1]) {
                    case 'banners':
                        $position = $request->input('position', null);
                        if ($position) {
                            if (!$modules = $this->getBanners($cacheKey, $page, $category, $product)) {
                                $modules = [];
                            }

                            if (stripos($route_name, '.amp') !== false) {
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
                            'related_articles' => $this->getRelatedArticles(null, $product->id)
                        ], 200);

                        break;
                    default:
                        return response()->json([], 200);
                }
            }

            return response()->json([], 200);
        }

        // prices
        $prices = $this->getPrices($product_id);

        //dd($prices);

        // head_links
        $head_links = $this->getHeadLinks();

        // user
        $user = Auth::user();


        // canAdminEditPrice
        $canAdminEditPrice = false;
        if ($user) {
            if ($user->group === 'admin') {
                if ($user->can('status', 'App\Models\Price') && $user->can('update', 'App\Models\Price') && $user->can('delete', 'App\Models\Price') &&
                    $user->can('create', 'App\Models\Violation')) {
                    $canAdminEditPrice = true;
                }
            }
        }


        // canSellerEditPrice: seller price editing on frontend
        $sellerPrice = null;
        $tempProduct = null;
        $canSellerEditPrice = ($user && $user->group === 'seller');
        if ($canSellerEditPrice === true) {
            $sellerPrice = $user->prices()->where('product_id', $product->id)->first();
            $tempProduct = [
                'id' => $product->id,
                'name' => $product->name,
                'category' => [
                    'name' => $product->category->name
                ],
                'brand' => [
                    'name' => $product->brand->name
                ]
            ];
        }
        $brand = $product->brand;
        $data = [
            'user' => $user,
            'route' => $route,
            'page' => $page,
            'modules' => $this->getModules($cacheKey, $page, $category, $product),
            'active_sellers_count' => $this->getActiveSellersCount(),
            'guaranties_count' => $this->getGuarantiesCount(),
            'category' => $category,
            'product' => $product,
            'images' => $product->images,
            'brand' => $brand,
            //'cfields' => $product->cfields,
            'new_cfields' => $product->newCfields(),
            'categories' => $this->getCategories(),
            'captcha_form_id' => 'FormComment',
            'head_links' => $head_links,
            'prices' => $prices,
//            'all_prices' => $prices['prices_online']->merge($prices['prices_offline'])->merge($prices['prices_old']),
            'faqsCount' => Faq::where('product_id', $product->id)->count(),
            'top_products' => $this->getTopProducts($category->id, $brand->id),
            'related_products' => $this->getRelatedProducts($product->id),
            'canAdminEditPrice' => $canAdminEditPrice,
            'canSellerEditPrice' => $canSellerEditPrice,
            'sellerPrice' => $sellerPrice,
            'tempProduct' => $tempProduct,
            'it_takhfif_banners' => $this->getItTakhfifBanners($page->id, $category->id),
            'guaranties' => $this->getProductGuaranties($product->id),
            'breadcrumb' => $this->makeBreadcrumb($product, true, true),
            //'breadcrumb' => $this->getBreadCrumb($product),
        ];
        //dd($data['images']);


        if ($product_id == 491) {
            //$data['start_time'] = $start_time;
        }

        //dd($data);

        // Create job for update clicks
        $price_ids = array_map(function ($p) {
            return $p['id'];
        }, $prices['prices_online']->merge($prices['prices_offline'])->toArray());

        //ProcessProductClicksUpdates::dispatch(['product_id' => (int)$product_id, 'price_ids' => $price_ids])->onQueue('db');
        ProcessProductClicksUpdates::dispatchAfterResponse(['product_id' => (int)$product_id, 'price_ids' => $price_ids, 'user_ip' => $request->ip()]);

        //dd($data['prices']['prices_online'][1]->analytics);

        return $data;

    }

    protected function preparePageDataForAmp(Request $request, $product_id)
    {
        $days_limit_for_list_price = config('price.days_limit_for_list_price');
        $route = Route::current();
        $route_name = $route->getName();
        $route_params = $route->parameters();

        $cacheKey = URL::signedRoute($route_name, $route_params);

        // product
        $product = null;//$this->getProduct($product_id,);

        if (!$product || (!$product->visible && !Auth::check())) {
            abort(404);
        }

        // category
        $category = $this->getCategory($product->category_id);
        if (!$category) {
            abort(404);
        }

        // page
        $page = $this->getPage($cacheKey, [
            'name' => $product->name,
            'title' => $product->name,
            'page_title' => $product->page_title,
            'meta_keywords' => $product->meta_keywords,
            'meta_description' => $product->meta_description,
        ]);

        //dd($cacheKey);

        // ajax for banners & related_articles
        $ctrl = $request->input('ctrl', null);
        if ($ctrl) {
            $ctrl = explode('.', $ctrl);

            if (isset($ctrl[0]) && isset($ctrl[1]) && $ctrl[0] === 'ajax') {
                switch ($ctrl[1]) {
                    case 'banners':
                        $position = $request->input('position', null);
                        if ($position) {
                            if (!$modules = $this->getBanners($cacheKey, $page, $category, $product)) {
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
                            'related_articles' => $this->getRelatedArticles(null, $product->id)
                        ], 200);

                        break;
                    default:
                        return response()->json([], 200);
                }
            }

            return response()->json([], 200);
        }


        // prices
        $prices = $this->getPrices($product_id);

        if (count($prices['prices_online']) == 0 && count($prices['prices_offline']) == 0) {
            $old = true;
            $prices_online = new Collection();
            $prices_offline = new Collection();
            $high_price = null;
            $getLowPrice = function (Collection $prices) {
                $result = null;
                foreach ($prices as $price) {
                    if ($result) {
                        if ($price->amount < $result->amount) {
                            $result = $price;
                        }
                    } else {
                        $result = $price;
                    }
                }

                return $result;
            };
            $url = URL::current();
            $analytics = function ($price) use ($url) {
                $result = [
                    'id' => ($price->user && $price->user->seller) ? $price->user->seller->id : null,
                    'store_name' => ($price->user && $price->user->seller) ? $price->user->seller->store_name : null,
                    'url' => $url,
                ];

                return join('-', $result);
            };
            $low_price = $getLowPrice($prices['prices_old']);
            foreach ($prices['prices_old'] as $i => $price) {
                if ($price->last_updated_by === 'BOT') {
                    $prices_online->push($price);
                } else {
                    $prices_offline->push($price);
                }
                // high_price
                if ($high_price) {
                    if ($price->amount > $high_price->amount) {
                        $high_price = $price;
                    }
                } else {
                    $high_price = $price;
                }
                $price->analytics = $analytics($price);
            }

            // structured_price_valid_until
            $structured_price_valid_until = isset($prices_online[0]) ? $prices_online[0]->updated_at : '';
            if (!$structured_price_valid_until) {
                $structured_price_valid_until = isset($prices_offline[0]) ? $prices_offline[0]->updated_at : '';
                if (!$structured_price_valid_until) {
                    $structured_price_valid_until = isset($prices_old[0]) ? $prices_old[0]->updated_at : '';
                }
            }
            $structured_price_valid_until = new Carbon($structured_price_valid_until);
            $structured_price_valid_until->addDays($days_limit_for_list_price);
            $structured_price_valid_until = $structured_price_valid_until->format('Y-m-d');

            $prices = [
                'prices_online' => $prices_online,
                'prices_offline' => $prices_offline,
                'low_price' => $low_price,
                'high_price' => $high_price,
                'structured_price_valid_until' => $structured_price_valid_until,
            ];

        } else {
            $old = false;
        }

        // head_links
        $head_links = $this->getHeadLinks();

        // user
        $user = Auth::user();


        // canAdminEditPrice
        $canAdminEditPrice = false;
        if ($user) {
            if ($user->group === 'admin') {
                if ($user->can('status', 'App\Models\Price') && $user->can('update', 'App\Models\Price') && $user->can('delete', 'App\Models\Price') &&
                    $user->can('create', 'App\Models\Violation')) {
                    $canAdminEditPrice = true;
                }
            }
            $data['user'] = Auth::user();
            $data['role'] = $data['user']['role_id'] === 2 ? 'S' : ($data['user']['role_id'] === 3 ? 'U' : 'A');
        }


        // canSellerEditPrice: seller price editing on frontend
        $sellerPrice = null;
        $tempProduct = null;
        $canSellerEditPrice = ($user && $user->group === 'seller');
        if ($canSellerEditPrice === true) {
            $sellerPrice = $user->prices()->where('product_id', $product->id)->first();
            $tempProduct = [
                'id' => $product->id,
                'name' => $product->name,
                'category' => [
                    'name' => $product->category->name
                ],
                'brand' => [
                    'name' => $product->brand->name
                ]
            ];
        }
        $brand = $product->brand;

        $data = [
            'primary_attributes' => $product->primaryAttributes(),
            'attributes' => $product->newCfields(),
            'must_announce' => $user ? Announce::where('user_id', $user->id)->where('product_id', $product_id)->count() > 0 : '',
            'user' => $user,
            'role' => $user ? ($user->role_id === 2 ? 'S' : ($user->role_id === 3 ? 'U' : 'A')) : 'G',
            'route' => $route,
            'page' => $page,
            'modules' => $this->getModules($cacheKey, $page, $category, $product),
            'active_sellers_count' => $this->getActiveSellersCount(),
            'guaranties_count' => $this->getGuarantiesCount(),
            'category' => $category,
            'product' => $product,
            'images' => $product->images,
            'brand' => $brand,
            //'cfields' => $product->cfields,
            'new_cfields' => $product->newCfields(),
            'categories' => $this->getCategories(),
            'captcha_form_id' => 'FormComment',
            'head_links' => $head_links,
            'prices' => $prices,
            'pricesCount' => count($prices['prices_online']) > 0 ? count($prices['prices_online']) : count($prices['prices_offline']),
            'old' => $old,
            'hasSimilar' => count($this->getSameProducts($product->id)) > 0 ? true : false,
            'faqsCount' => Faq::where('product_id', $product['id'])->count(),
            'commentsCount' => $product->comments->count(),
            'top_products' => $this->getTopProducts($category->id, $brand->id),
            'related_products' => $this->getRelatedProducts($product->id),
            'canAdminEditPrice' => $canAdminEditPrice,
            'canSellerEditPrice' => $canSellerEditPrice,
            'sellerPrice' => $sellerPrice,
            'tempProduct' => $tempProduct,
            'it_takhfif_banners' => $this->getItTakhfifBanners($page->id, $category->id),
            'guaranties' => $this->getProductGuaranties($product->id),
            'breadcrumb' => $this->makeBreadcrumb($product, true, true),
            //'breadcrumb' => $this->getBreadCrumb($product),
        ];
//        dd($data);


        if ($product_id == 491) {
            //$data['start_time'] = $start_time;
        }

        //dd($data);

        // Create job for update clicks
        $price_ids = array_map(function ($p) {
            return $p['id'];
        }, $prices['prices_online']->merge($prices['prices_offline'])->toArray());

        //ProcessProductClicksUpdates::dispatch(['product_id' => (int)$product_id, 'price_ids' => $price_ids])->onQueue('db');
        ProcessProductClicksUpdates::dispatchAfterResponse(['product_id' => (int)$product_id, 'price_ids' => $price_ids, 'user_ip' => $request->ip()]);

        //dd($data['prices']['prices_online'][1]->analytics);

        return $data;

    }

    /**
     * @param $product_id
     * @param Request $request
     * @return Application|Factory|View
     */
    public function images($product_id, Request $request)
    {
        if ((integer)$product_id >= 63288)
            abort(404);


        // Get route
        $route = Route::current();

        // get cache_key
        $params = [
            'product_id' => (integer)$product_id,
        ];
        $cache_key = URL::signedRoute('site.product.images', $params);


        // Load page component
        $data = Cache::remember($cache_key, 7200, function () use ($cache_key, $route, $product_id) {
            // Load page
            $page = Page::where('route_uri', $route->uri)->first();
            if (!$page)
                return null;


            // Load product
            $product = Product::find($product_id);
            if (!$product || $product->status != 'p')
                return null;


            // Load category
            $category = $product->category;
            if (!$category || $category->status != 'p')
                return null;


            // Load images
            $images = $product->images;


            // SEO
            $page->page_title = $product->pics_page_title ? $product->pics_page_title : ($page->page_title . ' ' . $product->name);
            $page->page_title .= ' - ' . __('ITBazar');
            $page->meta_keywords = $product->pics_meta_keywords ? $product->pics_meta_keywords : (__('Image1') . ' ' . $product->name . ', ' . __('Image1') . ' ' . $product->title);
            $page->meta_description = $product->pics_meta_description ? $product->pics_meta_description : (__('Images') . ' ' . $product->name . ' ' . __('Image1') . ' ' . $product->title);

            // Uses as h1 in page and breadcrumb
            $page->name = $page->label ? $page->label . ' ' . $product->name : $product->name;
            $page->parent->name = $page->parent->label ? $page->parent->label . ' ' . $product->name : $product->name;


            // Load modules
            $modules = ModuleHelper::categoizeModulesByPosition($page, $route, $category, $product);


            // Return
            return [
                'page' => $page,
                'product' => $product,
                'category' => $category,
                'images' => $images,
                'modules' => $modules,
            ];
        });


        if (!$data)
            abort(404);


        // This needed for filtering only modules for current user and by random
        $data['modules'] = ModuleHelper::filterModules($data['modules']);

        // Canonical
        $data['canonical'] = Str::lower(route('site.product.images', ['product_id' => (integer)$product_id]));

        // component_data, modules_data
        return view('site.product.images', $data);
    }

    /**
     * @param $product_id
     * @param $product_alias
     * @param Request $request
     * @return Application|Factory|RedirectResponse|Redirector|View
     *
     * changed at 2022-02-01
     */
    public function prices($product_id, $product_alias, Request $request)
    {
        return redirect(route('site.product', ['product_id' => $product_id]), 301);


        if ((integer)$product_id >= 62906)
            abort(404);


        // Get route
        $route = Route::current();

        // get cache_key
        $params = [
            'product_id' => (integer)$product_id,
            'product_alias' => $product_alias,
        ];
        $cache_key = URL::signedRoute('site.product.prices', $params);


        // Load page component
        $data = Cache::remember($cache_key, 7200, function () use ($cache_key, $route, $product_id, $product_alias) {
            // Load page
            //dd($route->uri);

            $page = Page::where('route_uri', $route->uri)->first();
            //dd($page);
            if (!$page)
                return null;


            // Load product
            $product = Product::find($product_id);


            // dd(($product->alias));

            if (!$product || $product->status != 'p' ||
                $product->alias != mb_strtolower($product_alias))
                return null;


            // Load category
            $category = $product->category;
            if (!$category || $category->status != 'p')
                return null;


            // Load brand
            $brand = $product->brand;


            // Load similars
            $similars = Helper::getSimilars($category, $brand, $product);


            // Load news
            $news = Helper::getNewestProducts();


            $urlinfo = parse_url(URL::full());
            $url = isset($urlinfo['path']) ? str_replace('.aspx', '', $urlinfo['path']) : '';


            // SEO
            $page->page_title = $page->page_title ? $page->page_title . ' ' . $product->name : $product->name;
            $page->page_title .= ' - ' . __('ITBazar');
            $page->meta_keywords = __('Price List') . ' ' . $product->title . ', ' . __('Sale Price List') . ' ' . $product->name;
            $page->meta_description = __('Price List') . ' ' . $product->name . ' ' . __('Sale Price List') . ' ' . $product->title;

            // Uses as h1 in page and breadcrumb
            $page->name = $page->label ? $page->label . ' ' . $product->name : $product->name;
            $page->title = $page->title ? $page->title . ' ' . $product->name : $product->name;
            $page->parent->name = $page->parent->label ? $page->parent->label . ' ' . $product->name : $product->name;


            // Load modules
            $modules = ModuleHelper::categoizeModulesByPosition($page, $route, $category, $product);


            // Return
            return [
                'page' => $page,
                'product' => $product,
                'category' => $category,
                'modules' => $modules,
                'similars' => $similars,
                'cache_key' => $cache_key,
                'news' => $news,
                'url' => $url,
            ];
        });


        /* TEST *
        dd($data);
        /* TEST */

        if (!$data)
            abort(404);


        // Load prices
        $prices = Cache::remember($cache_key . '-price', 900, function () use ($data) {
            // Get only 50 prices
            $prices = $data['product']
                ->prices()
                ->select('id', 'product_id', 'user_id', 'guaranty_id', 'guaranty_duration', 'amount', 'description', 'url', 'updated_at')
                ->with([
                    'user' => function ($query) {
                        $query->select('id', 'city_id');
                    },
                    'user.city' => function ($query) {
                        $query->select('id', 'name');
                    },
                    'user.seller' => function ($query) {
                        $query->select('id', 'user_id', 'store_name', 'alias', 'website', 'tel');
                    },
                    'guaranty' => function ($query) {
                        $query->select('id', 'name');
                    }
                ])
                ->where('status', 'p')
                ->orderBy('updated_at', 'desc')
                ->take(50)
                ->get();

            foreach ($prices as $i => $price) {
                /*if ($price->bot_url && $price->bot_status === 'a' && $price->seller_bot_status == 'a' && $price->seller_bot_active == 1) {
                    $price->has_robot = true;
                } else {
                    $price->has_robot = false;
                }*/

                $analytics = [
                    'id' => ($price->user && $price->user->seller) ? $price->user->seller->id : null,
                    'store_name' => ($price->user && $price->user->seller) ? $price->user->seller->store_name : null,
                    'url' => $data['url'],
                ];

                $price->analytics = join('-', $analytics);
            }

            //dd($prices);

            /*$product_id = $data['product']->id;
            $prices = Price::select('api_prices.id', 'api_prices.guaranty_duration', 'api_prices.amount',
                'api_prices.description', 'api_prices.url', 'api_prices.bot_status', 'api_prices.user_id',
                'api_prices.updated_at', 'api_prices.bot_url', 'api_prices.guaranty_id',
                'api_sellers.store_name', 'api_sellers.alias AS seller_alias',
                'api_guaranties.name AS guaranty', 'api_states.name AS state',
                'api_bots.status as seller_bot_status', 'api_bots.active as seller_bot_active',
                'api_sellers.website')
                ->leftJoin('api_users', 'api_users.id', '=', 'api_prices.user_id')
                ->leftJoin('api_sellers', 'api_sellers.user_id', '=', 'api_prices.user_id')
                ->leftJoin('api_guaranties', 'api_guaranties.id', '=', 'api_prices.guaranty_id')
                ->leftJoin('api_cities', 'api_cities.id', '=', 'api_users.city_id')
                ->leftJoin('api_states', 'api_states.id', '=', 'api_cities.state_id')
                ->leftJoin('api_bots', 'api_bots.user_id', '=', 'api_users.id')
                ->where('api_prices.status', 'p')
                ->where('api_prices.product_id', $product_id)
                ->orderBy('api_prices.updated_at', 'desc')
                ->take(50)
                ->get();


            foreach ($prices as $i => $price) {
                if ($price->bot_url && $price->bot_status === 'a' && $price->seller_bot_status == 'a' && $price->seller_bot_active == 1) {
                    $price->has_robot = true;
                } else {
                    $price->has_robot = false;
                }

                $analytics = [
                    'id' => ($price->user && $price->user->seller) ? $price->user->seller->id : null,
                    'store_name' => ($price->user && $price->user->seller) ? $price->user->seller->store_name : null,
                    'url' => $data['url'],
                ];

                $price->analytics = join('-', $analytics);
            }*/

            /* TEST *
            dd($prices[0]);
            /* TEST */

            return $prices;
        });


        $data['prices'] = $prices;
        $data['user'] = Auth::user();

        // This needed for filtering only modules for current user and by random
        $data['modules'] = ModuleHelper::filterModules($data['modules']);


        // Canonical
        $data['canonical'] = Str::lower(route('site.product.prices',
            [
                'product_id' => (integer)$product_id,
                'product_alias' => $product_alias,
            ]
        ));


        // component_data, modules_data
        return view('site.product.prices', $data);
    }

    /**
     * @param Request $request
     * @param $product_id
     * @return RedirectResponse
     */
    public function amp(Request $request, $product_id): RedirectResponse
    {
        return redirect()->route('site.product', ['product_id' => $product_id], 301);

        //return $this->index($request, $product_id);
    }


    public function lazyArticles(Request $request, $product_id)
    {
        return response()->json([
            'items' => $this->getRelatedArticles(null, $product_id)
        ], 200);
    }

    public function lazyFaqs(Request $request, $product_id)
    {
        $total = Faq::where('product_id', $product_id)->count();
        $faqs = Faq::select(['question', 'answer'])
            ->where('product_id', $product_id)->orderBy('id', 'asc')
            ->paginate(5)->toArray();
        return response()->json([
            'items' => $faqs['data'],
            'next' => (ceil($total / 10) > 1 && ceil($total / 10) > $request->page) ? 'lazyFaqs/' . $product_id . '?page=' . ($request->page ? $request->page + 1 : 2) : '',
        ], 200);
    }

    public function lazyTopProducts(Request $request, $product_id, $type)
    {
        $route = Route::current();
        $product_id = (int)$product_id;
        $product = Product::find($product_id);
        $items = [];
        if ($type == 'related') {
            $items = $this->getRelatedProducts($product->id, $this->getExtra($route, $product_id));
        } else if ($type == 'top') {
            $items = $this->getTopProducts($product->category->id, $product->brand->id);
        }
        return response()->json(['items' => $items], 200);
    }

    public function lazyProductAttributes(Request $request, $product_id)
    {
        return response()->json([
            'items' => Product::find($product_id)->newCfields()
        ], 200);
    }

    public function lazyComments(Request $request, $product_id)
    {
        // comments
        $comment_temps = Comment::select(['id', 'user_id', 'score', 'name', 'text', 'created_at', 'likes', 'updated_at'])
            ->where('commentable_type', 'product')
            ->where('commentable_id', $product_id)
            ->whereNull('parent_id')
            ->where('status', 'p')
            ->with([
                'children' => function ($query) {
                    $query
                        ->select(['id', 'user_id', 'parent_id', 'name', 'text', 'created_at', 'likes'])
                        ->with([
                            'user' => function ($query) {
                                $query
                                    ->select(['id', 'role_id', 'name']);
                            },
                            'user.seller' => function ($query) {
                                $query
                                    ->select(['id', 'user_id', 'alias', 'store_name', 'status']);
                            },
                            'user.seller.logo' => function ($query) {
                                $query->select(['id', 'fileable_id', 'fileable_type', 'path']);
                            }
                        ])
                        ->where('status', 'p')
                        ->orderBY('likes', 'desc')
                        ->orderBY('created_at', 'desc');
                },
                'children.children' => function ($query) {
                    $query
                        ->select(['id', 'user_id', 'parent_id', 'name', 'text', 'created_at', 'likes'])
                        ->with([
                            'user' => function ($query) {
                                $query
                                    ->select(['id', 'role_id', 'name']);
                            },
                            'user.seller' => function ($query) {
                                $query
                                    ->select(['id', 'user_id', 'alias', 'store_name', 'status']);
                            },
                            'user.seller.logo' => function ($query) {
                                $query->select(['id', 'fileable_id', 'fileable_type', 'path']);
                            }
                        ])
                        ->where('status', 'p')
                        ->orderBY('likes', 'desc')
                        ->orderBY('created_at', 'desc');
                },
                'user' => function ($query) {
                    $query
                        ->select(['id', 'role_id', 'name']);
                },
                'user.seller' => function ($query) {
                    $query
                        ->select(['id', 'user_id', 'alias', 'store_name', 'status']);
                },
                'user.seller.logo' => function ($query) {
                    $query->select(['id', 'fileable_id', 'fileable_type', 'path']);
                }
            ])
            ->orderBY('likes', 'desc')
            ->orderBY('created_at', 'desc')
            ->paginate(10);

        $total = Comment::select(['id', 'user_id', 'score', 'name', 'text', 'created_at', 'likes', 'updated_at'])
            ->where('commentable_type', 'product')
            ->where('commentable_id', $request->product_id)
            ->whereNull('parent_id')
            ->where('status', 'p')
            ->with([
                'children' => function ($query) {
                    $query
                        ->select(['id', 'user_id', 'parent_id', 'name', 'text', 'created_at', 'likes'])
                        ->with([
                            'user' => function ($query) {
                                $query
                                    ->select(['id', 'role_id', 'name']);
                            },
                            'user.seller' => function ($query) {
                                $query
                                    ->select(['id', 'user_id', 'alias', 'store_name', 'status']);
                            },
                            'user.seller.logo' => function ($query) {
                                $query->select(['id', 'fileable_id', 'fileable_type', 'path']);
                            }
                        ])
                        ->where('status', 'p')
                        ->orderBY('likes', 'desc')
                        ->orderBY('created_at', 'desc');
                },
                'children.children' => function ($query) {
                    $query
                        ->select(['id', 'user_id', 'parent_id', 'name', 'text', 'created_at', 'likes'])
                        ->with([
                            'user' => function ($query) {
                                $query
                                    ->select(['id', 'role_id', 'name']);
                            },
                            'user.seller' => function ($query) {
                                $query
                                    ->select(['id', 'user_id', 'alias', 'store_name', 'status']);
                            },
                            'user.seller.logo' => function ($query) {
                                $query->select(['id', 'fileable_id', 'fileable_type', 'path']);
                            }
                        ])
                        ->where('status', 'p')
                        ->orderBY('likes', 'desc')
                        ->orderBY('created_at', 'desc');
                },
                'user' => function ($query) {
                    $query
                        ->select(['id', 'role_id', 'name']);
                },
                'user.seller' => function ($query) {
                    $query
                        ->select(['id', 'user_id', 'alias', 'store_name', 'status']);
                },
                'user.seller.logo' => function ($query) {
                    $query->select(['id', 'fileable_id', 'fileable_type', 'path']);
                }
            ])
            ->orderBY('likes', 'desc')
            ->orderBY('created_at', 'desc')->count();
        //dd($comment_temps[1]);

        $avatar = function ($comment) {
            if ($comment->user && !in_array($comment->user->role_id, [2, 3, 4])) {
                // admin

                return 'a';
            } else if ($comment->user && $comment->user->seller && $comment->user->seller->logo &&
                $comment->user->seller->logo->url && $comment->user->seller->logo->url['icon']) {
                // seller

                return basename($comment->user->seller->logo->url['icon']);
            } else {
                // user

                return null;
            }
        };

        $name = function ($comment) {
            if ($comment->user && !in_array($comment->user->role_id, [2, 3, 4])) {
                // admin

                return 'مدیر سایت';
            } elseif ($comment->user && $comment->user->seller && $comment->user->seller->status === 'a') {
                // seller

                return $comment->user->seller->store_name;
            } else {
                // user or guest

                return $comment->user ? $comment->user->name : $comment->name;
            }
        };

        $link = function ($comment) {
            if ($comment->user && $comment->user->seller && $comment->user->seller->status === 'a') {
                // seller with approved profile

                return $comment->user->seller->link;
            }

            return null;
        };

        $h_date = function ($comment) {
            if ($comment->created_at) {
                return Jalalian::forge($comment->created_at)->format('%d %B %Y');
            } else {
                return Jalalian::forge($comment->updated_at)->format('%d %B %Y');
            }
        };
        $session_id = Session::getId();
        $comments = [];
        foreach ($comment_temps as $comment) {
            $temp = [
                'id' => $comment->id,
                'children' => [],
                'score' => $comment->score,
                'name' => $name($comment),
                'text' => strip_tags($comment->text),
                'likes' => $comment->likes,
                'like' => 0,
                'avatar' => $avatar($comment) == 'a' ? true : $avatar($comment),
                'link' => $link($comment),
                'date' => $h_date($comment),
                'date_en' => $comment->created_at ? $comment->created_at->format('Y-m-d') : $comment->updated_at->format('Y-m-d'),
            ];

            foreach ($comment->children as $child) {
                $child_temp = [
                    'id' => $child->id,
                    'children' => [],
                    'name' => $name($child),
                    'text' => $child->text,
                    'likes' => $child->likes,
                    'like' => 0,
                    'avatar' => $avatar($child) == 'a' ? true : $avatar($child),
                    'link' => $link($child),
                    'date' => $h_date($child),

                ];
                foreach ($child->children as $child1) {
                    $child1_temp = [
                        'id' => $child1->id,
                        'name' => $name($child1),
                        'text' => $child1->text,
                        'likes' => $child1->likes,
                        'like' => 0,
                        'avatar' => $avatar($child1) == 'a' ? true : $avatar($child1),
                        'link' => $link($child1),
                        'date' => $h_date($child1),
                    ];
                    $child_temp['children'][] = $child1_temp;
                }
                $temp['children'][] = $child_temp;
            }

            $comments[] = $temp;
        }
        return response()->json([
            'total' => $total,
            'items' => $comments,
            'next' => (ceil($total / 10) > 1 && ceil($total / 10) > $request->page) ? 'lazyComments/' . $product_id . '?page=' . ($request->page ? $request->page + 1 : 2) : '',
        ], 200);
    }

    public function lazyPrices(Request $request, $product_id, $type)
    {
        $days_limit_for_list_price = config('price.days_limit_for_list_price');
        $date = Carbon::now();
        $date->subDays($days_limit_for_list_price);
        $date = $date->format('Y-m-d H:i:s');
        $take = 100;
//        if ($request->sort){
//            $take = ($request->page ? $request->page : 1) * 20;
//        }
        if ($request->sort == 2) {
            $col = 'api_prices.amount';
            $dir = 'asc';

        } else {
            $col = 'api_prices.updated_at';
            $dir = 'desc';
        }
        $prices_query = function ($date = null) use ($product_id, $col, $dir) {
            return Price::select(['api_prices.id', 'api_prices.product_id', 'api_prices.user_id',
                'api_prices.guaranty_id', 'api_prices.guaranty_duration', 'api_prices.amount',
                'api_prices.description', 'api_prices.bot_url', 'api_prices.updated_at', 'api_prices.last_updated_by',
                'api_sb_products.title'])
                ->with([
                    'user' => function ($query) {
                        $query->select(['id', 'city_id', 'created_at AS user_created_at']);
                    },
                    'user.city' => function ($query) {
                        $query->select(['id', 'name', 'alias', 'state_id']);
                    },
                    'user.city.state' => function ($query) {
                        $query->select(['id', 'name', 'alias']);
                    },
                    'user.seller' => function ($query) {
                        $query->select(['id', 'user_id', 'store_name', 'alias', 'website', 'tel', 'pre_tel',
                            'national_card', 'business_license', 'address_document']);
                    },
                    'guaranty' => function ($query) {
                        $query->select(['id', 'name', 'alias']);
                    },
                ])
                ->leftJoin('api_sb_products', function ($join) {
                    $join
                        ->on('api_prices.product_id', '=', 'api_sb_products.product_id')
                        ->on('api_prices.user_id', '=', 'api_sb_products.user_id');
                })
                ->where('api_prices.product_id', $product_id)
                ->where('api_prices.status', 'p')
//                ->where(function ($query) use ($date) {
//                    if ($date) {
//                        $query->where('api_prices.updated_at', '>=', $date);
//                    }
//                })
                ->orderBy($col, $dir);
        };

        if ($prices_query($date)->count()) {
            $p_query = $prices_query($date);
        } else {
            $p_query = $prices_query();
        }
        if ($request->sort == 3) {
            $prices = $p_query->get()->sortBy('user.seller.identity');
        } else {
            $prices = $p_query->paginate($take);
        }
        $total = $p_query->count();
        $now = Carbon::now();
        $result = [];
        foreach ($prices as $price) {
            $temp = [
                'id' => $price->id,
                'guaranty' => $price->guaranty ? $price->guaranty->name : '',
                'guaranty_duration' => $price->guaranty_duration,
                'amount' => number_format($price->amount),
                'description' => $price->title ? $price->title : $price->description,
//                'buy_link' => $price->last_updated_by === 'BOT' ? route('site.redirect.buy', $price->id) : ($price->user ? $price->user->seller->amp_link : ''),
                'buy_link' => $price->last_updated_by === 'BOT' ? $price->bot_url : ($price->user ? $price->user->seller->amp_link : ''),
                'bot' => $price->last_updated_by === 'BOT',
                'updated_at' => $this->showUpdateTitle($price),
                'valid_status' => $this->priceValidStatus($price),
                'main_updated_at' => $price->updated_at->toDateTimeString(),
                'seller_registered_at' => isset($price->user->collaboration->total_service_human) ? $price->user->collaboration->total_service_human . ' ' . 'در آی تی بازار' : '',
                'updated_timestamp' => $price->updated_at->timestamp,
                'store' => $price->user ? $price->user->seller->store_name : '',
                'store_link' => $price->user ? $price->user->seller->link : '',
                'city' => $price->user ? $price->user->city->name : '',
                'city_link' => $price->user ? $price->user->city->link : '',
                'verified' => ($price->user && $price->user->seller->identity == 'a') ? 1 : 0,
            ];

            if ($type == 1 && $price->last_updated_by === 'BOT') {
                // online_prices
                $result[] = $temp;
            } elseif ($type == 2 && $price->last_updated_by === 'MAN') {
                // offline_prices
                $result[] = $temp;
            }
        }
        return response()->json([
            'page' => $request->page ? $request->page : 1,
            'total' => $total,
            'items' => $result,
            'next' => (ceil($total / $take) > 1 && ceil($total / $take) > $request->page) ? 'lazyPrices/' . $product_id . '/' . $type . '?sort=' . ($request->sort ? $request->sort : '') . '&page=' . ($request->page ? $request->page + 1 : 2) : '',
        ], 200);
    }

    public function lazySameProducts(Request $request, $product_id)
    {
        $same_products = $this->getSameProducts($product_id);
        return response()->json(['items' => $same_products, 'hasSimilar' => count($same_products) == 0 ? true : false], 200);
    }

    /**
     * @param Price $price
     * @return string
     */
    private function showUpdateTitle(Price $price): string
    {
        $max_units = 2;
        $exclude_units = ['seconds'];
        try {
            $now = Carbon::now();
            $time_difference_calculator = new TimeDifferenceCalculator();
            return $time_difference_calculator->calculateTimeDifference($price->updated_at, $now, $max_units, $exclude_units);
        } catch (Exception $e) {
            return 'خطا در محاسبه !';
        }
    }

    /**
     * @param Price $price
     * @return string
     */
    private function priceValidStatus(Price $price): string
    {
        $unexpired_prices_minutes = config('price.days_limit_for_unexpired_prices') * 60 * 24;
        $valid_prices_minutes = config('price.days_limit_for_valid_prices') * 60 * 24;
        $now = Carbon::now();
        $update_at_minutes = $now->diffInMinutes($price->updated_at);
        if ($update_at_minutes <= $unexpired_prices_minutes && $update_at_minutes > $valid_prices_minutes) {
            return 'expiring';
        } elseif ($update_at_minutes > $unexpired_prices_minutes) {
            return 'expired';
        } else {
            return 'valid';
        }
    }

    //<==========

    /**
     * @param $date
     * @return Carbon
     */
    private function carbonDate($date): Carbon
    {
        if ($date instanceof Carbon) {
            return $date;
        } else {
            return CalendarUtils::createCarbonFromFormat('Y/m/d H:i:s', $date);
        }
    }

    /**
     * @param $product
     * @return array
     */
    private function getImages($product): array
    {
        $images = [];
        foreach ($product->images as $image) {
            $temp = new \stdClass();
            $temp->alt = $image->alt;
            $temp->title = $image->title;
            $temp->url = $image->url;
            $temp->updated_at = $image->updated_at->format('Y-m-d H:i:s');
            foreach (['small', 'small_2x', 'small_1_5x', 'icon', 'small_webp', 'small_webp_2x', 'small_webp_1_5x', 'icon_webp'] as $key) {
                unset($temp->url[$key]);
            }
            $images[] = $temp;
        }
        return $images;
    }

    /**
     * @param $extra
     * @param $product_id
     * @return mixed
     */
    private function getProduct($product_id, $extra): mixed
    {
        $cacheKey = 'get-product-' . $extra['cache_key'];
        $this->checkCacheState($cacheKey);
        return Cache::remember($cacheKey, 900, function () use ($product_id) {
            return Product::select(['id', 'status', 'name', 'title', 'category_id', 'brand_id', 'part_number',
                'visible', 'users_score_average', 'users_score_count', 'score_1_count', 'score_2_count', 'score_3_count',
                'score_4_count', 'score_5_count', 'page_title', 'meta_keywords', 'meta_description', 'updated_at'])->
            with([
                'category' => function ($query) {
                    $query->select(['id', 'name', 'alias', 'parent_id']);
                },
                'category.parent' => function ($query) {
                    $query->select(['id', 'name', 'alias', 'parent_id']);
                },
                'category.parent.parent' => function ($query) {
                    $query->select(['id', 'name', 'alias']);
                },
                'brand' => function ($query) {
                    $query->select(['id', 'name', 'page_title']);
                },
                'images' => function ($query) {
                    $query
                        ->select(['id', 'fileable_id', 'fileable_type', 'path', 'alt', 'title', 'updated_at'])
                        ->take(4);
                },
                'productDescription' => function ($query) {
                    $query->select(['id', 'product_id', 'description', 'updated_at']);
                },
                'pros' => function ($query) {
                    $query->select(['id', 'reason', 'type', 'product_id', 'updated_at']);
                },
                'cons' => function ($query) {
                    $query->select(['id', 'reason', 'type', 'product_id', 'updated_at']);
                },
                'prices' => function ($query) {
                    $query
                        ->select(['id', 'product_id', 'amount', 'updated_at'])
                        ->where('status', 'p');
                },
            ])->
            withCount(['comments' => function ($q) {
                $q->where('status', 'p');
            }])
                ->findOrFail($product_id);
        });
    }

    /**
     * @param $product_id
     * @return array
     */
    private function getGuaranties($product_id): array
    {
        $guaranties = [];
        $price_guaranties = Price::select(['id', 'guaranty_id', DB::raw('COUNT(*) AS cnt')])->
        with(['guaranty' => function ($query) {
            $query->select(['id', 'name', 'alias']);
        }])->
        whereHas('guaranty', function ($query) {
            $query->where('status', 'p');
        })->
        where('product_id', $product_id)->
        whereNotNull('guaranty_id')->
        groupBy('guaranty_id')->
        orderBy('cnt', 'desc')->
        take(3)->
        get();
        foreach ($price_guaranties as $price_guaranty) {
            $guaranties[] = $price_guaranty->guaranty;
        }
        return $guaranties;
    }

    /**
     * @param $category
     * @return bool
     */
    private function getHasBanner($category): bool
    {
        return $category->
            modules()->
            where(function ($query) {
                $query->
                where('status', 'p')->
                whereHas('moduleposition', function ($query) {
                    $query->where('name', 'position-14');
                })->
                whereHas('bannerService', function ($query) {
                    $query->where('active', 1);
                });
            })->
            count() > 0;
    }

    /**
     * @param $category
     * @return bool
     */
    private function getHasItTakhfif($category): bool
    {
        return ItTakhfifBanner::whereHas('categories', function ($query) use ($category) {
                $query->where('id', $category->id);
            })->where('active', 1)->count() > 0;
    }

    /**
     * @param $product_id
     * @param $extra
     * @return mixed
     */
    private function getPrices($product_id, $extra): mixed
    {
        $cacheKey = 'get-prices-' . $extra['cache_key'];
        $this->checkCacheState($cacheKey);
        return Cache::remember($cacheKey, 900, function () use ($product_id) {
            return Price::select([
                'api_prices.id',
                'api_prices.product_id',
                'api_prices.user_id',
                'api_prices.guaranty_id',
                'api_prices.guaranty_duration',
                'api_prices.amount',
                'api_prices.description',
                'api_prices.bot_url',
                'api_prices.updated_at',
                'api_prices.last_updated_by',
                'api_sb_products.title'
            ])->
            with([
                'user' => function ($query) {
                    $query->select(['id', 'city_id', 'created_at AS user_created_at']);
                },
                'user.city' => function ($query) {
                    $query->select(['id', 'name', 'alias', 'state_id']);
                },
                'user.city.state' => function ($query) {
                    $query->select(['id', 'name', 'alias']);
                },
                'user.seller' => function ($query) {
                    $query->select(['id', 'user_id', 'store_name', 'alias', 'website', 'tel', 'pre_tel',
                        'national_card', 'business_license', 'address_document']);
                },
                'guaranty' => function ($query) {
                    $query->select(['id', 'name', 'alias']);
                },
            ])->
            leftJoin('api_sb_products', function ($join) {
                $join->
                on('api_prices.product_id', '=', 'api_sb_products.product_id')->
                on('api_prices.user_id', '=', 'api_sb_products.user_id');
            })->
            where('api_prices.product_id', $product_id)->
            where('api_prices.status', 'p')->
            orderBy('api_prices.updated_at', 'desc')->
            take(500)->get();
        });
    }


    private function getComments($product_id, $extra)
    {
        $cacheKey = 'get-comments-' . $extra['cache_key'];
        $this->checkCacheState($cacheKey);
        return Cache::remember($cacheKey, 900, function () use ($product_id, $extra) {
            $comment_temps = Comment::select(['id', 'user_id', 'score', 'name', 'text', 'created_at', 'likes', 'updated_at'])->
            where('commentable_type', 'product')->
            where('commentable_id', $product_id)->
            whereNull('parent_id')->
            where('status', 'p')->
            with(['children' => function ($query) {
                $query->
                select(['id', 'user_id', 'parent_id', 'name', 'text', 'created_at', 'likes'])->
                with([
                    'user' => function ($query) {
                        $query
                            ->select(['id', 'role_id', 'name']);
                    },
                    'user.seller' => function ($query) {
                        $query
                            ->select(['id', 'user_id', 'alias', 'store_name', 'status']);
                    },
                    'user.seller.logo' => function ($query) {
                        $query->select(['id', 'fileable_id', 'fileable_type', 'path']);
                    }
                ])->
                where('status', 'p')->
                orderBY('likes', 'desc')->
                orderBY('created_at', 'desc');
            },
                'children.children' => function ($query) {
                    $query->
                    select(['id', 'user_id', 'parent_id', 'name', 'text', 'created_at', 'likes'])->
                    with([
                        'user' => function ($query) {
                            $query->select(['id', 'role_id', 'name']);
                        },
                        'user.seller' => function ($query) {
                            $query->select(['id', 'user_id', 'alias', 'store_name', 'status']);
                        },
                        'user.seller.logo' => function ($query) {
                            $query->select(['id', 'fileable_id', 'fileable_type', 'path']);
                        }
                    ])->
                    where('status', 'p')->
                    orderBY('likes', 'desc')->
                    orderBY('created_at', 'desc');
                },
                'user' => function ($query) {
                    $query->
                    select(['id', 'role_id', 'name']);
                },
                'user.seller' => function ($query) {
                    $query->
                    select(['id', 'user_id', 'alias', 'store_name', 'status']);
                },
                'user.seller.logo' => function ($query) {
                    $query->select(['id', 'fileable_id', 'fileable_type', 'path']);
                }
            ])->
            orderBY('likes', 'desc')->
            orderBY('created_at', 'desc')->
            take(request('comment') === 'all' ? 500 : 15)->
            get();
            $avatar = function ($comment) {
                if ($comment->user && !in_array($comment->user->role_id, [2, 3, 4])) {
                    // admin
                    return 'a';
                } else if ($comment->user && $comment->user->seller && $comment->user->seller->logo &&
                    $comment->user->seller->logo->url && $comment->user->seller->logo->url['icon']) {
                    // seller
                    return basename($comment->user->seller->logo->url['icon']);
                } else {
                    // user
                    return null;
                }
            };
            $name = function ($comment) {
                if ($comment->user && !in_array($comment->user->role_id, [2, 3, 4])) {
                    // admin
                    return 'مدیر سایت';
                } elseif ($comment->user && $comment->user->seller && $comment->user->seller->status === 'a') {
                    // seller
                    return $comment->user->seller->store_name;
                } else {
                    // user or guest
                    return $comment->user ? $comment->user->name : $comment->name;
                }
            };
            $link = function ($comment) {
                if ($comment->user && $comment->user->seller && $comment->user->seller->status === 'a') {
                    // seller with approved profile
                    return $comment->user->seller->link;
                }
                return null;
            };
            $h_date = function ($comment) {
                if ($comment->created_at) {
                    return Jalalian::forge($comment->created_at)->format('%d %B %Y');
                } else {
                    return Jalalian::forge($comment->updated_at)->format('%d %B %Y');
                }
            };
            $session_id = Session::getId();
            $comments = [];
            foreach ($comment_temps as $comment) {
                $temp = [
                    'id' => $comment->id,
                    'children' => [],
                    'score' => $comment->score,
                    'name' => $name($comment),
                    'text' => strip_tags($comment->text),
                    'likes' => $comment->likes,
                    'like' => DB::table('api_comment_likes')
                        ->where('comment_id', $comment->id)
                        ->where('session', $session_id)
                        ->count(),
                    'avatar' => $avatar($comment),
                    'link' => $link($comment),
                    'date' => $h_date($comment),
                    'date_en' => $comment->created_at ? $comment->created_at->format('Y-m-d') : $comment->updated_at->format('Y-m-d'),
                ];

                foreach ($comment->children as $child) {
                    $child_temp = [
                        'id' => $child->id,
                        'children' => [],
                        'name' => $name($child),
                        'text' => $child->text,
                        'likes' => $child->likes,
                        'like' => DB::table('api_comment_likes')
                            ->where('comment_id', $child->id)
                            ->where('session', $session_id)
                            ->count(),
                        'avatar' => $avatar($child),
                        'link' => $link($child),
                        'date' => $h_date($child),
                    ];
                    foreach ($child->children as $child1) {
                        $child1_temp = [
                            'id' => $child1->id,
                            'name' => $name($child1),
                            'text' => $child1->text,
                            'likes' => $child1->likes,
                            'like' => DB::table('api_comment_likes')
                                ->where('comment_id', $child1->id)
                                ->where('session', $session_id)
                                ->count(),
                            'avatar' => $avatar($child1),
                            'link' => $link($child1),
                            'date' => $h_date($child1),
                        ];
                        $child_temp['children'][] = $child1_temp;
                    }
                    $temp['children'][] = $child_temp;
                }

                $comments[] = $temp;
            }
            return $comments;
        });
    }


    #[ArrayShape(['old' => "bool", 'prices_ids' => 'array', 'online_prices' => 'array', 'offline_prices' => 'array', 'all_prices' => "array", 'last_price' => "mixed", 'min_price' => "", 'max_price' => "", 'prices_valid_until' => ""])]
    private function getPriceDetails($product_id, $extra): array
    {
        $cacheKey = 'get-price-details-' . $extra['cache_key'];
        $this->checkCacheState($cacheKey);
        return Cache::remember($cacheKey, 900, function () use ($product_id, $extra) {
            $prices = $this->getPrices($product_id, $extra);
            $last_price = !$prices->count() ? PricesSnapshot::select(['min'])->
            where('product_id', $product_id)->
            orderBy('created_at', 'desc')->
            first()?->min : null;
            $online_prices = [];
            $offline_prices = [];
            $prices_ids = [];
            foreach ($prices as $price) {
                $temp = [
                    'id' => $price->id,
                    'guaranty' => $price->guaranty ? $price->guaranty->name : '',
                    'guaranty_duration' => $price->guaranty_duration,
                    'amount' => $price->amount,
                    'description' => $price->title ?: $price->description,
                    'buy_link' => $price->last_updated_by === 'BOT' ? $price->bot_url : $price->user->seller->link,
                    'bot' => $price->last_updated_by === 'BOT',
                    'updated_at' => $this->showUpdateTitle($price),
                    'valid_status' => $this->priceValidStatus($price),
                    'main_updated_at' => $price->updated_at->toDateTimeString(),
                    'seller_registered_at' => isset($price->user->collaboration->total_service_human) ? $price->user->collaboration->total_service_human . ' ' . 'در آی تی بازار' : '',
                    'updated_timestamp' => $price->updated_at->timestamp,
                    'store' => $price->user ? $price->user->seller->store_name : '',
                    'store_link' => $price->user ? $price->user->seller->link : '',
                    'city' => $price->user ? $price->user->city->name : '',
                    'city_link' => $price->user ? $price->user->city->link : '',
                    'verified' => ($price->user && $price->user->seller->identity == 'a') ? 1 : 0,
                ];
                $price->last_updated_by === 'BOT' ? $online_prices[] = $temp : $offline_prices[] = $temp;
                $prices_ids[] = $price->id;
            }
            $days_limit_for_unexpired_prices = config('price.days_limit_for_unexpired_prices');
            $to_date = Carbon::now()->subDays($days_limit_for_unexpired_prices);
            $unexpired_prices = $prices->where('updated_at', '>=', $to_date);
            $min_price = $unexpired_prices->where('last_updated_by', 'BOT')->min('amount');
            if (!$min_price) {
                $min_price = $unexpired_prices->min('amount');
            }
            $max_price = $prices->where('last_updated_by', 'BOT')->max('amount');
            if (!$max_price) {
                $max_price = $prices->max('amount');
            }
            $prices_valid_until = $prices->where('last_updated_by', 'BOT')->max('updated_at');
            if (!$prices_valid_until) {
                $prices_valid_until = $prices->max('updated_at');
            }
            if ($prices_valid_until) {
                $prices_valid_until = $prices_valid_until->addDays($days_limit_for_unexpired_prices)->format('Y-m-d');
            }
            $all_prices = count($online_prices) ? $online_prices : $offline_prices;
            return [
                'old' => empty($min_price),
                'all_prices' => $all_prices,
                'prices_ids' => $prices_ids,
                'last_price' => $last_price,
                'min_price' => $min_price,
                'max_price' => $max_price,
                'online_prices' => $online_prices,
                'offline_prices' => $offline_prices,
                'prices_valid_until' => $prices_valid_until
            ];
        });
    }

    /**
     * @param $product_id
     * @param $extra
     * @return mixed
     */
    private function getFaqs($product_id, $extra): mixed
    {
        $cacheKey = 'get-faqs-' . $extra['cache_key'];
        $this->checkCacheState($cacheKey);
        return Cache::remember($cacheKey, 900, function () use ($product_id) {
            return Faq::where('product_id', $product_id)->orderBy('id', 'asc')->
            get();
        });
    }

    /**
     * @param $route
     * @param $product_id
     * @return array
     */
    #[ArrayShape(['route_name' => "mixed", 'cache_key' => "string", 'user' => "\Illuminate\Contracts\Auth\Authenticatable|null", 'role' => "string"])]
    private function getExtra($route, $product_id): array
    {
        $user = Auth::user();
        return [
            'route_name' => $route->getName(),
            'cache_key' => URL::signedRoute($route->getName(), ['product_id' => $product_id]),
            'user' => $user,
            'role' => $user ? $user->role_id === 2 ? 'S' : ($user->role_id === 3 ? 'U' : 'A') : 'G'
        ];
    }

    /**
     * @param $product
     * @param $extra
     * @return mixed
     */
    public function getRelatedProducts($product, $extra): mixed
    {
        $cacheKey = 'get-related-products' . $extra['cache_key'];
        $this->checkCacheState($cacheKey);
        return Cache::remember($cacheKey, 900, function () use ($product, $extra) {
            return Helper::getProductRelatedProducts($this->getProduct($product, $extra));
        });
    }

}