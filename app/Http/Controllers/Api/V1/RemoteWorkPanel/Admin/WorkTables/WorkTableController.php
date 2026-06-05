<?php

namespace App\Http\Controllers\Api\V1\RemoteWorkPanel\Admin\WorkTables;

use App\Http\Controllers\Controller;
use App\Lib\Traits\GetOptionsTrait;
use App\Models\Category;
use App\Models\Product;
use App\Models\PythonBotProduct;
use App\Models\PythonBotRejectHistory;
use App\Models\PythonBotSetting;
use App\Repositories\Admin\ProductRepository;
use App\Repositories\Admin\PythonProductRepository;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class WorkTableController extends Controller
{
    use GetOptionsTrait;
    /**
     * @var ProductRepository
     */
    private ProductRepository $product;

    /**
     * @var PythonProductRepository
     */
    private PythonProductRepository $pythonProduct;

    /**
     * @var string
     */
    private string $model_name = 'App\Models\WorkTable';

    public function __construct(
        ProductRepository $productRepository,
        PythonProductRepository $pythonProductRepository,

    ) {
        $this->product = $productRepository;
        $this->pythonProduct = $pythonProductRepository;
    }

    public function getPythonProducts(Request $request)
    {
        $type = $request->type;
        if (!$type) {
            return response()->json(['message' => 'عدم دسترسی'], 403);
        }
        $this->checkAuthorization($type);
        $query = $request->all();
        $query['page_number'] = $request->page_number + 1;

        $data =  [
            'results' => $this->pythonProduct->getPythonProducts($type),
            'main_categories' => $this->getMainCategories(),
            'products' => $this->getProducts(true),
            'reject_causes' => $this->getRejectCauses(true),
            'query' => $query
        ];
        return response()->json($data, 200);
    }

    private function checkAuthorization($type)
    {
        switch ($type) {
            case 'a':
                $this->authorize('approved-products', $this->model_name);
                break;
            case 'pl':
                $this->authorize('pending-linked-products', $this->model_name);
                break;
            case 'p':
                $this->authorize('pending-products', $this->model_name);
                break;
            case 'pr':
                $this->authorize('permanent-rejected-products', $this->model_name);
                break;
            case 'tr':
                $this->authorize('temporary-rejected-products', $this->model_name);
                break;
            case 's':
                $this->authorize('seller-selected-products', $this->model_name);
                break;
            default:
                return response()->json(['message' => 'عدم دسترسی'], 403);
        }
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
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function getNewProduct(Request $request): JsonResponse
    {
        $this->authorize('get-new-product', $this->model_name);



        $type = $request->type;
        if (!$type) return response()->json(['message' => 'عدم دسترسی'], 403);

        $this->checkAuthorization($type);

        // $limitProductsCount = PythonBotSetting::get('limit_products_count', 1);
        // $productLimitMessage = PythonBotSetting::get('product_limit_message', 'product limit message');
        // $myProductsCount = $this->pythonProduct->getPythonProducts()->count();

        // if ($myProductsCount >= $limitProductsCount) {
        //     return response()->json(['message' => $productLimitMessage], 422);
        // }

        $productAttachMessage = PythonBotSetting::get('product_attach_message', 'product attach message');
        $pythonProducts = $this->pythonProduct->getNewProduct();
        if (count($pythonProducts) === 0) {
            return response()->json(['message' => 'در حال حاضر محصول جدیدی جهت تعیین وضعیت وجود ندارد'], 422);
        }

        return response()->json(['python_products' => $pythonProducts, 'message' => $productAttachMessage], 200);
    }

    
    public function changeProductStatus(Request $request): JsonResponse
    {
        $this->authorize('linked', $this->model_name);
        $status = $request->status;
        $pythonProductId = $request->python_product_id;
        if (!$status) {
            return response()->json(['message' => 'ارسال وضعیت الزامی است'], 422);
        }
        if (!$pythonProductId) {
            return response()->json(['message' => 'ارسال شناسه کالا و شناسه کالای رباتی الزامی است'], 422);
        }
        $pythonProduct = PythonBotProduct::whereId($pythonProductId)->first();
        if (!$pythonProduct) {
            return response()->json(['message' => 'شناسه کالای رباتی ارسال شده اشتباه است'], 401);
        }

        if (!in_array($status, ['tr', 'pr'])) {
            return response()->json(['message' => 'حساب کاربری شما امکان تغییر وضعیت به وضعیت مورد نظر را ندارد'], 401);
        } else {
            $this->checkAuthorization($status);

            $rejectCauseId = $request->reject_cause_id;
            if (!$rejectCauseId) {
                return response()->json(['message' => 'ارسال علت رد موقت یا دائم الزامی است'], 401);
            }
            PythonBotRejectHistory::create([
                'reject_cause_id' => $request->reject_cause_id,
                'python_product_id' => $pythonProductId,
                'comment' => $request->comment,
                'user_id' => Auth::user()->id,
                'old_status' => $pythonProduct->status,
                'new_status' => $status
            ]);
            $pythonProduct->status = $status;
            $pythonProduct->save();
            return response()->json(['message' => 'تغییر وضعیت کالای رباتی با موفقیت انجام شد.'], 200);
        }
    }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function linkPythonProduct(Request $request): JsonResponse
    {
        $this->authorize('linked', $this->model_name);

        $productId = $request->product_id;
        $pythonProductId = $request->python_product_id;


        if (!$productId || !$pythonProductId) {
            return response()->json(['message' => 'ارسال شناسه کالا و شناسه کالای رباتی الزامی است'], 422);
        }

        if (!Product::whereId($productId)->exists()) {
            return response()->json(['message' => 'شناسه کالای ارسالی اشتباه است'], 401);
        }

        $pythonProduct = PythonBotProduct::whereId($pythonProductId)->first();
        if (!$pythonProduct) {
            return response()->json(['message' => 'شناسه کالای رباتی ارسال شده اشتباه است'], 401);
        }

        $pythonProduct->product_id = $productId;
        $pythonProduct->status = 'a';
        $pythonProduct->save();

        return response()->json(['message' => 'اتصال کالای رباتی با موفقیت انجام شد.'], 200);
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
}
