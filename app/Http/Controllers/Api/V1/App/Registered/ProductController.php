<?php

namespace App\Http\Controllers\Api\V1\App\Registered;

use App\Models\Comment;
use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\Price;
use App\Models\Product;
use App\Rules\XSS;
use App\Models\UserReport;
use Carbon\Carbon;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\Routing\ResponseFactory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    public function bookmark(Request $request)
    {
        $product_id = $request->product_id;
        $user = Auth::user();
        $product = Product::findOrFail($product_id);
        if (!$product->bookmarkedUsers()->where('user_id', $user->id)->exists()) {
            $product->bookmarkedUsers()->sync($user);
            return response(['bookmark' => true], 200);
        } else {
            $product->bookmarkedUsers()->detach($user);
            return response(['bookmark' => false], 200);
        }
    }

    /**
     * @return Application|ResponseFactory|Response
     */
    public function bookmarked()
    {
        $user = Auth::user();
        $products = $user->bookmarkedProducts()->
        with
        ([
            'image' => function ($q) {
                $q->select('id', 'fileable_id', 'fileable_type', 'path');
            }
        ])->
        paginate(24)->
        toArray();
        $data = collect($products['data']);
        $now = Carbon::now();
        $subset = $data->map(function ($d) use ($now) {
            $product = Product::find($d['id']);
            $amount = $product->minRealPrice();
            $price = $product->prices()->where('amount', $amount)->orderBy('id', 'desc')->first();
            return [
                'id' => $d['id'],
                'name' => $d['name'],
                'image' => $d['image']['url']['small'],
                'amount' => $amount,
                'sellers_count' => $product->pricesAll()->count(),
                'users_score_average' => $product->users_score_average,
                'last_update' => $price ? $now->diffInMinutes($price->updated_at) < 60 ? 'دقایقی پیش' : $price->updated_at->diffForHumans() : 'قیمتی یافت نشد!',
                'category_id' => $product['category_id'],
                'bookmarked' => true
            ];
        });
        return response(
            [
                'data' => $subset,
                'details' => [
                    'total' => $products['total'],
                    'lastPage' => $products['last_page'],
                    'currentPage' => $products['current_page'],
                ],
            ], 200
        );
    }
    /**
     * @param $id
     * @param Request $request
     * @return JsonResponse
     */
    public function likeComment($id, Request $request): JsonResponse
    {
        $session_id = Session::getId();
        if ($id == 1){
            $id = $request->comment_id;
        }
        $comment = Comment::findOrFail($id);
        $like = DB::table('api_comment_likes')
            ->where('comment_id', $id)
            ->where('user_id',Auth::user()->id)
            ->first();

        if (!$like) {
            DB::table('api_comment_likes')->insert([
                'comment_id' => $id,
                'session' => $session_id,
                'date' => now()->timestamp,
                'user_id' => Auth::user()->id
            ]);
            $comment->likes++;
            $message = 'ثبت';
        }else{
            DB::table('api_comment_likes')
                ->where('id',$like->id)
                ->where('user_id',Auth::user()->id)
                ->delete();
            $comment->likes--;
            $message = 'حذف';
        }
        $comment->timestamps = false;
        $comment->save();

        return response()->json(['message' => "نظر شما با موفقیت $message شد!"], 200);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function comment(Request $request): JsonResponse
    {
        $data = $request->only('text', 'product_id', 'score', 'parent_id');
        $product = Product::findOrFail($request->product_id);
        $data['score'] = (int)$request->score;
        $user = Auth::user();
        $validator = Validator::make($request->all(), [
            'product_id' => ['required', new XSS()],
            'text' => ['required', 'max:3000', new XSS()],
            'score' => ['nullable', 'numeric', 'max:5', 'min:1', new XSS()],
        ]);
        $validator->sometimes('score', 'required', function ($request) {
            if (!$request->product_id) {
                return true;
            }
            return false;
        });
        $ip = $request->getClientIp();
        $last_date_comment = Carbon::now();
        $last_date_comment->subMinutes(2);
        $last_date_comment = $last_date_comment->format('Y-m-d H:i:s');
        $cnt = Comment::where('user_id', $user->id)
            ->where('commentable_type', 'product')
            ->where('commentable_id', $product->id)
            ->where('created_at', '>=', $last_date_comment)
            ->count();
        if ($cnt) {
            return response()->json(['message' => 'شما دیدگاهتان را برای این کالا ارسال کرده اید. برای ارسال مجدد لطفا کمی صبر کنید!'], 409);
        }
        unset($data['commentable_type']);
        unset($data['commentable_id']);
        $data['ip'] = $ip;
        if ($user) {
            $data['user_id'] = $user->id;
            $data['name'] = $user->name;
            $data['email'] = $user->email;
            if ($user->seller && $user->seller->website) {
                $data['website'] = $user->seller->website;
            }
        }
        $s = ['&nbsp;', '&zwnj;', '&rlm;'];
        $r = [' ', ' ', ' '];
        $data['text'] = str_replace($s, $r, strip_tags($data['text']));
        $product->comments()->create($data);
        Helper::updateProductScores($product);
        return response()->json(['message' => 'دیدگاه شما با موفقیت ارسال و پس از بررسی توسط ادمین نمایش داده خواهد شد!'], 200);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function report(Request $request): JsonResponse
    {
        $user = Auth::user();
        $data = $request->only('price_id', 'text');
        $price = Price::findOrFail($data['price_id']);
        if (!$data['text']) {
            return response()->json(['error' => 'لطفا شرح تخلف را وارد کنید!'], 500);
        }
        if (UserReport::where('price_id', $price->id)->whereHas('message', function ($query) use ($user) {
            $date = new Carbon('now');
            $date->subSeconds(86400);
            $query->where('user_sender_id', $user->id)->where('created_at', '>', $date);
        })->count()) {
            return response()->json(['error' => 'شما این قیمت را قبلا گزارش کرده اید!'], 500);
        }
        $now = Carbon::now();
        $start = $now->format('Y-m-d ' . '00:00:00');
        $end = $now->format('Y-m-d ' . '23:59:59');
        $numReportsProduct = UserReport::whereHas('message', function ($query) use ($user) {
            $query->where('user_sender_id', $user->id);
        })->whereHas('price', function ($query) use ($price) {
            $query->where('product_id', $price->product_id);
        })
            ->whereBetween('created_at', [$start, $end])
            ->count();
        if ($numReportsProduct === 3) {
            return response()->json(['error' => 'شما نمی توانید بیشتر از 3 قیمت را روی یک کالا در هر روز گزارش کنید!'], 500);
        }
        $numReportsToday = UserReport::whereHas('message', function ($query) use ($user) {
            $query->where('user_sender_id', $user->id);
        })
            ->whereBetween('created_at', [$start, $end])
            ->count();
        if ($numReportsToday >= 50) {
            return response()->json(['error' => 'شما روزانه نمی توانید بیشتر از 50 مورد را گزارش کنید!'], 500);
        }
        $message = Message::create([
            'user_sender_id' => $user->id,
            'user_receiver_id' => 3, // fake admin
            'subject' => __('Violation report of :s', ['s' => $price->user->seller->store_name]),
            'text' => $data['text'],
            'ip' => $request->ip(),
            'sender_status' => 'r',
            'receiver_status' => 'u',
            'sender_group' => $user->group,
            'receiver_group' => 'admin',
        ]);
        UserReport::create([
            'price_id' => $price->id,
            'message_id' => $message->id,
            'amount' => $price->amount,
        ]);
        return response()->json(['success' => 'گزارش تخلف با موفقیت ثبت شد.'], 200);
    }
}