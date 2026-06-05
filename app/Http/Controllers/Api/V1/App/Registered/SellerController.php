<?php

namespace App\Http\Controllers\Api\V1\App\Registered;

use App\Models\Comment;
use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Rules\XSS;
use App\Models\Seller;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class SellerController extends Controller
{
    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function comment(Request $request): JsonResponse
    {
        $data = $request->only('text', 'seller_id', 'score', 'parent_id');
        $seller = Seller::findOrFail($request->seller_id);
        $data['score'] = (int)$request->score;
        $user = Auth::user();
        $validator = Validator::make($request->all(), [
            'seller_id' => ['required', new XSS()],
            'parent_id' => ['nullable', new XSS()],
            'text' => ['required', 'max:3000', new XSS()],
            'score' => ['nullable', 'numeric', 'max:5', 'min:1', new XSS()],
        ]);
        $validator->sometimes('score', 'required', function ($request) {
            if (!$request->seller_id) {
                return true;
            }
            return false;
        });
        $ip = $request->getClientIp();
        $last_date_comment = Carbon::now();
        $last_date_comment->subMinutes(2);
        $last_date_comment = $last_date_comment->format('Y-m-d H:i:s');
        $cnt = Comment::where('user_id', $user->id)
            ->where('commentable_type', 'seller')
            ->where('commentable_id', $request->seller_id)
            ->where('created_at', '>=', $last_date_comment)
            ->count();
        if ($cnt) {
            return response()->json(['message' => 'شما دیدگاهتان را برای این کالا ارسال کرده اید. برای ارسال مجدد لطفا کمی صبر کنید!'], 500);
        }
        unset($data['commentable_type']);
        unset($data['commentable_id']);
        $data['ip'] = $ip;
        $data['user_id'] = $user->id;
        $data['name'] = $user->name;
        $data['email'] = $user->email;
        $data['parent_id'] = $user->parent_id;
        if ($user->seller && $user->seller->website) {
            $data['website'] = $user->seller->website;
        }
        $s = ['&nbsp;', '&zwnj;', '&rlm;'];
        $r = [' ', ' ', ' '];
        $data['text'] = str_replace($s, $r, strip_tags($data['text']));
        $seller->comments()->create($data);
        Helper::updateSellerScores($seller);
        return response()->json(['message' => 'دیدگاه شما با موفقیت ارسال و پس از بررسی توسط ادمین نمایش داده خواهد شد!'], 201);
    }


}