<?php

namespace App\Http\Controllers\Seller;


use App\Models\SellerProduct;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\SellerController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SellerProductController extends SellerController
{

    protected $model = 'App\Models\SellerProduct';
    protected $route = 'seller.seller-products';


    /**
     * @param Request $request
     * @return LengthAwarePaginator|View
     */
    public function index(Request $request): LengthAwarePaginator|View
    {
        // Load page component and modules
        $data = $this->loadPage();


        // Set aditional data
        $user = Auth::user();
        list($col, $dir) = explode('|', $request->input('sort', 'id|asc'));
        $q = $request->input('q', null);
        $status = $request->input('status', null);
        $per_page = $request->input('per_page', 20);


        /**
         * status: readed, selected, rejected, connected, approved, published
         */
        $sellerProducts = SellerProduct::where('api_sellers_products.user_id', $user->id)
            ->whereIN('status', ['readed', 'selected', 'rejected', 'connected', 'approved', 'published'])
            ->where(function ($query) use ($q) {
                if ($q !== null) {
                    if (stripos($q, 'id:') === 0) {
                        $query->where('id', (int)substr($q, 3));
                    } else {
                        $query
                            ->orWhere('name', 'like', '%' . $q . '%')
                            ->orWhere('url', 'like', '%' . $q . '%')
                            ->orWhere('admin_note', 'like', '%' . $q . '%');
                    }
                }
            })
            ->where(function ($query) use ($status) {
                if ($status !== null) {
                    $query->where('status', $status);
                }
            })
            ->orderBy($col, $dir)
            ->paginate($per_page);


        if ($request->wantsJson()) {
            return $sellerProducts;
        }


        $data['sellerproducts'] = $sellerProducts;


        // component_data, modules_data
        return view('seller.seller-products.index', $data);
    }

    /**
     * @param Request $request
     * @param $id
     * @return JsonResponse
     */
    public function select(Request $request, $id): JsonResponse
    {
        $user = Auth::user();

        // Check can change status
        $sellerProduct = SellerProduct::where('id', $id)
            ->where('user_id', $user->id)
            ->where('status', 'readed')
            ->first();

        if (!$sellerProduct) {
            return response()->json([], 500);
        }

        $sellerProduct->update(['status' => 'selected']);
        return response()->json([], 200);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function bSelect(Request $request): JsonResponse
    {
        $items = $request->input('items');
        $user = Auth::user();
        $ids = [];

        foreach ($items as $i => $item) {
            $ids[] = $item['id'];
        }

        // Get all ids that could be select
        $sellerProducts = DB::table('api_sellers_products')
            ->select('id')
            ->whereIn('id', $ids)
            ->where('status', 'readed')
            ->where('user_id', $user->id)
            ->get();

        $white_list = array_map(function ($p) {
            return $p->id;
        }, $sellerProducts->toArray());

        DB::table('api_sellers_products')->whereIn('id', $white_list)->update([
            'status' => 'selected',
        ]);

        return response()->json(['success' => count($white_list) . ' ' . __('items successfully updated!'), 'error' => ''], 200);
    }

}
