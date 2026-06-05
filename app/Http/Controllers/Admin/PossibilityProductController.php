<?php

namespace App\Http\Controllers\Admin;

use App\Models\Category;
use App\Helpers\Helper;
use App\Helpers\SmartFindHelper;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DestroyableTrait;
use App\Models\Price;
use App\Models\Product;
use App\Models\SellerProduct;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;


class PossibilityProductController extends AdminController
{

    use DestroyableTrait;

    protected $model = 'App\Models\PossibilityProduct';
    protected $route = 'admin.possibility-products';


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
        $robot_status = $request->input('robot_status', null);
        $per_page = Setting::get('back.perpage', 20);


        /**
         * status: selected
         */
        $sellersproducts = SellerProduct::select('api_sellers_products.*')
            ->with(['user.seller', 'user.bot'])
            ->where('api_sellers_products.status', 'selected')
            ->LeftJoin('api_bots', 'api_bots.user_id', '=', 'api_sellers_products.user_id')
            ->where(function ($query) use ($q) {
                if ($q !== null) {
                    if (stripos($q, 'id:') === 0) {
                        $query->where('api_sellers_products.id', (int)substr($q, 3));
                    } else {
                        $query
                            ->orWhere('api_sellers_products.name', 'like', '%' . $q . '%')
                            ->orWhere('api_sellers_products.url', 'like', '%' . $q . '%')
                            ->orWhere('api_sellers_products.admin_note', 'like', '%' . $q . '%');
                    }
                }
            })
            ->where(function ($query) use ($robot_status) {
                if ($robot_status !== null) {
                    if ($robot_status == 'na') {
                        $query->whereNull('api_bots.id');
                    } else {
                        $query->where('api_bots.status', $robot_status);
                    }
                }
            })
            ->where(function ($query) use ($user_id) {
                if ($user_id !== null) {
                    $query->where('api_sellers_products.user_id', $user_id);
                }
            })
            ->orderBy($col, $dir)
            ->paginate($per_page);


        if ($request->wantsJson()) {
            return $sellersproducts;
        }


        $allBrands = DB::table('api_brand_category')
            ->select('api_brands.id AS value', 'api_brand_category.category_id', 'api_brands.name AS text')
            ->leftJoin('api_brands', 'api_brands.id', '=', 'api_brand_category.brand_id')
            ->orderBy('api_brands.name', 'asc')
            //->groupBy('api_brands.id')
            ->get();
        $allCategories = Category::select('id AS value', 'name AS text')->whereNull('parent_id')->orderBy('name', 'asc')->get();
        $allSubcategories = Category::select('id AS value', 'name AS text', 'parent_id')->whereNotNull('parent_id')->get();



        return view($this->route . '.index', compact('sellersproducts'),
            [
                'user' => Auth::user(),
                'allBrands' => $allBrands,
                'allCategories' => $allCategories,
                'allSubcategories' => $allSubcategories,
            ])
            ->with('i', (request()->input('page', 1) - 1) * $per_page);
    }

    /**
     * @param Request $request
     * @param $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function reject(Request $request, $id): JsonResponse
    {
        // Check authorization
        $this->authorize('status', $this->model);


        $sellerproduct = SellerProduct::findOrFail($id);


        $admin_notes = [
            'undependent' => __('This product not dependent to IT!'),
            'httperror' => __('HTTP Error!'),
            'notexist' => __('Not Exists!'),
            'other' => __('Other reasons!'),
        ];
        // Get request data
        $data = $request->only('admin_note');
        $data['status'] = 'rejected';
        $data['admin_note'] = $admin_notes[$data['admin_note']];

        $sellerproduct->update($data);

        return response()->json([], 200);
    }

    /**
     * @param Request $request
     * @param $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function approve(Request $request, $id): JsonResponse
    {
        // Check authorization
        $this->authorize('status', $this->model);

        $sellerproduct = SellerProduct::findOrFail($id);
        $sellerproduct->update(['status' => 'approved']);

        return response()->json([], 200);
    }


    /**
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function bApprove(Request $request): JsonResponse
    {
        // Check authorization
        $this->authorize('status', $this->model);


        $ids = $request->input('ids');

        $n = 0;
        foreach ($ids as $i => $id) {
            $ret = $this->approve($request, $id);
            if ($ret->getStatusCode() === 200){
                $n++;
            }
        }


        return response()->json(['success' =>  __(':n items successfully approved!', ['n' => $n]), 'error' => ''], 200);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function bReject(Request $request): JsonResponse
    {
        // Check authorization
        $this->authorize('status', $this->model);


        $ids = $request->input('ids');

        $n = 0;
        foreach ($ids as $i => $id) {
            $ret = $this->reject($request, $id);
            if ($ret->getStatusCode() === 200){
                $n++;
            }
        }


        return response()->json(['success' =>  __(':n items successfully approved!', ['n' => $n]), 'error' => ''], 200);
    }


    /**
     * @param Request $request
     * @param $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function connect(Request $request, $id): JsonResponse
    {
        // Check authorization
        $this->authorize('status', $this->model);


        // Get request data
        $data = $request->only('product_id');
        $data['status'] = 'connected';

        $sellerproduct = SellerProduct::findOrFail($id);
        $sellerproduct->update($data);


        $product = Product::findOrFail($data['product_id']);


        // Create product for the seller to pricing it!

        // Check seller has an active membership service
        $seller_user = User::findOrFail($sellerproduct->user_id);
        $membership_service = $seller_user->membershipService;
        if ($membership_service && $membership_service->active === 1) {
            // Check if not in seller prices
            if ($membership_service->prices_count > $seller_user->prices->count()) {
                $price = $seller_user->prices()->where('product_id', $data['product_id'])->first();
                if (!$price) {
                    try {
                        Price::create([
                            'product_id' => $product->id,
                            'user_id' => $seller_user->id,
                            'amount' => 0,
                            'url' => $sellerproduct->url,
                            'bot_url' => $sellerproduct->url,
                            'status' => 'u',
                            'bot_status' => 'a',
                        ]);
                    }catch (\Exception $e){
//                        __('This product pricing before!')
                    }

                }
            }
            // Remove log
            $sellerproduct->delete();
        }

        // Add product to seller panel
        $seller = $sellerproduct->user->seller;
        $ret = Helper::addProductsToSellerPanel([$product->id], $seller->id);
        if ($ret['success'] === false) {
            return response()->json(['message' => $ret['message']], 422);
        }

        return response()->json([], 200);
    }

    /**
     * @param Request $request
     * @param $id
     * @return LengthAwarePaginator
     */
    public function checkDuplicates(Request $request, $id): LengthAwarePaginator
    {
        $q = $request->input('q', null);
        $parent_category_id = $request->input('parent_category_id', null);
        $category_id = $request->input('category_id', null);
        $brand_id = $request->input('brand_id', null);

        function makeQuery($id, $q, $parent_category_id, $category_id, $brand_id)
        {

            $fields = [
                ['unique' => '0', 'key' => 'name', 'value' => SmartFindHelper::cleanProductName($q)],
                ['unique' => '1', 'key' => 'title', 'value' => SmartFindHelper::cleanProductName($q)],
            ];


            foreach ($fields as $i => $item) {
                if (trim($item['value']) === '') {
                    unset($fields[$i]);
                }
            }

            $fields = SmartFindHelper::makeBoolean($fields, 8);

            $query = Product::select('api_products.*')
                ->where(function ($query) use ($parent_category_id) {
                    if ($parent_category_id !== null) {
                        $category_ids = array_map(function ($c) {
                            return $c['id'];
                        }, Category::descendantsAndSelf($parent_category_id)->toArray());

                        $query->whereIn('category_id', $category_ids);
                    }
                })
                ->where(function ($query) use ($category_id) {
                    if ($category_id !== null) {
                        $category_ids = array_map(function ($c) {
                            return $c['id'];
                        }, Category::descendantsAndSelf($category_id)->toArray());

                        $query->whereIn('category_id', $category_ids);
                    }
                })
                ->where(function ($query) use ($brand_id) {
                    if ($brand_id !== null) {
                        $query->where('brand_id', $brand_id);
                    }
                });

            foreach ($fields as $i => $field) {
                foreach ($field['value'] as $j => $value) {
                    $query->selectRaw('MATCH(' . $field['key'] . ') AGAINST (\'' . $value . '\' IN BOOLEAN MODE) AS r_' .
                        str_replace('.', '_', $field['key'] . '_' . $field['unique'] . '_' . $j));
                }
            }

            $sumSql = '';
            foreach ($fields as $i => $field) {
                foreach ($field['value'] as $j => $value) {
                    $sumSql .= 'MATCH (' . $field['key'] . ') AGAINST (\'' . $value . '\' IN BOOLEAN MODE)+';
                }
            }
            $sumSql = trim($sumSql, '+');
            $query->selectRaw('(' . $sumSql . ') AS sum');

            $query
                ->where(function ($query) use ($fields, $q) {
                    foreach ($fields as $i => $field) {
                        foreach ($field['value'] as $j => $value) {
                            $query->orWhereRaw('MATCH(' . $field['key'] . ') AGAINST (\'' . $value . '\' IN BOOLEAN MODE)');
                        }
                    }

                    if ($q) {
                        $query
                            ->orWhere('api_products.name', 'like', '%' . $q . '%')
                            ->orWhere('api_products.title', 'like', '%' . $q . '%');
                    }
                });


            if ($query->count() > 100) {
                $query->whereRaw('(' . $sumSql . ' > 10)');
            }


            return $query;
        }

        $query = makeQuery($id, $q, $parent_category_id, $category_id, $brand_id);

        return $query->orderBy('sum', 'desc')->paginate();
    }

}
