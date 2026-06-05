<?php

namespace App\Http\Controllers;


use App\Models\Comment;
use App\Helpers\Helper;
use App\Http\Requests\Guest\CommentRequest;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Morilog\Jalali\Jalalian;

/**
 * Class CommentController
 * @package App\Http\Controllers
 */
class CommentController extends Controller
{
    /**
     * @param CommentRequest $request
     * @return JsonResponse
     */
    public function store(CommentRequest $request): JsonResponse
    {
        // Get request data
        $data = $request->only('name1', 'email', 'website', 'text', 'commentable_id', 'commentable_type', 'score',
            'parent_id');
        $data['name'] = $data['name1'];
        unset($data['name1']);
        // strip html tags
        foreach ($data as $i => &$item) {
            $item = strip_tags($item);
        }

        // get user
        $user = Auth::user();

        // check commentable_id
        $data['commentable_id'] = (int)$data['commentable_id'];


        // check commentable_type
        if ($data['commentable_type'] === 'product') {
            $product = Product::findOrFail($data['commentable_id']);
        } else {
            return response()->json([], 500);
        }
       
        $data['parent_id'] = (int) $data['parent_id'];
        $data['score'] = (int) $data['score'];

        // check score
        if (!$data['parent_id']) {
            unset($data['parent_id']);
            $validatedData = $request->validate([
                'score' => 'required|numeric|min:1,max:5',
            ]);
        } else {
            if (isset($data['score'])) {
                unset($data['score']);
            }
        }
  

        // each ip could comment on a product only one time daily
        $ip = $request->getClientIp();
        $last_date_comment = Carbon::now();
        $last_date_comment->subMinutes(2);
        $last_date_comment = $last_date_comment->format('Y-m-d H:i:s');

        if ($user) {
            $cnt = Comment::where('user_id', $user->id)
                ->where('commentable_type', 'product')
                ->where('commentable_id', $product->id)
                ->where('created_at', '>=', $last_date_comment)
                ->count();
        } else {
            $cnt = Comment::where('ip', $ip)
                ->where('commentable_type', 'product')
                ->where('commentable_id', $product->id)
                ->where('created_at', '>=', $last_date_comment)
                ->count();
        }
        if ($cnt) {
            return response()->json(['message' => 'شما دیدگاهتان را برای این کالا ارسال کرده اید. برای ارسال مجدد لطفا کمی صبر کنید!'], 500);
        }

        unset($data['commentable_type']);
        unset($data['commentable_id']);

        // set ip
        $data['ip'] = $ip;

        // check name, email, website
        if ($user) {
            $data['user_id'] = $user->id;
            $data['name'] = $user->name;
            $data['email'] = $user->email;

            if ($user->seller && $user->seller->website) {
                $data['website'] = $user->seller->website;
            }
        }

        // Store

        $data['text'] = Helper::trimString($data['text']);

        //$data['created_at'] = Carbon::now();
        $product->comments()->create($data);

        // Update product score
        Helper::updateProductScores($product);

        return response()->json(['message' => 'دیدگاه شما با موفقیت ارسال و پس از بررسی توسط ادمین نمایش داده خواهد شد!'], 201);
    }

    /**
     * @param $id
     * @param Request $request
     * @return JsonResponse
     */
    public function like($id, Request $request): JsonResponse
    {
        $session_id = Session::getId();
        if ($id == 1){
            $id = $request->comment_id;
        }
        $comment = Comment::findOrFail($id);
        $like = DB::table('api_comment_likes')
            ->where('comment_id', $id)
            ->where('session', $session_id)->first();

        if (!$like) {
            DB::table('api_comment_likes')->insert([
                'comment_id' => $id,
                'session' => $session_id,
                'date' => now()->timestamp,
            ]);
            $comment->likes++;
        }else{
            DB::table('api_comment_likes')->where('id',$like->id)->delete();
            $comment->likes--;
        }
        $comment->timestamps = false;
        $comment->save();
        return response()->json([], 200);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function getTemp(Request $request): JsonResponse
    {
        $user = auth()->user();
        return response()->json([view('site.product.amp.comment-form',[
            'user' => $user,
            'parent_id'=>$request->parent_id,
            'title' => 'دیدگاه خود را برای ما ارسال فرمایید',
            'product_id' => $request->product_id
        ])],200);
    }

    public function index($id)
    {
        $product_id = $id;
        $comment_temps = Comment::select(['id', 'user_id', 'score', 'name', 'text', 'created_at', 'likes', 'updated_at'])->where('commentable_type', 'product')->where('commentable_id', $product_id)->whereNull('parent_id')->where('status', 'p')->with([
                'children' => function ($query) {
                    $query->select(['id', 'user_id', 'parent_id', 'name', 'text', 'created_at', 'likes'])->with([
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
                        ])->where('status', 'p')->orderBY('likes', 'desc')->orderBY('created_at', 'desc');
                },
                'children.children' => function ($query) {
                    $query->select(['id', 'user_id', 'parent_id', 'name', 'text', 'created_at', 'likes'])->with([
                            'user' => function ($query) {
                                $query->select(['id', 'role_id', 'name']);
                            },
                            'user.seller' => function ($query) {
                                $query->select(['id', 'user_id', 'alias', 'store_name', 'status']);
                            },
                            'user.seller.logo' => function ($query) {
                                $query->select(['id', 'fileable_id', 'fileable_type', 'path']);
                            }
                        ])->where('status', 'p')->orderBY('likes', 'desc')->orderBY('created_at', 'desc');
                },
                'user' => function ($query) {
                    $query->select(['id', 'role_id', 'name']);
                },
                'user.seller' => function ($query) {
                    $query->select(['id', 'user_id', 'alias', 'store_name', 'status']);
                },
                'user.seller.logo' => function ($query) {
                    $query->select(['id', 'fileable_id', 'fileable_type', 'path']);
                }
            ])->orderBY('likes', 'desc')->orderBY('created_at', 'desc')->take(500)->get();
        $avatar = function ($comment) {
            if ($comment->user && !in_array($comment->user->role_id, [2, 3, 4])) {
                // admin
                return 'a';
            } else if (
                $comment->user && $comment->user->seller && $comment->user->seller->logo &&
                $comment->user->seller->logo->url && $comment->user->seller->logo->url['icon']
            ) {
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
        return response($comments);
    }
}
