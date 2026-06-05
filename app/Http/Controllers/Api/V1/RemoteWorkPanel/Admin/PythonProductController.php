<?php

namespace App\Http\Controllers\Api\V1\RemoteWorkPanel\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RemoteWorkPanel\PythonProductRequest;
use App\Http\Requests\Admin\RemoteWorkPanel\RejectProductRequest;
use App\Lib\Traits\GetOptionsTrait;
//use App\Lib\Traits\IndexQueryTrait;
use App\Models\Category;
use App\Models\PythonBotProduct;
use App\Models\PythonBotRejectHistory;
use App\Models\PythonBotSiteLink;
use App\Repositories\Admin\PythonProductRepository;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Class PythonProductController
 * @package App\Http\Controllers\Api\V1\RemoteWorkPanel\Admin
 * November 04, 2023
 */
class PythonProductController extends Controller
{

    use GetOptionsTrait;
    //use IndexQueryTrait;

    /**
     * @var PythonProductRepository
     */
    private PythonProductRepository $pythonProduct;

    /**
     * @var string
     */
    private string $model_name = 'App\Models\PythonBotProduct';

    public function __construct(PythonProductRepository $pythonProductRepository)
    {
        $this->pythonProduct = $pythonProductRepository;
    }

    /**
     * Display a listing of the resource.
     * @throws AuthorizationException
     */
    public function index(Request $request): JsonResponse
    {
        Log::info('PythonProductController: index!');

        // Check authorization
        $this->authorize('_list', PythonBotProduct::class);

        // before
        $this->preIndexQuery($request, $per_page, $sort_field, $sort_direction, $q);

        // filters
        $user_id = $request->input('user_id', null);
        $status = $request->input('status', null);
        $operator_id = $request->input('operator_id', null);
        $product_id = $request->input('product_id', null);

        // collection
        $products = PythonBotProduct::with([
            'siteLink' => function ($query) {
                $query->select('id', 'link', 'bot_id');
            },
            'siteLink.pythonBot' => function ($query) {
                $query->select('id', 'user_id');
            },
            'siteLink.pythonBot.user.seller' => function ($query) {
                $query->select('id', 'user_id', 'website', 'store_name');
            },
            'results',
            'results.selector' => function ($query) {
                $query->select('id', 'selector_type_id');
            },
            'results.selector.selectorType' => function ($query) {
                $query->select('fa_title', 'title', 'id');
            },
            'rejectHistories',
            'rejectHistories.user' => function ($query) {
                $query->select('id', 'name');
            },
            'rejectHistories.rejectCause' => function ($query) {
                $query->select('id', 'title', 'type');
            },
            'product' => function ($query) {
                $query->select('id', 'title', 'name');
            },
        ])
            ->searchId($q)
            ->search($q)
            ->filterUser($user_id)
            ->filterProduct($product_id)
            ->filterStatus($status)
            ->filterOperator($operator_id)
            ->orderBy($sort_field, $sort_direction)
            ->paginate($per_page);


        // after
        $this->postIndexQuery($products);

        // return
        return response()->json(['results' => $products], 200);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function getCategories(Request $request): JsonResponse
    {
        $categoryId = $request->category_id;

        $categories = Category::select('id AS value', 'name AS label', 'parent_id')
            ->where('parent_id', $categoryId)
            ->get();
        if (!$categoryId || !$categories) {
            return response()->json(['message' => 'شناسه دسته یندی مورد نظر اشتباه است'], 200);
        }
        return response()->json(['categories' => $categories], 200);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function getBrands(Request $request): JsonResponse
    {
        $categoryId = $request->category_id;
        $brands = DB::table('api_brand_category')
            ->select('api_brands.id AS value', 'api_brand_category.category_id', 'api_brands.name AS label')
            ->where('api_brand_category.category_id', $categoryId)
            ->leftJoin('api_brands', 'api_brands.id', '=', 'api_brand_category.brand_id')
            ->orderBy('api_brands.name', 'asc')
            //->groupBy('api_brands.id')
            ->get();
        return response()->json(['brands' => $brands], 200);
    }

    /**
     * Store a newly created resource in storage.
     * @throws AuthorizationException
     */
    public function store(PythonProductRequest $request): JsonResponse
    {
        $this->authorize('create', $this->model_name);

        $data = $request->only([
            'site_link_id',
            'product_id',
            'results',
            'status'
        ]);
        $pythonProduct = $this->pythonProduct->store($data);

        return response()->json(['id' => $pythonProduct->id, 'message' => 'python product created successfully'], 200);
    }

    /**
     * @param Request $request
     * @param string $id
     * @return JsonResponse
     * @throws AuthorizationException
     * October 30, 2023
     */
    public function show(Request $request, string $id): JsonResponse
    {
        $this->authorize('view', $this->model_name);
        $pythonProduct = (object)[
            'site_link_id',
            'product_id',
            'status'
        ];
        if ($id > 0) {
            $pythonProduct = $this->pythonProduct->getById($id);
        }
        if (isset($pythonProduct->id)) request()->query->add(['id' => $pythonProduct->bot_id]);

        return response()->json([
            'results' => [
                'python_product' => $pythonProduct
            ]
        ], 200);
    }

    /**
     * @param $id
     */
    private function send2CustomerPanel($id)
    {
        $pythonBotProduct = PythonBotProduct::find($id);

        if ($pythonBotProduct && !$pythonBotProduct->sbProduct) {
            $user_id = $pythonBotProduct->siteLink->pythonBot->user_id;
            $title = null;
            $crawl_last_date = null;
            if ($result = $pythonBotProduct
                ->results()
                ->whereHas('selector.selectorType', function ($query) {
                    $query->title();
                })
                ->first()) {
                $title = $result->value;
                $crawl_last_date = $result->created_at;
            }
            $regular_price = 0;
            if ($result = $pythonBotProduct
                ->results()
                ->whereHas('selector.selectorType', function ($query) {
                    $query->price();
                })
                ->first()) {
                $regular_price = str_replace([','], [''], $result->value);
                $crawl_last_date = $result->created_at;
            }
            $permalink = $pythonBotProduct->siteLink->pythonBot?->user?->seller?->website .
                $pythonBotProduct->siteLink->link;

            $product_id = $pythonBotProduct->product_id;
            if (!$product_id) {
                // todo
            }

            if ($user_id && $title) {
                $data = [
                    'user_id' => $user_id,
                    'title' => $title,
                    'product_id' => $pythonBotProduct->product_id,
                    'external_product_id' => 0,
                    'regular_price' => $regular_price,
                    'sale_price' => $regular_price,
                    'status' => 'a',
                    'state' => 's',
                    'select' => 'u',
                    'permalink' => $permalink, //$pythonBotProduct->siteLink->link,
                    'categories' => '[]',
                    'images' => '[]',
                    'custom_fields' => '[]',
                    'attributes' => '[]',
                    'variations' => '[]',
                    'crawl_last_date' => $crawl_last_date,
                    'python_bot_product_id' => $pythonBotProduct->id,
                ];

                DB::table('api_sb_products')->insert($data);
            }
        }
    }

    /**
     * @param $id
     */
    private function removeFromCustomerPanel($id)
    {
        $pythonBotProduct = PythonBotProduct::find($id);

        if ($pythonBotProduct && $pythonBotProduct->sbProduct) {
            $pythonBotProduct->sbProduct->delete();
        }
    }

    /**
     * Update the specified resource in storage.
     * @throws AuthorizationException
     */
    public function update(PythonProductRequest $request, string $id): JsonResponse
    {
        $this->authorize('update', $this->model_name);
        $data = $request->only([
            'site_link_id',
            'product_id',
            'results',
            'status'
        ]);

        if ($request->ids) {
            $this->pythonProduct->updateAllByIds($request->ids, $data);
        } else {
            if ($request->comment || $request->reject_cause_id) {
                $pythonProduct = $this->pythonProduct->getById($id);
                if ($pythonProduct) {

                    if ($pythonProduct->status === 'tr' && $data['status'] === 'a') {
                        $pythonProduct->siteLink->update(['check' => 0]);
                    }

                    PythonBotRejectHistory::create([
                        'reject_cause_id' => $request->reject_cause_id,
                        'python_product_id' => $id,
                        'comment' => $request->comment,
                        'user_id' => Auth::user()->id,
                        'old_status' => $pythonProduct->status,
                        'new_status' => $request->status
                    ]);
                }
            }

            $this->pythonProduct->update($id, $data);

            $status = $data['status'] ?? null;

            switch ($status) {
                case 'a':
                    $this->send2CustomerPanel($id);
                    break;
                case 'p':
                case 'tr':
                case 'pr':
                    $this->removeFromCustomerPanel($id);
                    break;
            }
        }

        return response()->json(['message' => 'python products updated successfully'], 200);
    }

    /**
     * Remove the specified resource from storage.
     * @throws AuthorizationException
     */
    public function destroy(string $id): JsonResponse
    {
        $this->authorize('delete', $this->model_name);

        try {
            $this->pythonProduct->destroy($id);
            return response()->json(['message' => 'python product deleted!'], 200);
        } catch (Exception $e) {
            return response()->json(['message' => 'python product not found!'], 422);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function destroyAll(Request $request): JsonResponse
    {
        $this->authorize('delete', $this->model_name);

        try {
            $this->pythonProduct->destroyAllSelected($request->ids);
            return response()->json(['message' => 'python product deleted!'], 200);
        } catch (Exception $e) {
            return response()->json(['message' => 'python product not found!'], 422);
        }
    }

    public function getSiteLinks($initial = false)
    {
        $this->authorize('view', $this->model_name);
        $siteLinks = PythonBotSiteLink::filter()
            //            ->with([
            //                'user' => function($query){
            //                    $query->select('id','name');
            //                },
            //                'user.seller' => function($query){
            //                    $query->select('id','store_name','user_id');
            //                }
            //            ])
            ->select('user_id', 'id', 'status')
            ->get();

        $result = [];
        foreach ($siteLinks as $siteLink) {
            //            $result[] = (object) ['title' => $siteLink->user ? $siteLink->user->seller->store_name : '','value' => $bot->id];
        }
        if ($initial) {
            return $result;
        }
        return response(['site_links' => $result], 200);
    }

    public function rejectUpdate(PythonBotProduct $botProduct, RejectProductRequest $request)
    {
        $botProduct->update([
            'status' => $request->status
        ]);

        PythonBotRejectHistory::create([
            'reject_cause_id' => $request->reject_cause_id,
            'python_product_id' => $botProduct->id,
            'user_id' => auth()->user()->id,
            'comment' => $request->comment,
            'old_status' => 'p',
            'new_status' => $request->status,
        ]);

        return response(['message' => 'update successfully']);
    }
}
