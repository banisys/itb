<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\Helper;
use App\Http\Controllers\AdminController;
use App\Lib\Traits\SearchTrait;
use App\Models\Product;
use App\Models\ProductVariableGroup;
use Elastic\Elasticsearch\Client;
use Elastic\Elasticsearch\Exception\ClientResponseException;
use Elastic\Elasticsearch\Exception\ServerResponseException;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;


class ProductVariablesController extends AdminController
{
    use SearchTrait;

    protected $model = ProductVariableGroup::class;

	/**
	 * @param Request $request
	 * @return JsonResponse
	 * @throws ClientResponseException
	 * @throws ServerResponseException
	 *
	 * March 01, 2024
	 */
    public function search(Request $request): JsonResponse
    {
		Helper::elastic();

        $products = $this->getProducts($request);
        foreach ($products['products']['data'] as $key => $product) {
            $product = Product::with('image')->find($product['id']);
            if (!$product) {
                continue;
            }
            $variable_group = $product->variableGroups()->first();
            if ($variable_group) {
                $variable_group['variables'] = $variable_group->variables()->with([
                    'product' => function ($query) {
                        $query->select('id', 'name');
                    },
                ])->get()->toArray();
            }
            $product['variable_group'] = $variable_group;
            $products['products']['data'][$key] = $product;
        }
        return response()->json($products);
    }

    /**
     * @param Request $request
     * @return View|Response
     * @throws AuthorizationException
     */
    public function index(Request $request): View|Response
    {
        $this->authorize('_list', $this->model);
        if ($request->wantsJson()) {
            return response(ProductVariableGroup::with([
                'variables' => function ($query) {
                    $query->with([
                        'product' => function ($query) {
                            //$query->select('id', 'name');
                        }
                    ]);
                }
            ])->
            where(function ($query) use ($request) {
                if ($request->q) {
                    if (str_contains($request->q, 'id:') && isset(explode('id:', $request->q)[1])) {
                        $query->whereHas('products', function ($query) use ($request) {
                            $product_id = (int)explode('id:', $request->q)[1];
                            $query->where('api_products.id', $product_id);

                        });
                    } else {
                        $query->where('name', 'LIKE', '%' . $request->q . '%');
                    }
                }
            })->
            paginate(20));
        } else {
            return view('admin.product-variables.index');
        }
    }

    public function store(Request $request)
    {
        $this->authorize('create', $this->model);
        $validator = Validator::make($request->all(), [
            'group_name' => ['max:191', 'required'],
            'items.*.value' => ['max:60', 'required'],
            'items.*.id' => ['required', 'unique:api_product_variable,product_id'],
            'items.*.color' => ['nullable'],
        ]);
        $validator->validate();
        if(count($request->items) < 2){
            return response(['message' => 'حداقل تعداد محصولات بایذ دو عدد باشد!'],403);
        }
        //  dd($request->all());
        $group = ProductVariableGroup::create([
            'name' => $request->group_name
        ]);
        foreach ($request->items as $item) {
            DB::table('api_product_variable')->insert([
                'pvg_id' => $group->id,
                'product_id' => $item['id'],
                'value' => $item['value'],
                'color' => $item['color'] ?? null
            ]);
        }
        return response(['message' => 'done!'], 200);
    }

    public function update(Request $request, $pvg_id)
    {
        $this->authorize('update', $this->model);
        Validator::make($request->all(), [
            'group_name' => ['max:191', 'required'],
            'items.*.value' => ['max:60', 'required'],
            'items.*.id' => ['required'], //'unique:api_product_variable,product_id'
            'items.*.color' => ['nullable'],
        ])->
        validate();
        if(count($request->items) < 2){
            return response(['message' => 'حداقل تعداد محصولات بایذ دو عدد باشد!'],403);
        }
        $p_v_g = ProductVariableGroup::findOrFail($pvg_id);
        $p_v_g->variables()->delete();
        $p_v_g->update([
            'name' => $request->group_name
        ]);
        foreach ($request->items as $item) {
            DB::table('api_product_variable')->insert([
                'pvg_id' => $pvg_id,
                'product_id' => $item['id'],
                'value' => $item['value'],
                'color' => $item['color'] ?? null
            ]);
        }
        return response(['message' => 'done!'], 200);
    }

    public function destroy($pvg_id)
    {
        $this->authorize('delete', $this->model);
        $p_v_g = ProductVariableGroup::findOrFail($pvg_id);
        $p_v_g->variables()->delete();
        $p_v_g->delete();
        return response(['message' => 'done!'], 200);
    }
}
