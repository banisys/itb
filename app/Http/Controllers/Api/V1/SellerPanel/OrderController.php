<?php

namespace App\Http\Controllers\Api\V1\SellerPanel;

use App\Http\Controllers\SellerController;
use App\Models\Membership;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends SellerController
{

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse
    {

        $now = Carbon::now();
        $user = Auth::user();
        $minute = 1;
        $todayOrdersCount = Order::where('user_id',$user->id)
            ->where('created_at','>',$now->subMinutes($minute)->format('Y-m-d H:i:s'))->count();
        if ($todayOrdersCount){
            return response()->json(['message' => "فاصله زمانی جهت ثبت هر درخواست $minute دقیقه می باشد."], 422);
        }

        // Get request data
        $data = $request->only('product_orderable_id', 'amount', 'description', 'product_orderable_type');
        if (isset($data['product_orderable_type']) && $data['product_orderable_id']) {
            switch ($data['product_orderable_type']) {
                case 'membership':
                    $product = Membership::findOrFail($data['product_orderable_id']);
                    break;
                default:
                    return response()->json(['message' => 'سرویس مورد نظر موجود نیست'], 404);
            }

            if (!$product) {
                return response()->json(['message' => 'سرویس مورد نظر موجود نیست'], 404);
            }

            $data['amount'] = $product->price;
        } else {
            $data['amount'] = str_replace(',', '', $data['amount']);
            $data['amount'] = (int) $data['amount'];
        }

        // Check amount
//        if (!$data['amount'] || $data['amount'] < 1000) {
//            return response()->json(['message' => __('Price must be greather than 100000!')], 422);
//        }

        // Create order
        $data['user_id'] = $user->id;
        $data['order_status'] = 'created';
        $data['order_num'] = Order::createOrderNumber();
        if (isset($data['product_orderable_type'])) {
            $data['service_orderable_type'] = $data['product_orderable_type'] . 'service';
        }
        if (!isset($data['description']) || !$data['description']) {
            $data['description'] = '';
        }
        $order = Order::create($data);
        return response()->json(['message' => 'درخواست شما با موفقیت ثبت شد'], 200);
    }
}
