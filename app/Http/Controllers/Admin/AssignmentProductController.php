<?php

namespace App\Http\Controllers\Admin;

use App\Models\Category;
use App\Models\SellerProduct;
use App\Models\User;
use App\Models\Setting;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\AdminController;


class AssignmentProductController extends AdminController
{
    protected $model = 'App\Models\AssignmentProduct';
    protected $route = 'admin.assignment-products';


    /**
     * @param Request $request
     * @return View|LengthAwarePaginator
     * @throws AuthorizationException
     */
    public function index(Request $request): View|LengthAwarePaginator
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
         */
        $sellersproducts = SellerProduct::with(['user.seller', 'product', 'admin'])
            ->where('status', 'assignment')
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



        $allOperators = User::select('id AS value', 'name AS text')
            ->whereHas('role', function ($query) {
                $query->where('is_operator', 1);
            })
            ->where('active', 1)
            ->get();

        return view($this->route . '.index', compact('sellersproducts'),
            [
                'user' => Auth::user(),
                'allbrands' => $allbrands,
                'allcategories' => $allcategories,
                'allsubcategories' => $allsubcategories,
                'allOperators' => $allOperators,
            ])
            ->with('i', (request()->input('page', 1) - 1) * $per_page);
    }

    /**
     * @param Request $request
     * @param $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function assign(Request $request, $id): JsonResponse
    {
        // Check authorization
        $this->authorize('status', $this->model);


        $sellerproduct = SellerProduct::findOrFail($id);


        if ($sellerproduct->status !== 'assignment') {
            return response()->json([], 500);
        }


        // Get request data
        $data = $request->only('admin_id');


        // Check is admin
        $admin = User::findOrFail($data['admin_id']);
        if (!in_array($admin->role_id, [2, 3, 4])) {
            $sellerproduct->update([
                'admin_id' => $data['admin_id'],
                'status' => 'assigned',
            ]);

            return response()->json([], 200);
        }


        return response()->json(['error' => 'User does not exists or is not admin!'], 500);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function bAssign(Request $request): JsonResponse
    {
        // Check authorization
        $this->authorize('status', $this->model);

        // Get request data
        $data = $request->only('admin_id', 'ids');

        // Check is admin
        $admin = User::findOrFail($data['admin_id']);
        if (!in_array($admin->role_id, [2, 3, 4])) {
            $ids = $data['ids'];
            SellerProduct::find($data['ids'])->each(function ($item, $key) use ($data) {
                if ($item->status === 'assignment') {
                    $item->update([
                        'admin_id' => $data['admin_id'],
                        'status' => 'assigned',
                    ]);
                }
            });
            return response()->json(['success' =>  __(':n items successfully assigned!', ['n' => count($ids)]), 'error' => ''], 200);
        }

        return response()->json(['error' => 'User does not exists or is not admin!'], 500);
    }

}
