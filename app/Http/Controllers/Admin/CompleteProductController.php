<?php

namespace App\Http\Controllers\Admin;

use App\Models\Category;
use App\Http\Controllers\AdminController;
use App\Models\SellerProduct;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;


class CompleteProductController extends AdminController
{


    protected $model = 'App\Models\CompleteProduct';
    protected $route = 'admin.complete-products';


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
        $product_id = $request->input('product_id', null);
        $per_page = Setting::get('back.perpage', 20);


        /**
         * status: published, priced
         * robots: noindex
         * admin_id: not null, only self
         */
        $user = Auth::user();
        $sellersproducts = SellerProduct::with(['user.seller', 'product'])
            ->where('status', 'assigned')
            ->where('admin_id', $user->id)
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
            ->where(function ($query) use ($product_id) {
                if ($product_id !== null) {
                    $query->where('product_id', $product_id);
                }
            })
            ->orderBy($col, $dir)
            ->paginate($per_page);



        if ($request->wantsJson()) {
            return $sellersproducts;
        }


        $allbrands = DB::table('api_brand_category')
            ->select('api_brands.id AS value', 'api_brand_category.category_id', 'api_brands.name AS text')
            ->leftJoin('api_brands', 'api_brands.id', '=', 'api_brand_category.brand_id')
            ->orderBy('api_brands.name', 'asc')
            //->groupBy('api_brands.id')
            ->get();
        $allcategories = Category::select('id AS value', 'name AS text')->whereNull('parent_id')->orderBy('name', 'asc')->get();
        $allsubcategories = Category::select('id AS value', 'name AS text', 'parent_id')->whereNotNull('parent_id')->get();


        return view($this->route . '.index', compact('sellersproducts'),
            [
                'user' => Auth::user(),
                'allbrands' => $allbrands,
                'allcategories' => $allcategories,
                'allsubcategories' => $allsubcategories,
            ])
            ->with('i', (request()->input('page', 1) - 1) * $per_page);
    }


    /**
     * @param Request $request
     * @param $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function complete(Request $request, $id): JsonResponse
    {
        // Check authorization
        $this->authorize('status', $this->model);


        $sellerproduct = SellerProduct::findOrFail($id);


        if ($sellerproduct->status !== 'assigned') {
            return response()->json([], 500);
        }

        $product = $sellerproduct->product;
        if (!$product) {
            return response()->json([], 500);
        }

        if ($product->status !== 'p') {
            return response()->json(['message' => __('Please first publish the product!')], 500);
        }

        if ($product->robots !== 'index, follow') {
            return response()->json(['message' => __('Please first index the product!')], 500);
        }


        // update
        $user = Auth::user();
        $product->created_by = $user->id;
        $product->updated_by = $user->id;
        $product->save();
        $sellerproduct->delete();


        return response()->json([], 200);
    }

}
