<?php

namespace App\Http\Controllers\Api\V1\App\General;

use App\Helpers\Helper;
use App\Models\Category;
use App\Models\Comment;
use App\Http\Controllers\SiteController;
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
use App\Models\Product;
use App\Models\Seller;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\Routing\ResponseFactory;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Morilog\Jalali\Jalalian;

class SellerController extends SiteController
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

    public function __construct()
    {
        parent::__construct();
    }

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

    public function seller($seller_id, Request $request)
    {
//        $route = Route::current();
        //$data = Cache::remember($cache_key, $cachetime_page, function () use ($cache_key, $route, $seller_alias) {});
        $seller = Seller::select
        (
            'users_score_average',
            'users_score_count',
            'score_1_count',
            'score_2_count',
            'score_3_count',
            'score_4_count',
            'score_5_count',
            'id',
            'user_id',
            'store_name',
            'manager_name',
            'manager_email',
            'website',
            'tel',
            'pre_tel',
            'fax',
            'pre_fax',
            'address',
            'activity_description',
            'telegram',
            'linkedin',
            'instagram',
            'status',
            'lat',
            'lon'
        )->
        with([
            'user' => function ($query) {
                $query->select([
                    'id',
                    'name',
                    'email',
                    'mobile',
                    'city_id',
                    'mobile_public',
                    'role_id',
                    'created_at'
                ]);
            },
            'user.city' => function ($query) {
                $query->select('id', 'name', 'alias', 'state_id');
            },
            'user.city.state' => function ($query) {
                $query->select('id', 'name', 'alias');
            },
            'logo' => function ($query) {
                //$query->select('id', 'user_id', 'active');
            }
        ])->
        where('id', $seller_id)->
        first();
        if (!$seller || $seller->status != 'a') {
            abort(404);
        }

        Seller::where('id', $seller->id)->
        update
        ([
            'clicks' => DB::raw('clicks + 1'),
            'updated_at' => DB::raw('updated_at'),
        ]);


        $category_ids = Product::whereHas('prices', function ($query) use ($seller) {
            $query->where('user_id', $seller->user_id);
        })->
        groupBy('category_id')->
        pluck('category_id')->
        toArray();
        $categories = collect(Category::whereIn('id', $category_ids)->select('id', 'name', 'ordering')->orderBy('ordering', 'desc')->get()->toArray())->map(function ($item) {
            return [
                "id" => $item['id'],
                "name" => $item['name']
            ];
        });
        $user_registered_at = Carbon::parse(Helper::toGregorian($seller->user->created_at));
        $now = Carbon::now();
        return response([
            'data' => [
                'id' => $seller->id,
                'city' => $seller->user->city->name ?? null,
                'user_registered_at' => $now->diffInMinutes($user_registered_at) < 60 ? 'دقایقه' : str_replace('پیش', '', $user_registered_at->diffForHumans()),
                'name' => $seller->store_name,
                'logo' => $seller->logo->url['small'] ?? '',
                'categories' => $categories->all(),
                'cats' => [],
                'tels' => $seller->tels(),
                'rating' => [
                    'users_score_average' => $seller->store_name,
                    'users_score_count' => $seller->store_name,
                    'score_1_count' => $seller->score_1_count,
                    'score_2_count' => $seller->score_2_count,
                    'score_3_count' => $seller->score_3_count,
                    'score_4_count' => $seller->score_4_count,
                    'score_5_count' => $seller->score_5_count,
                ],
                'responsible_name' => $seller->user->name,
                'responsible_email' => $seller->user->email,
                'responsible_mobile' => $seller->mobile_public ? $seller->user->mobile : null,
                'responsible_state' => $seller->user->city->state->name,
                'responsible_city' => $seller->user->city->name,
                'manager_name' => $seller->manager_name,
                'manager_email' => $seller->manager_email,
                'website' => $seller->website,
                'tel' => $seller->tel,
                'pre_tel' => $seller->pre_tel,
                'fax' => $seller->fax,
                'pre_fax' => $seller->pre_fax,
                'address' => $seller->address,
                'activity_description' => $seller->activity_description,
                'telegram' => $seller->telegram,
                'linkedin' => $seller->linkedin,
                'instagram' => $seller->instagram,
                'lat' => $seller->lat,
                'lon' => $seller->lon,
                'comments' => $this->comments($seller_id, $request, 'normal', 3),
            ],
            'details' => []
        ]);
    }

    public function products($seller_id)
    {

        $seller = Seller::findOrFail($seller_id);
        $date = now();
        $date->subDays(15)->format('Y-m-d H:i:s');

        $prices = $seller->user->prices()->
        where('api_prices.updated_at', '>=', $date)->
        where('status', 'p')->
        with(['product' => function ($q) {
            $q->
            with(['images','pricesAll'])->
            where('status', 'p')->
            select(
                'id',
                'category_id',
                'brand_id',
                'name',
                'title',
                'users_score_average'
            );
        }])->
        select('product_id', 'amount', 'last_updated_by', 'updated_at')->
        orderBy('updated_at', 'desc')->
        paginate(24);
        $user = auth('sanctum')->user();
        $now = Carbon::now();
        return response([
            'data' => collect($prices->items())->map(function ($price) use ($user, $now) {
                return [
                    'id' => isset($price['product']) ? $price['product']['id'] : null,
                    'user_amount' => $price['amount'],
                    'name' => isset($price['product']) ? $price['product']['name']: null,
                    'amount' => $price['amount'],
                    'image' => $price['product']['image']['url']['small'] ?? null,
                    'bookmarked' => $user && isset($price['product']) ? $user->bookmarkedProducts()->where('id', $price['product']['id'])->exists() : null,
                    'sellers_count' => isset($price['product']) ? $price['product']['pricesAll']->count() : 0,
                    'category_id' => $price['category_id'],
                    'users_score_average' => isset($price['product']) ? $price['product']['users_score_average'] : null,
                    'last_update' => $price ? $now->diffInMinutes($price->updated_at) < 60 ? 'دقایقی پیش' : $price->updated_at->diffForHumans() : 'قیمتی یافت نشد!',
                ];
            }),
            'details' => [
                'total' => $prices->total(),
                'lastPage' => $prices->lastPage(),
                'currentPage' => $prices->currentPage(),
            ],
        ]);
    }

    /**
     * @param $seller_id
     * @param Request $request
     * @param $response_type
     * @param $count
     * @return Application|ResponseFactory|Response|mixed
     */
    public function comments($seller_id, Request $request, $response_type = null, $count = null)
    {
        $extra = [];
        $seller_id = (int)$seller_id;
        $per_page = $count ? $count : Setting::get('back.perpage', 20);
        $page = (int)$request->input('page', 1);
        $extra['cache_key'] = 'api-selller-comments-' . $page . '-' . $per_page . '-' . $seller_id;
        $extra = $this->getUserDetails($extra);
        $comments = Cache::remember($extra['cache_key'], 900, function () use ($seller_id, $extra, $per_page) {
            $comment_temps = Comment::select(['id', 'user_id', 'score', 'name', 'text', 'created_at', 'likes', 'updated_at'])->
            where('commentable_type', 'seller')->
            where('commentable_id', $seller_id)->
            whereNull('parent_id')->
            where('status', 'p')->
            with
            (
                [
                    'children' => function ($query) {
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
                    'user' => function ($query) {
                        $query->
                        select(['id', 'role_id', 'name']);
                    },
                    'user.seller' => function ($query) {
                        $query
                            ->select(['id', 'user_id', 'alias', 'store_name', 'status']);
                    },
                    'user.seller.logo' => function ($query) {
                        $query->select(['id', 'fileable_id', 'fileable_type', 'path']);
                    }
                ])->
            orderBY('likes', 'desc')->
            orderBY('created_at', 'desc')->
            paginate($per_page);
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
                    'parent_id' => $comment->parent_id,
                    'children' => [],
                    'score' => $comment->score,
                    'name' => $name($comment),
                    'text' => strip_tags($comment->text),
                    'likes' => $comment->likes,
                    'like' => DB::table('api_comment_likes')->
                    where('comment_id', $comment->id)->
                    where('session', $session_id)->
                    count(),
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
                        'like' => DB::table('api_comment_likes')->
                        where('comment_id', $child->id)->
                        where('session', $session_id)->
                        count(),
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
                            'like' => DB::table('api_comment_likes')->
                            where('comment_id', $child1->id)->
                            where('session', $session_id)->
                            count(),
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
}