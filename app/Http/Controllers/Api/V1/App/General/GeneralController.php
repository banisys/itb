<?php

namespace App\Http\Controllers\Api\V1\App\General;

use App\Events\PageSpeedLogEvent;
use App\Helpers\Helper;
use App\Models\Category;
use App\Http\Controllers\Controller;
use App\Models\ItTakhfifBanner;
use App\Lib\Traits\CacheClearTrait;
use App\Lib\Traits\GetItTakhfifBannersTrait;
use App\Lib\Traits\GetPageTrait;
use App\Lib\Traits\GetWidgetTrait;
use App\Lib\Traits\SearchTrait;
use App\Models\Product;
use App\Models\SliderService;
use Carbon\Carbon;
use Elastic\Elasticsearch\Client;
use Elastic\Elasticsearch\Exception\ClientResponseException;
use Elastic\Elasticsearch\Exception\ServerResponseException;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\Routing\ResponseFactory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;


class GeneralController extends Controller
{
    private int $cache_seconds = 3600; // 1 hours (in seconds)

    use GetItTakhfifBannersTrait;
    use GetPageTrait;
    use CacheClearTrait;
    use SearchTrait;
    use GetWidgetTrait;

    /**
     * @param Request $request
     * @return Application|ResponseFactory|Response
     */
    public function itDiscounts(Request $request)
    {
        //4 => category
        //1 => home page
        $category_id = $request->category_id;
        $page_id = $request->page_id;
        $cache_key = 'it-discounts:' . $page_id . $category_id;
        $this->checkCacheState($cache_key);
        $result = Cache::remember($cache_key, 900, function () use ($page_id, $category_id) {
            $query = function () {
                return ItTakhfifBanner::select(['id', 'title', 'price', 'price_with_discount', 'it_takhfif_service_id',
                    'start_at', 'end_at', 'active', 'in_stock', 'link_owner', 'link_image', 'link_title'])
                    ->with([
                        'image' => function ($query) {
                            $query->select(['id', 'fileable_id', 'fileable_type', 'path', 'type']);
                        },
                        'service' => function ($query) {
                            $query->select(['id', 'user_id']);
                        },
                        'service.user' => function ($query) {
                            $query->select(['id']);
                        },
                        'service.user.seller' => function ($query) {
                            $query->select(['id', 'user_id', 'store_name']);
                        },
                    ])
                    ->where('active', 1);
            };
            $temp_1 = $query()->whereHas('pages', function ($query) use ($page_id) {
                $query->where('id', $page_id);
            })->get();
            $ids = array_map(function ($t) {
                return $t['id'];
            }, $temp_1->toArray());
            $temp_2 = new Collection();
            if ($category_id) {
                $temp_2 = $query()->whereHas('categories', function ($query) use ($category_id) {
                    $query->where('id', $category_id);
                })
                    ->whereNotIn('id', $ids)
                    ->get();
            }
            $temps = $temp_1->merge($temp_2);
            $result = [];
            foreach ($temps as $temp) {
                $temp->durationSeconds();
                $temp->endAtSeconds();
                $temp->analytics();
                $temp_arr = [
                    'in_stock' => $temp->in_stock,
                    'start_at_fa' => $temp->start_at_fa,
                    'end_at_fa' => $temp->end_at_fa,
                    'end_at_seconds' => $temp->end_at_seconds,
                    'remain_days' => 0,
                    'remain_hours' => 0,
                    'remain_minutes' => 0,
                    'link_owner' => $temp->link_owner,
                    'link_image' => $temp->link_image,
                    'link_title' => $temp->link_title,
                    'price' => $temp->price,
                    'price_with_discount' => $temp->price_with_discount,
                    'title' => $temp->title,
                    'alt' => $temp->title,
                    'image' => $temp->image ? $temp->image->url : null,
                    'store_name' => $temp->service->user ? $temp->service->user->seller->store_name : null,
                    'seller_id' => $temp->service->user ? $temp->service->user->seller->id : null,
                    'duration_seconds' => $temp->duration_seconds,
                    'discount_percent' => $temp->price > 0 ? round((($temp->price - $temp->price_with_discount) / $temp->price) * 100) : 0,
                    'time_percent' => 0,
                    'analytics' => $temp->analytics,
                    'remain_time' => '',
                ];
                $result[] = $temp_arr;
            }
            return $result;
        });
        shuffle($result);
        return response([
            'data' => $result,
            'details' => []
        ], 200);
    }

    //<=========== products-carousel

    /**
     * @param Request $request
     * @return array|Application|ResponseFactory|Response
     */
    private function popularProducts(Request $request)
    {
        $position = $request->input('position', 1);
        $type = $request->input('type', 'pinned');
        if (!in_array($type, ['pinned', 'unpinned'])) {
            return response(['message' => ''], 403);
        }
        $data = $this->getPopularProducts('app', $type, $position);
        return [
            'data' => $data[$type],
            'details' => [
                'more_count' => 0,
            ],
        ];
    }

    /**
     * @return mixed
     */
    private function sellingProducts()
    {
        $cache_key = 'product-selling';
        $this->checkCacheState($cache_key);
        return Cache::remember($cache_key, 900, function () use ($cache_key) {
            $related_table = 'api_products';
            $products = Product::query();
            return [
                'data' =>
                    $this->preparationProductQuery($products)->
                    orderBy($related_table . '.clicks', 'desc')->
                    take(5)->
                    get(),
                'details' => [],
            ];
        });
    }

    /**
     * @return mixed
     */
    private function newProducts()
    {
        $cache_key = 'product-new';
        $this->checkCacheState($cache_key);
        return Cache::remember($cache_key, 900, function () use ($cache_key) {
            $related_table = 'api_products';
            $products = Product::query();
            return [
                'data' =>
                    $this->preparationProductsQuery($products)->
                    orderBy($related_table . '.id', 'desc')->
                    take(5)->
                    get(),
                'details' => [],
            ];
        });
    }

    /**
     * @param Request $request
     * @param $type
     * @return Application|ResponseFactory|Response
     */
    public function productsCarousel(Request $request, $type): Response|Application|ResponseFactory
    {
        $result = [
            'data' => [],
            'details' => [
                'more_count' => 0,
            ],
        ];

        if ($type == 'popular') {
            $result = $this->popularProducts($request);

            foreach ($result['data'] as $col) {
                foreach ($col['products'] as $product) {
                    $product->checkHidden();

                    if ($image = $product->image) {
                        $image->checkHidden();
                    }
                }
            }

            $result = json_decode(json_encode($result), true);

            foreach ($result['data'] as &$col) {
                foreach ($col['products'] as &$product) {
                    if (isset($product['image'])) {
                        $product['image']['url'] = [
                            'tiny_2x' => $product['image']['url']['tiny_2x'] ?? null,
                        ];
                    }
                }
            }
        }

        if ($type == 'selling') {
            $result = $this->sellingProducts();
        }

        if ($type == 'new') {
            $result = $this->newProducts();
        }

        // run page-speed-log event just before rendering view
        event(new PageSpeedLogEvent('app-products-carousel'));


        return response($result, 200);
    }

    //<=========== categories

    /**
     * @param Request $request
     * @return Application|ResponseFactory|\Illuminate\Foundation\Application|Response
     */
    public function categories(Request $request): \Illuminate\Foundation\Application|Response|Application|ResponseFactory
    {
        $cache_key = 'api-categories-' . $request->type;
        $this->checkCacheState($cache_key);

        $data = Cache::remember($cache_key, 900, function () use ($cache_key, $request) {
            if ($request->type === 'posts') {
                $categories = DB::table('term_taxonomy')
                    ->where('taxonomy', 'category')
                    ->join('terms', 'terms.term_id', '=', 'term_taxonomy.term_id')
                    ->select('name', 'terms.term_id AS id')
                    ->orderBy('name', 'asc')
                    ->get();
            } else {
                $categories = Category::select(['id', 'name', 'icon', 'parent_id', '_lft', '_rgt'])
                    ->where('status', 'p')
                    ->orderBy('ordering', 'asc')
                    ->get()
                    ->toTree();

                $hidden_filed = ['amp_link', 'price_list_link', '_rgt', '_lft', 'parent_id'];

                foreach ($categories as $category) {
                    $category->setHidden($hidden_filed);
                    foreach ($category->children as $child) {
                        $child->setHidden($hidden_filed);
                        foreach ($category->children as $child1) {
                            $child1->setHidden($hidden_filed);
                        }
                    }
                }
            }
            return [
                'categories' => $categories
            ];
        });

        return response(['data' => $data, 'details' => []], 200);
    }

    private function getCat($object)
    {
        $keys = ['_lft', '_rgt', 'parent_id', 'price_list_link', 'amp_link'];
        foreach ($keys as $key) {
            if (isset($object[$key])) {
                unset($object[$key]);
            }
        }
        return $object;
    }

    //<=========== brands

    /**
     * @return Application|ResponseFactory|Response
     */
    public function brands()
    {
        $cache_key = 'api-brands';
        $this->checkCacheState($cache_key);
        return response(
            [
                'data' =>
                    Cache::remember($cache_key, 900, function () use ($cache_key) {
                        return [
                            'brands' => Category::select('id', 'name', 'icon', 'parent_id', '_lft', '_rgt')->get()->toTree()
                        ];
                    }),
                'details' => [],
            ]
            , 200);
    }

    //<=========== search

    /**
     * @param Request $request
     * @return Application|ResponseFactory|\Illuminate\Foundation\Application|Response
     * @throws ClientResponseException
     * @throws ServerResponseException
     * January 13, 2024
     */
    public function products(Request $request)
    {
        $products = $this->getProducts($request)['products'];

        // run page-speed-log event just before return data
        event(new PageSpeedLogEvent('app-search-products'));

        return response(
            [
                'data' => collect($products['data'])->map(function ($product) {
                    return [
                        'id' => $product['id'],
                        'name' => $product['name'],
                        'amount' => $product['amount'],
                        'image' => $product['image']['url']['small'] ?? null,
                        'bookmarked' => $product['bookmarked'],
                        'sellers_count' => count($product['user_ids']),
                        'users_score_average' => $product['users_score_average'],
                        'last_update' => $product['last_update'],
                        'category_id' => $product['category_id'],
                    ];
                }),
                'details' => [
                    'total' => $products['total'],
                    'lastPage' => $products['last_page'],
                    'currentPage' => $products['current_page'],
                ],
            ], 200);
    }

    //<=========== filters

    /**
     * @param Request $request
     * @return Application|ResponseFactory|\Illuminate\Foundation\Application|Response
     * @throws ClientResponseException
     * @throws ServerResponseException
     * January 13, 2024
     */
    public function filters(Request $request)
    {
        $filters = $this->getFilters($request);

        // run page-speed-log event just before return data
        event(new PageSpeedLogEvent('app-search-filters'));

        return response(
            [
                'data' => $filters,
                'details' => [],
            ], 200);
    }

    //<=========== shortcuts

    /**
     * @return JsonResponse
     */
    public function shortcuts(): JsonResponse
    {
        $cache_key = 'shortcuts';
        return response()->json([
            'data' =>
                Cache::remember($cache_key, 900, function () use ($cache_key) {
                    return $this->getImageShortcutsCategoryBrand();
                }),
            'details' => [],
        ]);
    }

    //<=========== sliders

    /**
     * @return JsonResponse
     */
    public function sliders(): JsonResponse
    {
        $cache_key = 'slider';
        return response()->json([
            'data' =>
                Cache::remember($cache_key, 900, function () use ($cache_key) {
                    $now = Carbon::now();
                    $sliders = SliderService::where('start_at', '<=', $now)->select('content')->where('end_at', '>=', $now)->get();
                    foreach ($sliders as $slider) {
                        $slider['content'] = json_encode(array_merge($slider->content, ['direction' => URL::to('/') . '/storage/']));
                    }
                    return $sliders;
                }),
            'details' => [],
        ]);
    }

    //<=========== compare

    public function compare(Request $request): JsonResponse
    {
        $id = $request->product_id;
        $product = Product::where('status', 'p')->findOrFail($id);

        $cache_key = 'compare-' . $id;
        return response()->json([
            'data' =>
                Cache::remember($cache_key, 900, function () use ($product) {
                    return $product->newCfields();
                }),
            'details' => [],
        ]);
    }
}
