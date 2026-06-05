<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\Helper;
use App\Http\Requests\Admin\CommentReplyRequest;
use App\Http\Requests\Admin\CommentRequest;
use App\Http\Controllers\AdminController;
use App\Lib\Traits\GetUserTrait;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Setting;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Class CommentController
 * @package App\Http\Controllers\Admin
 */
class CommentController extends AdminController
{
    protected $model = 'App\Models\Comment';
    use GetUserTrait;

    /**
     * @param Request $request
     * @return View|LengthAwarePaginator
     * @throws AuthorizationException
     */
    public function index(Request $request): LengthAwarePaginator|View
    {
        // Check authorization
        $this->authorize('_list', $this->model);


        if ($request->wantsJson()) {
            list($col, $dir) = explode('|', $request->input('sort', 'id|desc'));
            $q = $request->input('q', null);
            $status = $request->input('status', null);
            $user_id = $request->input('user_id', null);
            $product_id = $request->input('product_id', null);
            $per_page = Setting::get('back.perpage', 20);

            $comments = Comment::select([
                'id', 'user_id', 'parent_id', 'commentable_id', 'commentable_type',
                'score', 'name', 'email', 'website', 'ip', 'text', 'status', 'created_at', 'updated_at', 'likes'
            ])->withCount(['children', 'news'])
                ->with([
                    'user' => function ($query) {
                        $query->select(['id', 'role_id', 'city_id', 'name', 'email', 'mobile']);
                    },
                    'user.role' => function ($query) {
                        $query->select(['id', 'name']);
                    },
                    'user.city' => function ($query) {
                        $query->select(['id', 'name']);
                    },
                    'user.seller' => function ($query) {
                        $query->select(['id', 'store_name']);
                    },
                    'commentable' => function ($query) {
                    },
                    //'commentable.image' => function ($query) {$query->select(['id', 'fileable_id', 'fileable_type', 'path', 'alt', 'title']);}
                ])
                ->where(function ($query) use ($q) {
                    if ($q !== null) {
                        if (stripos($q, 'id:') === 0) {
                            $query->where('id', (int)substr($q, 3));
                        } else {
                            $query
                                ->where('text', 'like', '%' . $q . '%')
                                ->orWhere('ip', 'like', '%' . $q . '%')
                                ->orWhere('email', 'like', '%' . $q . '%')
                                ->orWhere('website', 'like', '%' . $q . '%')
                                ->orWhere('name', 'like', '%' . $q . '%')
                                ->orWhereHas('user', function ($query) use ($q) {
                                    $query
                                        ->where('name', 'like', '%' . $q . '%')
                                        ->orWhere('email', 'like', '%' . $q . '%')
                                        ->orWhere('mobile', 'like', '%' . $q . '%');
                                })
                                ->orWhereHas('children', function ($query) use ($q) {
                                    $query
                                        ->where('text', 'like', '%' . $q . '%')
                                        ->orWhere('ip', 'like', '%' . $q . '%')
                                        ->orWhere('email', 'like', '%' . $q . '%')
                                        ->orWhere('website', 'like', '%' . $q . '%')
                                        ->orWhere('name', 'like', '%' . $q . '%');
                                });
                        }
                    }
                })
                ->where(function ($query) use ($status) {
                    if ($status !== null) {
                        if ($status === 'p') {
                            $query->where('status', $status);
                        } else {
                            $query
                                ->where('status', $status)
                                ->orWhereHas('children', function ($query) use ($status) {
                                    $query->where('status', $status);
                                })
                                ->orWhereHas('children.children', function ($query) use ($status) {
                                    $query->where('status', $status);
                                });
                        }
                    }
                })
                ->where(function ($query) use ($user_id) {
                    if ($user_id !== null) {
                        $query->where('user_id', $user_id);
                    }
                })
                ->where(function ($query) use ($product_id) {
                    if ($product_id !== null) {
                        $query->where('commentable_id', $product_id);
                    }
                })
                ->whereNull('parent_id')
                ->orderBy($col, $dir)
                ->paginate($per_page);

            foreach ($comments as $key => $comment) {
                if ($comment->commentable_type != 'seller') {
                    $commentable_type = [
                        'id' => $comment->commentable->id,
                        'name' => $comment->commentable->name
                    ];
                } else {
                    $commentable_type = [
                        'id' => $comment->commentable->id,
                        'name' => $comment->commentable->user->name
                    ];
                }
                $comments[$key]['commentable'] = $commentable_type;
                //                $comment->createdAtFa();
                $comment->createdAtFaFormat();
            }

            return $comments;
        }

        $allBrands = DB::table('api_brand_category')
            ->select('api_brands.id AS value', 'api_brand_category.category_id', 'api_brands.name AS text')
            ->leftJoin('api_brands', 'api_brands.id', '=', 'api_brand_category.brand_id')
            ->orderBy('api_brands.name', 'asc')
            //->groupBy('api_brands.id')
            ->get();
        $allCategories = Category::select('id AS value', 'name AS text')->whereNull('parent_id')->orderBy('name', 'asc')->get();
        $allSubcategories = Category::select('id AS value', 'name AS text', 'parent_id')->whereNotNull('parent_id')->get();

        return view(
            'admin.comments.index',
            [
                'user' => Auth::user(),
                'allBrands' => $allBrands,
                'allCategories' => $allCategories,
                'allSubcategories' => $allSubcategories,
            ]
        );
    }

    /**
     * @param $id
     * @return JsonResponse|View
     * @throws AuthorizationException
     */
    public function edit($id): JsonResponse|View
    {
        $this->authorize('update', $this->model);

        $request = Request::capture();

        if ($request->wantsJson()) {

            $extraEager = [
                'user' => function ($query) {
                    $query->select(['id', 'role_id', 'name', 'email', 'mobile']);
                },
                'user.role' => function ($query) {
                    $query->select(['id', 'name']);
                },
                'user.seller' => function ($query) {
                    $query
                        ->select(['id', 'user_id', 'alias', 'store_name', 'status', 'website']);
                },
                'user.seller.logo' => function ($query) {
                    $query->select(['id', 'fileable_id', 'fileable_type', 'path']);
                },
            ];

            $fields = [
                'id', 'user_id', 'parent_id', 'name', 'email', 'website', 'ip', 'text',
                'created_at', 'updated_at', 'likes', 'status', 'commentable_id', 'commentable_type', 'score'
            ];

            $primitive_comment = Comment::find($id);

            $comment = Comment::select($fields)->with([
                    'commentable' => function ($query) use ($primitive_comment) {
                        if ($primitive_comment->commentable_type === 'seller') {
                            $query->select([
                                'id',
                                'user_id',
                                'users_score_average',
                                'users_score_count',
                                'score_1_count',
                                'score_2_count',
                                'score_3_count',
                                'score_4_count',
                                'score_5_count',
                                'store_name'
                            ]);
                            $query->with(['user' => function ($query) {
                                $query->select(['id', 'name']);
                            }, 'logo']);
                        } else {
                            $query->select([
                                'name',
                                'title',
                                'id',
                                'users_score_average',
                                'users_score_count',
                                'score_1_count',
                                'score_2_count',
                                'score_3_count',
                                'score_4_count',
                                'score_5_count'
                            ]);
                            $query->with('image');
                        }
                    },
                    //                'commentable.image' => function ($query) {
                    //                   // $query->select(['id', 'fileable_id', 'fileable_type', 'path', 'alt', 'title']);
                    //                },
                ])->with($extraEager)->with([
                    'children' => function ($query) use ($extraEager, $fields) {
                        $query->select($fields)->with($extraEager)->orderBY('likes', 'desc')->orderBY('created_at', 'desc');
                    },
                    'children.children' => function ($query) use ($extraEager, $fields) {
                        $query->select($fields)->with($extraEager)->orderBY('likes', 'desc')->orderBY('created_at', 'desc');
                    },
                ])->where('id', $id)->first();
            return response()->json([
                'comment' => $comment,
            ], 200);
        }

        $data = [
            'comment_id' => $id,
            'user' => $this->getCurrentUser(),
        ];

        return view('admin.comments.edit', $data);
    }

    /**
     * @param $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function destroy($id): JsonResponse
    {
        // Check authorization
        $this->authorize('delete', $this->model);

        try {
            $comment = Comment::findOrFail($id);
            $product = $comment->commentable;
            $comment->delete();
            Helper::updateProductScores($product);
        } catch (\Exception $e) {
            return response()->json(['message' => 'دیدگاهی که روی آن پاسخ ارسال شده را نمی توان حذف کرد!'], 500);
        }

        return response()->json([], 200);
    }

    /**
     * @param $id
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function publish($id, Request $request): JsonResponse
    {
        // Check authorization
        $this->authorize('status', $this->model);

        $comment = Comment::findOrFail($id);
        $comment->timestamps = false;
        $comment->status = 'p';
        $comment->save();

        return response()->json(['message' => 'دیدگاه مورد نظر با موفقیت منتشر شد.'], 200);
    }

    /**
     * @param $id
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function unpublish($id, Request $request): JsonResponse
    {
        // Check authorization
        $this->authorize('status', $this->model);

        $comment = Comment::findOrFail($id);
        $comment->timestamps = false;
        $comment->status = 'u';
        $comment->save();

        return response()->json(['message' => 'دیدگاه مورد نظر با موفقیت از انتشار خارج شد.'], 200);
    }

    /**
     * @param $id
     * @param CommentReplyRequest $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function reply($id, CommentReplyRequest $request): JsonResponse
    {
        // Check authorization
        $this->authorize('create', $this->model);

        // Get request data
        $data = $request->only('text', 'created_at_fa');

        // status
        $data['status'] = 'u';
        $current_user = $this->getCurrentUser();
        if ($current_user->can('status', $this->model)) {
            $data['status'] = 'p';
        }

        // get comment
        $comment = Comment::findOrFail($id);

        $s = ['&nbsp;', '&zwnj;', '&rlm;'];
        $r = [' ', ' ', ' '];
        $data['text'] = str_replace($s, $r, strip_tags($data['text']));

        // create comment
        Comment::create([
            'user_id' => $current_user->id,
            'parent_id' => $comment->id,
            'commentable_id' => $comment->commentable_id,
            'commentable_type' => $comment->commentable_type,
            'ip' => $request->getClientIp(),
            'text' => $data['text'],
            'status' => $data['status'],
            'created_at' => $data['created_at_fa'],
        ]);

        return response()->json(['message' => 'پاسخ شما با موفقیت ذخیره شد.'], 200);
    }

    /**
     * @param $id
     * @param CommentRequest $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function update($id, CommentRequest $request): JsonResponse
    {
        // Check authorization
        $this->authorize('update', 'App\Comment');

        // Get request data
        $data = $request->only('name', 'email', 'website', 'text', 'created_at_fa', 'score', 'likes');

        // get comment
        $comment = Comment::findOrFail($id);

        if ($comment->user_id) {
            unset($data['name']);
            unset($data['email']);
        }

        if ($comment->parent_id) {
            unset($data['score']);
        }

        $data['created_at'] = Helper::toGregorian($data['created_at_fa']);
        unset($data['created_at_fa']);

        $s = ['&nbsp;', '&zwnj;', '&rlm;'];
        $r = [' ', ' ', ' '];
        $data['text'] = str_replace($s, $r, strip_tags($data['text']));

        $comment->update($data);

        // Update product score
        $product = $comment->commentable;
        Helper::updateProductScores($product);

        return response()->json(['message' => 'دیدگاه با موفقیت ذخیره شد.'], 200);
    }
}
