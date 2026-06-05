<?php

namespace App\Http\Controllers\Admin;

use App\Models\Category;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DestroyableTrait;
use App\Models\SellerProduct;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\Admin\WidgetRequest;
use Illuminate\Support\Facades\DB;

class SellerProductController extends AdminController
{

    use DestroyableTrait;

    protected $model = 'App\Models\SellerProduct';
    protected $route = 'admin.sellers-products';


    /**
     * @param Request $request
     * @return LengthAwarePaginator|View
     * @throws AuthorizationException
     */
    public function index(Request $request): LengthAwarePaginator|View
    {
        // Check authorization
        $this->authorize('_list', $this->model);

        if ($request->wantsJson()) {
            list($col, $dir) = explode('|', $request->input('sort', 'id|asc'));
            $q = $request->input('q', null);
            $user_id = $request->input('user_id', null);
            $product_id = $request->input('product_id', null);
            $admin_id = $request->input('admin_id', null);
            $status = $request->input('status', null);
            $per_page = Setting::get('back.perpage', 20);

            /**
             * robots: noindex
             */
            return SellerProduct::with(['user.seller', 'product', 'admin', 'user.bot'])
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
                ->where(function ($query) use ($admin_id) {
                    if ($admin_id !== null) {
                        $query->where('admin_id', $admin_id);
                    }
                })
                ->orderBy($col, $dir)
                ->paginate($per_page);
        }

        $allOperators = User::select('id AS value', 'name AS text')
            ->whereHas('role', function ($query) {
                $query->where('is_operator', 1);
            })
            ->where('active', 1)
            ->get();

        $allBrands = DB::table('api_brand_category')
            ->select('api_brands.id AS value', 'api_brand_category.category_id', 'api_brands.name AS text')
            ->leftJoin('api_brands', 'api_brands.id', '=', 'api_brand_category.brand_id')
            ->orderBy('api_brands.name', 'asc')
            //->groupBy('api_brands.id')
            ->get();
        $allCategories = Category::select('id AS value', 'name AS text')->whereNull('parent_id')->orderBy('name', 'asc')->get();
        $allSubcategories = Category::select('id AS value', 'name AS text', 'parent_id')->whereNotNull('parent_id')->get();

        return view($this->route . '.index',
            [
                'user' => Auth::user(),
                'allOperators' => $allOperators,
                'allBrands' => $allBrands,
                'allCategories' => $allCategories,
                'allSubcategories' => $allSubcategories,
            ]);
    }


    /**
     * @param $item
     * @return void
     */
    protected function loadMergeData($item = null): void
    {
        return;
    }

    /**
     * @return void
     */
    public function create(): void
    {
        return;
    }


    /**
     * @param $id
     * @return void
     */
    public function edit($id): void
    {
        return;
    }


    /**
     * @param WidgetRequest $request
     * @return void
     */
    public function store(WidgetRequest $request): void
    {
        return;
    }


    /**
     * @param WidgetRequest $request
     * @param $id
     * @return void
     */
    public function update(WidgetRequest $request, $id): void
    {
        return;
    }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function bChangeStatus(Request $request): JsonResponse
    {
        // Check authorization
        $this->authorize('status', $this->model);


        // Get request data
        $data = $request->only('status', 'ids');

        $status = $data['status'];
        $ids = $data['ids'];

        SellerProduct::find($ids)->each(function ($item, $key) use ($status) {
            if ($item->status != 'created') {
                $item->update([
                    'status' => $status,
                ]);
            } elseif ($status === 'readed') {
                $item->update([
                    'status' => $status,
                    'name' => '-',
                ]);
            }

        });


        return response()->json(['success' => __(':n items successfully approved!', ['n' => count($ids)]), 'error' => ''], 200);
    }

}
