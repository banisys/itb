<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\SiteController;
use App\Models\Message;
use App\Models\Price;
use App\Models\UserReport;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Class UserReportController
 * @package App\Http\Controllers\Site
 */
class UserReportController extends SiteController
{

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        //dd('ok');
        if (!Auth::check()) {
            return response()->json(['error' => 'لطفا ابتدا به سایت وارد شوید!'], 500);
        }

        $user = Auth::user();

        // Get request data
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

        //get how many prices on this product reports before by this user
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

        // get how many prices reports before by this user today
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
