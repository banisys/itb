<?php

namespace App\Http\Controllers\Admin;

use App\Models\DigikalaCategory;
use App\Models\DigikalaProduct;
use App\Http\Controllers\AdminController;
use App\Jobs\DigikalaSetCategories;
use App\Jobs\DigikalaSetProductsDetail;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Class DigikalaController
 * @package App\Http\Controllers\Admin
 */
class DigikalaController extends AdminController
{
    /** Categories
     *
     * mobile-phone
     * tablet-ebook-reader
     * laptop
     * camera
     * computer-parts
     * office-machines
     * wearable-gadget
     * accessories-main
     * internet-services
     * game-console
     *
    */

    protected $category;
    protected array $products = [];

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * @return JsonResponse
     */
    public function getCategoryLinks(): JsonResponse
    {
        $categories = DigikalaCategory::paginate(10);

        return response()->json(compact('categories'), 200);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function setCategoryLinks(Request $request): JsonResponse
    {
        /*$request->category = 'mobile-phone';
        $request->from_page = 2;
        $request->to_page = 4;*/
        // Check authorization
        $this->authorize('update', ['App\Models\Digikala']);
        try {
            if($this->category = $request->category) {
                $fromPage = (int)($request->from_page);
                if($fromPage < 2) {
                    $fromPage = 2;
                }

                $toPage = (int)($request->to_page);

                /**
                 * sort=1
                 * 7: پرفروش‌ترین‌
                 * 22: مرتبط‌ترین
                 * 4: پربازدیدترین
                 * 1: جدیدترین
                 * 20: ارزان‌ترین
                 * 21: گران‌ترین
                 * 25: سریع‌ترین ارسال
                 * 27: پیشنهادات خریداران
                 */

                // The first page fetched here in order to set $toPage
                $data = file_get_contents('https://api.digikala.com/v1/categories/'.$this->category.'/search/?sort=1&page=1');
                $data = json_decode($data, true);
                if(isset($data['data']['products']) && count($data['data']['products'])) {
                    $totalPages = $data['data']['pager']['total_pages'];
                    if($toPage > $totalPages) {
                        $toPage = $totalPages;
                    }

                    $params = [
                        'category' => $this->category,
                        'page' => 1,
                    ];

                    DigikalaSetCategories::dispatch($params)->onQueue('digikala-categories');

                    for($page = $fromPage; $page <= $toPage; $page++) {
                        $params['page'] = $page;
                        DigikalaSetCategories::dispatch($params)->onQueue('digikala-categories');
                    }
                }
            } else {
                return response()->json(['message' => 'دسته بندی انتخاب نشده است!'], 422);
            }
        } catch (\Exception $e) {
            $message = $e->getMessage() . ' in file: ' . $e->getFile() . ' on line: ' . $e->getLine();
            Log::error($message);
            return response()->json([
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ], 500);
        }

        $categoryRemaining = DB::table('api_jobs')->where('queue', 'digikala-categories')->count();

        return response()->json([
            'message' => 'دسته بندی '.$this->category.' در صف بروزرسانی قرار گرفت.',
            'categoryRemaining' => $categoryRemaining,
        ], 200);
    }

    /**
     * @return JsonResponse
     */
    public function getProductsDetail(): JsonResponse
    {
        $products = DigikalaProduct::paginate(10);

        return response()->json(compact('products'), 200);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function setProductsDetail(Request $request): JsonResponse
    {
        /*$request->category = 'mobile-phone';
        $request->from_page = 3;
        $request->to_page = 4;*/
        $this->authorize('update', ['App\Models\Digikala']);
        try {

            if($this->category = $request->category) {
                $fromPage = (int)($request->from_page);
                if ($fromPage < 1) {
                    $fromPage = 1;
                }

                $toPage = (int)($request->to_page);
                if ($toPage < 1) {
                    $toPage = 500;
                }

                $params = ['category' => $this->category];
                for($page = $fromPage; $page <= $toPage; $page++) {
                    $params['page'] = $page;
                    DigikalaSetProductsDetail::dispatch($params)->onQueue('digikala-products');
                }
            } else {
                return response()->json(['message' => 'دسته بندی انتخاب نشده است!'], 422);
            }
        } catch (\Exception $e) {
            $message = $e->getMessage() . ' in file: ' . $e->getFile() . ' on line: ' . $e->getLine();
            Log::error($message);
            return response()->json([
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ], 500);
        }

        $productRemaining = DB::table('api_jobs')->where('queue', 'digikala-products')->count();

        return response()->json([
            'message' => 'محصولات دسته بندی '.$this->category.' در صف بروزرسانی قرار گرفت.',
            'productRemaining' => $productRemaining,
        ], 200);
    }
}
