<?php

namespace App\Http\Controllers\Api\V1\App\General;

use App\Events\PageSpeedLogEvent;
use App\Models\Announce;
use App\Models\Comment;
use App\Models\Faq;
use App\Models\Favorite;
use App\Helpers\Helper;
use App\Http\Controllers\SiteController;
use App\Jobs\ProcessProductClicksUpdates;
use App\Lib\Traits\CacheClearTrait;
use App\Lib\Traits\GetActiveSellersCountTrait;
use App\Lib\Traits\GetBannersTrait;
use App\Lib\Traits\GetBrandTrait;
use App\Lib\Traits\GetCategoriesTrait;
use App\Lib\Traits\GetCategoryTrait;
use App\Lib\Traits\GetGuarantiesTrait;
use App\Lib\Traits\GetHeadLinksTrait;
use App\Lib\Traits\GetItTakhfifBannersTrait;
use App\Lib\Traits\GetModulesTrait;
use App\Lib\Traits\GetPageTrait;
use App\Lib\Traits\GetPricesTrait;
use App\Lib\Traits\GetProductGuarantiesTrait;
use App\Lib\Traits\GetProductTrait;
use App\Lib\Traits\GetRelatedArticlesTrait;
use App\Lib\Traits\GetRelatedProductsTrait;
use App\Lib\Traits\GetSameProductsTrait;
use App\Lib\Traits\GetTopProductsTrait;
use App\Lib\Traits\GetWidgetSettingTrait;
use App\Lib\Traits\MakeBreadcrumbTrait;
use App\Models\Price;
use App\Models\PricesSnapshot;
use App\Models\Product;
use App\Models\Setting;
use App\Models\UserProductBookmark;
use Carbon\Carbon;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\Routing\ResponseFactory;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\View\View;
use Morilog\Jalali\Jalalian;

class ProductController extends SiteController
{
    private int $cache_seconds = 3600; // 1 hours (in seconds)

    use CacheClearTrait;
    use GetWidgetSettingTrait;
    use GetCategoriesTrait;
    use GetActiveSellersCountTrait;
    use GetModulesTrait;
    use GetCategoryTrait;
    use GetTopProductsTrait;
    use GetRelatedProductsTrait;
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

    static function getUserDetails($extra)
    {
        $extra['user'] = null;
        $extra['role'] = 'G';
        if (Auth::check()) {
            $extra['user'] = Auth::user();
            $extra['role'] = $extra['user']->role_id === 2 ? 'S' : ($extra['user']->role_id === 3 ? 'U' : 'A');
        }
        return $extra;
    }

    public function __construct()
    {
        parent::__construct();
    }


    public static function siteSellerControllerItem(Request $request, $seller_alias)
    {
        // Get route
        $route = Route::current();

        // get cache_key
        $params = [
            'seller_alias' => (int)$seller_alias,
        ];
        $cache_key = URL::signedRoute('site.seller', $params);

        $cachetime_price = (int)Setting::get('cachetime.price');
        $cachetime_page = (int)Setting::get('cachetime.page');

        // Load page component
        $data = Cache::remember($cache_key, 900, function () use ($cache_key, $route, $seller_alias) {
            // Load page
            $page = Page::select('id', 'name', 'label', 'title', 'route_uri', 'route_name', 'type', 'page_title', 'meta_keywords',
                'meta_description', 'description', 'css_class', 'status', 'created_at', 'updated_at', '_lft', '_rgt', 'parent_id'
            )->where('route_uri', 'sellers/seller-{seller_alias}')->first();
            if (!$page)
                return null;

            // Load seller
            $seller = Seller::select('id', 'user_id', 'store_name', 'alias', 'manager_name', 'manager_email', 'website', 'tel',
                'pre_tel', 'fax', 'pre_fax', 'address', 'activity_description', 'telegram', 'linkedin', 'instagram', 'status',
                'page_title', 'meta_keywords', 'meta_description', 'lat', 'lon')
                ->with([
                    'user' => function ($query) {
                        $query->select(['id', 'name', 'email', 'mobile', 'city_id', 'mobile_public', 'role_id']);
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
                    'user.activeItTakhfifService' => function ($query) {
                        $query->select('id', 'user_id', 'active');
                    }
                ])
                ->where('alias', $seller_alias)
                ->first();

            if (!$seller)
                return null;

            $city = $seller->user->city;
            $state = $seller->user->city->state;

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

            $last_products = Product::select('id', 'name', 'robots')
                ->whereIn('id', $last_products_ids)
                ->with('images')
                ->get();


            $temp = [];
            foreach ($last_products as $i => $item) {
                $img = isset($item->images[0]) ? $item->images[0] : null;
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
            $page->page_title = $seller->page_title ? $seller->page_title : ($page->page_title ? ($page->page_title . ' ' . $seller->store_name) : $seller->store_name);
            $page->page_title .= ' - ' . __('ITBazar');
            $page->meta_keywords = $seller->meta_keywords ? $seller->meta_keywords : $seller->store_name;
            $page->meta_description = $seller->meta_description ? $seller->meta_description : $seller->store_name;

            // Uses as h1 in page and breadcrumb
            $page->name = $page->label ? $page->label . ' ' . $seller->store_name : $seller->store_name;
            $page->parent->name = $page->parent->label ? $page->parent->label . ' ' . $city->name : $city->name;
            $page->parent->parent->name = $page->parent->parent->label ? $page->parent->parent->label . ' ' . $state->name : $state->name;
            $page->title = $page->title ? $page->title . ' ' . $seller->store_name : $seller->store_name;

            // Load modules
            $route->parameters['state_alias'] = $state->alias;
            $route->parameters['city_alias'] = $city->alias;
            $modules = ModuleHelper::categoizeModulesByPosition($page, $route);

            $analytics = [
                'id' => $seller->id,
                'store_name' => $seller->store_name,
            ];

            $seller->analytics = join('-', $analytics);

            $return = [
                'page' => $page,
                'seller' => $seller,
                'last_products' => $last_products,
                'modules' => $modules,
                'state' => $state,
                'city' => $city,
                'activeMembershipService' => $activeMembershipService,
                'activeBannerService' => $activeBannerService,
                'captcha_form_id' => 'formMessage',
            ];


            // Return
            return $return;
        });

        if (!$data)
            abort(404);

        $auth_user = Auth::user();
        if (!$auth_user || $auth_user->group !== 'admin') {
            if ($data['seller']->status != 'a') {
                abort(404);
            }
        }

        // This needed for filtering only modules for current user and by random
        $data['modules'] = ModuleHelper::filterModules($data['modules']);

        // Canonical
        $data['canonical'] = route('site.seller', ['seller_alias' => (int)$seller_alias]);

        // Amp
        $data['amp'] = route('site.seller.amp', ['seller_alias' => (int)$seller_alias]);

        // Update seller clicks
        Seller::where('id', $data['seller']->id)
            ->update([
                'clicks' => DB::raw('clicks + 1'),
                'updated_at' => DB::raw('updated_at'),
            ]);

        $data['user'] = $auth_user;

        /* TEST *
        if (config('app.debug') === true) {
            dd($data['seller']->logo->url);
        }
        /* TEST */

        //Config::set('no-captcha.secret', Setting::get('recaptcha.secret', null));
        //Config::set('no-captcha.sitekey', Setting::get('recaptcha.sitekey', null));

        return $data;
    }


    /**
     * @param Request $request
     * @param $product_id
     * @return JsonResponse
     */
    public function index(Request $request, $product_id): JsonResponse
    {
        $extra = [];
        $product_id = (int)$product_id;
        $extra['cache_key'] = 'api-product-' . $product_id;
        $extra = $this->getUserDetails($extra);
        $user = auth('sanctum')->user();
        $result = Cache::remember($extra['cache_key'], 900, function () use ($product_id, $extra) {
            $data = [];
            $details = [];
            $product = $data['product'] = Product::select
            ([
                'id',
//                'status',
                'name',
                'title',
                'category_id',
                'brand_id',
                'part_number',
//                'visible',
                'users_score_average',
                'users_score_count',
                'score_1_count',
                'score_2_count',
                'score_3_count',
                'score_4_count',
                'score_5_count',
//                'page_title',
//                'meta_keywords',
//                'meta_description'
            ])->
            with([
                'category' => function ($query) {
                    $query->select(['id', 'name', 'parent_id']);
                },
                'category.parent' => function ($query) {
                    $query->select(['id', 'name', 'parent_id']);
                },
                'category.parent.parent' => function ($query) {
                    $query->select(['id', 'name']);
                },
                'brand' => function ($query) {
                    $query->select(['id', 'name', 'page_title']);
                },
                'images' => function ($query) {
                    $query->select(['id', 'fileable_id', 'fileable_type', 'path', 'alt'])
                        ->take(4);
                },
                'productDescription' => function ($query) {
                    $query->select(['id', 'product_id', 'description']);
                },
            ])->
            where('id', $product_id)->
            first();
            if ($data['product']) {

                $data['pros_and_cons'] = [
                    'pros' => $data['product']->prosAndCons()->where('type', 'pro')->get(),
                    'cons' => $data['product']->prosAndCons()->where('type', 'con')->get()
                ];

                $variable_group = $product->variableGroups()->select('id', 'name')->first();
                if ($variable_group) {
                    $variable_group['variables'] = $variable_group->variables()->select('value', 'color', 'product_id')->get();
                    foreach ($variable_group['variables'] as $key => $variable) {
                        $product = Product::find($variable['product_id']);
                        if ($product) {
                            $variable['image'] = $product['image']['url']['small'] ?? null;
                        }
                        $variable_group['variables'][$key] = $variable;
                    }
                }
                $data['variable_group'] = $variable_group;
                unset($data['variable_group']['pivot']);
                //<== variable group


                $data['images'] = $product['images']->map(function ($image) {
                    return [
                        'alt' => $image->alt,
                        'url' => $image->url['original_webp_2x']
                    ];
                })->toArray();


                unset($product['images']);
                //$details['active_sellers_count'] = $this->getActiveSellersCount(); //yes
                //$details['guaranties_count'] = $this->getGuarantiesCount();//yes
                $data['primary_attributes'] = $data['product']->primaryAttributes();
                $data['attributes'] = array_values($data['product']->newCfields());
                //['articles'] = array_slice($this->getRelatedArticles(null, $product_id), 0, 5);
                $related_products = $this->getRelatedProducts($product_id, true, 10);
                $related_products = $related_products->map(function ($product) {
                    $minPriceOffline = $product->minPriceOffline;
                    $minPriceOnline = $product->minPriceOnline;
                    $amount = null;
                    if ($minPriceOnline) {
                        $amount = $minPriceOnline->amount;
                    } elseif ($minPriceOffline) {
                        $amount = $minPriceOffline->amount;
                    }
                    return [
                        'id' => $product['id'],
                        'name' => $product['name'],
                        'image' => $product['image']['url']['small'] ?? null,
                        'amount' => $amount,
                        'alt' => $product['image']['alt'] ?? null,
                        'sellers_count' => $product['sellers_count'] ?? 0,
                    ];
                });
                $data['products'] = $related_products;
                //$data['posts'] = $this->getRelatedArticles(null, $product_id);
                $data['posts'] = [];
                /*
                $data['guaranties'] = [];
                foreach (Price::select(['id', 'guaranty_id',
                    DB::raw('COUNT(*) AS cnt')])
                             ->with(['guaranty' => function ($query) {
                                 $query->select(['id', 'name']);
                             }])
                             ->where('product_id', $product_id)
                             ->whereNotNull('guaranty_id')
                             ->groupBy('guaranty_id')
                             ->orderBy('cnt', 'desc')
                             ->take(3)
                             ->get() as $price_guaranty) {
                    $data['guaranties'][] = $price_guaranty->guaranty;
                }
                */

                $details['is_favorite'] = false;
                $details['must_announce'] = false;
                $details['bookmarked'] = false;
                $data['product'] = $data['product']->toArray();
                $details['short_description'] = Helper::SplitStringToParts(strip_tags($data['product']['product_description']['description']), 150);
                unset($data['product']['product_description']);
                unset($data['product']['category']['link']);
                unset($data['product']['category']['amp_link']);
                unset($data['product']['category']['price_list_link']);
                unset($data['product']['modified_at']);
                unset($data['product']['seo_rate']);
                unset($data['product']['amp_link']);
                unset($data['product']['link']);
                return [
                    'data' => $data,
                    'details' => $details
                ];
            }
            return null;
        });
        if ($user) {
            $result['details']['is_favorite'] = Favorite::where('user_id', $user->id)->where('product_id', $product_id)->count() > 0;
            $result['details']['must_announce'] = Announce::where('user_id', $user->id)->where('product_id', $product_id)->count() > 0;
            $result['details']['bookmarked'] = UserProductBookmark::where('user_id', $user->id)->where('product_id', $product_id)->count() > 0;
        }
        /************/
        $default_prices = $this->getPrices($product_id, 500);
        //$result['details']['prices_count'] = $default_prices['prices_count'] ?? null;
        $result['details']['min_price'] = $default_prices['min_price'] ?? null;
        //$result['details']['max_price'] = $default_prices['max_price'] ?? null;
        //$result['details']['old'] = $default_prices['old'] ?? null;
        //$result['details']['prices_valid_until'] = $default_prices['prices_valid_until'] ?? null;
        //$result['details']['last_price'] = $default_prices['last_price'] ?? null;
        //$result['details']['role'] = $default_prices['role'] ?? null;
        //$result['details']['related_price'] = $default_prices['related_price'] ?? null;
        $result['data']['online_prices'] = $default_prices['online_prices'] ?? null;
        $result['data']['offline_prices'] = $default_prices['offline_prices'] ?? null;
        //$result['data']['prices_ids'] = $default_prices['prices_ids'] ?? null;
        /************/
        $result['data']['faqs'] = Cache::remember($extra['cache_key'] . '-' . 'faq', 900, function () use ($product_id, $extra) {
            return Faq::select(['question', 'answer'])
                ->where('product_id', $product_id)->orderBy('id', 'asc')
                ->get();
        });
        $result['data']['comments'] = $this->comments($product_id, $request, 'normal', 3);
        $result['details']['comments_count'] = Comment::where('commentable_id', $product_id)->where('commentable_type', 'product')->count();

        // run page-speed-log event just before response
        event(new PageSpeedLogEvent('app-product'));

        return response()->json([
            'data' => $result['data'],
            'details' => $result['details'],
        ]);
    }

    /**
     * @param $product_id
     * @return Application|Factory|View
     */
    public function description($product_id)
    {
        $extra = [];
        $product_id = (int)$product_id;
        $extra['cache_key'] = 'api-product-description' . $product_id;
        $extra = $this->getUserDetails($extra);
        $result = Cache::remember($extra['cache_key'], 900, function () use ($product_id, $extra) {
            return Product::select
            ([
                'id',
            ])->
            with([
                'productDescription' => function ($query) {
                    $query->select(['id', 'product_id', 'description']);
                },
            ])->
            where('id', $product_id)->
            first()->toArray()['product_description']['description'] ?? '';
        });
        $result = preg_replace("/<a.*?>(.*)?<\/a>/im", "$1", $result);
        return view('iframes.productDescription', compact('result'));
    }


    public function posts($product_id): JsonResponse
    {
        $extra = [];
        $product_id = (int)$product_id;
        $extra['cache_key'] = 'api-product-posts' . $product_id;
        $extra = $this->getUserDetails($extra);
        return response()->json([
            'data' =>
                Cache::remember($extra['cache_key'], 900, function () use ($product_id, $extra) {
                    return collect($this->getRelatedArticles(null, $product_id))->map(function ($data) {
                        return [
                            'id' => $data->id,
                            'title' => $data->title,
                            'date' => Jalalian::fromDateTime(Carbon::create($data->date))->format('%d %B %Y'),
                            'image' => str_replace('-88x46', '-243x137', $data->url),
                            'author' => $data->author,
                            'category_id' => $data->category_id,
                            'category_name' => $data->category_name,
                        ];
                    });
                }),
            'details' => [],
        ]);
    }

    /**
     * @param $product_id
     * @param $count
     * @return mixed
     */
    private function getPrices($product_id, $count = null)
    {
        $extra = [];
        $product_id = (int)$product_id;
        $extra['cache_key'] = 'api-product-prices-' . $product_id . $count;
        $extra = $this->getUserDetails($extra);
        return Cache::remember($extra['cache_key'], 900, function () use ($product_id, $extra, $count) {
            $date = Carbon::now();
            $date->subDays(15);
            $date = $date->format('Y-m-d H:i:s');
            $prices_query = function ($date = null) use ($product_id) {
                return Price::select(['api_prices.id', 'api_prices.product_id', 'api_prices.user_id',
                    'api_prices.guaranty_id', 'api_prices.guaranty_duration', 'api_prices.amount',
                    'api_prices.description', 'api_prices.bot_url', 'api_prices.updated_at', 'api_prices.last_updated_by',
                    'api_sb_products.title'])
                    ->with([
                        'user' => function ($query) {
                            $query->select(['id', 'city_id', 'created_at']);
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
                    ->where(function ($query) use ($date) {
                        if ($date) {
                            $query->where('api_prices.updated_at', '>=', $date);
                        }
                    })
                    ->orderBy('api_prices.updated_at', 'desc')
                    ->take(500);
            };
            $old = false;
            if ($prices_query($date)->count()) {
                $prices = $prices_query($date)->get();
            } else {
                $prices = $prices_query()->get();
                $old = true;
            }
            $last_price = null;
            if ($old && !$prices->count()) {
                $temp = PricesSnapshot::select(['min'])
                    ->where('product_id', $product_id)
                    ->orderBy('created_at', 'desc')
                    ->first();
                if ($temp) {
                    $last_price = $temp->min;
                }
            }
            $online_prices = [];
            $offline_prices = [];
            $prices_ids = [];
            $now = Carbon::now();

            foreach ($prices as $price) {
                $user_registered_at = Carbon::parse(Helper::toGregorian($price->user->created_at));
                $temp = [
                    'id' => $price->id,
                    'guaranty' => $price->guaranty ? $price->guaranty->name : '',
                    'guaranty_duration' => $price->guaranty_duration,
                    'amount' => $price->amount,
                    'description' => $price->title ? $price->title : $price->description,
                    'buy_link' => $price->last_updated_by === 'BOT' ? $price->bot_url : $price->user->seller->link,
                    //'bot' => $price->last_updated_by === 'BOT',
                    'updated_at' => $now->diffInMinutes($price->updated_at) < 60 ? 'دقایقی پیش' : $price->updated_at->diffForHumans(),
                    'user_registered_at' => $now->diffInMinutes($user_registered_at) < 60 ? 'دقایقه' : str_replace('پیش', '', $user_registered_at->diffForHumans()),
                    'updated_timestamp' => $price->updated_at->timestamp,
                    'store' => $price->user ? $price->user->seller->store_name : '',
                    'seller_id' => $price->user ? $price->user->seller->id : '',
                    //'store_link' => $price->user ? $price->user->seller->link : '',
                    'city' => $price->user ? $price->user->city->name : '',
                    //'city_link' => $price->user ? $price->user->city->link : '',
                    'verified' => ($price->user && $price->user->seller->identity == 'a') ? 1 : 0,
                ];
                $prices_ids[] = $price->id;

                if ($price->last_updated_by === 'BOT') {
                    $online_prices[] = $temp;
                } else {
                    $offline_prices[] = $temp;
                }
            }
            $min_price = $prices->where('last_updated_by', 'BOT')->min('amount');
            if (!$min_price) {
                $min_price = $prices->min('amount');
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
                $prices_valid_until = $prices_valid_until->addDays(15)->format('Y-m-d');
            }

            /**********************/
            $offline_prices = collect($offline_prices)->sortByDesc('amount')->values();
            $online_prices = collect($online_prices)->sortByDesc('amount')->values();

            $result = [
                'prices_count' => count($offline_prices) + count($online_prices),
                'min_price' => $min_price,
                'max_price' => $max_price,
                'old' => $old,
                'offline_prices' => $count ? $offline_prices->take($count) : $offline_prices,
                'online_prices' => $count ? $online_prices->take($count) : $online_prices,
                'prices_ids' => $prices_ids,
                'prices_valid_until' => $prices_valid_until,
                'last_price' => $last_price,
                'role' => $extra['role'],
                'related_price' => null
            ];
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
            ProcessProductClicksUpdates::dispatchAfterResponse(['product_id' => $product_id, 'price_ids' => $result['prices_ids']]);
            return $result;
        });
    }

    /**
     * @param $product_id
     * @return JsonResponse
     */
    public function prices($product_id): JsonResponse
    {
        return response()->json([
            'data' => $this->getPrices($product_id),
            'details' => [],
        ]);
    }

    /**
     * @param $product_id
     * @param Request $request
     * @param $response_type
     * @param $count
     * @return Application|ResponseFactory|Response|mixed
     */
    public function comments($product_id, Request $request, $response_type = null, $count = null)
    {
        $extra = [];
        $product_id = (int)$product_id;
        $per_page = 5;//$count ? $count : Setting::get('back.perpage', 20);
        $page = (int)$request->input('page', 1);
        $extra['cache_key'] = 'api-product-comments-' . $page . '-' . $per_page . '-' . $product_id;
        $extra = $this->getUserDetails($extra);
        $comments = Cache::remember($extra['cache_key'], 900, function () use ($product_id, $extra, $per_page) {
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
                ->paginate($per_page);
            $avatar = function ($comment) {
                if ($comment->user && !in_array($comment->user->role_id, [2, 3, 4])) {
                    return 'a';
                } else if ($comment->user && $comment->user->seller && $comment->user->seller->logo &&
                    $comment->user->seller->logo->url && $comment->user->seller->logo->url['icon']) {
                    return basename($comment->user->seller->logo->url['icon']);
                } else {
                    return null;
                }
            };
            $name = function ($comment) {
                if ($comment->user && !in_array($comment->user->role_id, [2, 3, 4])) {
                    return 'مدیر سایت';
                } elseif ($comment->user && $comment->user->seller && $comment->user->seller->status === 'a') {
                    return $comment->user->seller->store_name;
                } else {
                    return $comment->user ? $comment->user->name : $comment->name;
                }
            };
            /*
            $link = function ($comment) {
                if ($comment->user && $comment->user->seller && $comment->user->seller->status === 'a') {
                    return $comment->user->seller->link;
                }
                return null;
            };
            */
            $h_date = function ($comment) {
                if ($comment->created_at) {
                    return Jalalian::forge($comment->created_at)->format('%d %B %Y');
                } else {
                    return Jalalian::forge($comment->updated_at)->format('%d %B %Y');
                }
            };
            $session_id = Session::getId();
            $user = auth('sanctum')->user();
            $comments = [];
            foreach ($comment_temps as $comment) {
                $temp = [
                    'id' => $comment->id,
                    'parent_id' => $comment->parent_id,
                    'children' => [],
                    'score' => $comment->score,
                    'name' => $name($comment),
                    'text' => strip_tags($comment->text),
                    'likes' => $comment->likes,
                    'like' => $user ? DB::table('api_comment_likes')
                        ->where('comment_id', $comment->id)
                        ->where('user_id', $user->id)
                        ->count() : 0,
                    'avatar' => $avatar($comment),
                    //'link' => $link($comment),
                    'date' => $h_date($comment),
                    'date_en' => $comment->created_at ? $comment->created_at->format('Y-m-d') : $comment->updated_at->format('Y-m-d'),
                ];
                foreach ($comment->children as $child) {
                    $child_temp = [
                        'id' => $child->id,
                        'parent_id' => $child->parent_id,
                        'children' => [],
                        'name' => $name($child),
                        'text' => $child->text,
                        'likes' => $child->likes,
                        'like' => $user ? DB::table('api_comment_likes')
                            ->where('comment_id', $child->id)
                            ->where('user_id', $user->id)
                            ->count() : 0,
                        'avatar' => $avatar($child),
                        //'link' => $link($child),
                        'date' => $h_date($child),
                    ];
                    foreach ($child->children as $child1) {
                        $child1_temp = [
                            'id' => $child1->id,
                            'parent_id' => $child1->parent_id,
                            'name' => $name($child1),
                            'text' => $child1->text,
                            'likes' => $child1->likes,
                            'like' => $user ? DB::table('api_comment_likes')
                                ->where('comment_id', $child1->id)
                                ->where('user_id', $user->id)
                                ->count() : 0,
                            'avatar' => $avatar($child1),
                            //'link' => $link($child1),
                            'date' => $h_date($child1),
                        ];
                        $child_temp['children'][] = $child1_temp;
                    }
                    $temp['children'][] = $child_temp;
                }
                $comments[] = $temp;
            }
            return [$comments, $comment_temps];
        });
        if (!$response_type) {
            return response([
                'data' => $comments[0],
                'details' => [
                    'total' => $comments[1]->total(),
                    'lastPage' => $comments[1]->lastPage(),
                    'currentPage' => $comments[1]->currentPage(),
                ]
            ]);
        }
        return $comments[0];
    }

    /**
     * @param $product_id
     * @return JsonResponse
     */
    public function snapshots($product_id): JsonResponse
    {
        $extra = [];
        $product_id = (int)$product_id;
        $extra['cache_key'] = 'api-product-snapshots' . $product_id;
        $extra = $this->getUserDetails($extra);
        return response()->json([
            'data' =>
                Cache::remember($extra['cache_key'], 900, function () use ($product_id, $extra) {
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
                    return [
                        'labels' => $prices_snapshot_labels,
                        'min' => $prices_snapshot_mins,
                        'avg' => $prices_snapshot_avgs
                    ];
                }),
            'details' => [],
        ]);
    }
}