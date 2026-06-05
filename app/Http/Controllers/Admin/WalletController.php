<?php

namespace App\Http\Controllers\Admin;

use App\Models\Transaction;
use App\Models\User;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class WalletController extends Controller
{

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function update(Request $request): JsonResponse
    {
        try {
            $giftCredit = (int)($request->gift_credit);
            if($giftCredit == 0) {
                return response()->json(['message' => 'مبلغ وارد شده صحیح نیست.'], 422);
            }

            $giftCreditExpire = Carbon::parse($request->gift_credit_expire);
            if($giftCreditExpire->isPast()) {
                return response()->json(['message' => 'تاریخ انقضا باید در آینده باشد.'], 422);
            }
            $giftCreditExpire = $giftCreditExpire->format('Y-m-d 23:59:59');

            $now = Carbon::now()->format('Y-m-d H:i:s');

            DB::beginTransaction();

            if($request->filters) {
                $userIds = app('App\Http\Controllers\Admin\CrmController')
                        ->prepareFilters($request->filters)
                        ->get(['id'])
                        ->pluck('id')
                        ->toArray();
            } else {
                $userIds = $request->userIds;
            }

            if(count($userIds)) {
                User::whereIn('id', $userIds)->update([
                    'wallet_gift_credit' => $giftCredit,
                    'wallet_gift_credit_expire' => $giftCreditExpire,
                ]);

                foreach($userIds as $userId) {
                    $transactions[] = [
                        'verified' => 1,
                        'user_id' => $userId,
                        'ad_id' => null,
                        'order_id' => null,
                        'reference_number' => null,
                        'cost' => $giftCredit,
                        'cost_paid' => 0,
                        'description' => 'هدیه از طرف آی تی بازار',
                        'requested_at' => $now,
                        'paid_at' => $now,
                    ];
                }

                Transaction::insert($transactions);
            }

            DB::commit();

            return response()->json(['message' => 'با موفقیت شارژ شد.'], 200);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage().': '.$e->getFile().': '.$e->getLine()], 500);
        }
    }
}
