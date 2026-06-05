<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\AdminController;
use App\Http\Controllers\DestroyableTrait;
use App\Models\SellerProduct;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;


class SelectProductController extends AdminController
{

    use DestroyableTrait;

    protected $model = 'App\Models\SelectProduct';
    protected $route = 'admin.select-products';


    /**
     * @param Request $request
     * @return LengthAwarePaginator|View
     * @throws AuthorizationException
     */
    public function index(Request $request): LengthAwarePaginator|View
    {
        // Check authorization
        $this->authorize('_list', $this->model);


        list($col, $dir) = explode('|', $request->input('sort', 'id|asc'));
        $q = $request->input('q', null);
        $user_id = $request->input('user_id', null);
        $per_page = Setting::get('back.perpage', 20);


        /**
         * status: published, priced
         * robots: noindex
         */
        $sellersproducts = SellerProduct::with(['user.seller'])
            ->whereIN('status', ['readed'])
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
            ->where(function ($query) use ($user_id) {
                if ($user_id !== null) {
                    $query->where('user_id', $user_id);
                }
            })
            ->orderBy($col, $dir)
            ->paginate($per_page);



        if ($request->wantsJson()) {
            return $sellersproducts;
        }


        return view($this->route . '.index', compact('sellersproducts'),
            [
                'user' => Auth::user(),
            ])
            ->with('i', (request()->input('page', 1) - 1) * $per_page);
    }


    /**
     * @param Request $request
     * @param $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function select(Request $request, $id): JsonResponse
    {
        // Check authorization
        $this->authorize('status', $this->model);
        $sellerProduct = SellerProduct::findOrFail($id);
        $sellerProduct->update(['status' => 'selected']);

        return response()->json([], 200);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function bSelect(Request $request): JsonResponse
    {
        // Check authorization
        $this->authorize('status', $this->model);

        $items = $request->input('items');
        $ids = [];

        foreach ($items as $i => $item) {
            $ids[] = $item['id'];
        }

        // Get all ids that could be select
        $sellerProducts = DB::table('api_sellers_products')
            ->select('id')
            ->whereIn('id', $ids)
            ->whereIn('status', ['readed', 'approved'])
            ->whereNull('product_id')
            ->get();


        $white_list = array_map(function ($p) {
            return $p->id;
        }, $sellerProducts->toArray());


        DB::table('api_sellers_products')
            ->whereIn('id', $white_list)
            ->update([
                'status' => 'selected',
            ]);


        return response()->json(['success' => count($white_list) . ' ' . __('items successfully updated!'), 'error' => ''], 200);
    }

}
