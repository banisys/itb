<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Category;
use App\Http\Controllers\SiteController;
use App\Lib\Traits\GetCategoriesTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Class CategoryController
 * @package App\Http\Controllers\Api\V1
 */
class CategoryController extends SiteController
{

    use GetCategoriesTrait;

    /**
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        $categories = $this->getCategories();
        return response()->json(['categories' => $categories], 200);
    }

    /**
     * @return JsonResponse
     */
    public function categoriesBrands(): JsonResponse
    {
        $result = Cache::rememberForever('all-categories-brands', function () {
            $data = [];

            // all_parent_categories
            $data['all_parent_categories'] = Category::select(['id', 'name'])
                ->whereNull('parent_id')
                ->orderBy('name', 'asc')
                ->get();

            // all_categories
            $data['all_categories'] = Category::select('id', 'name', 'parent_id')
                ->whereNotNull('parent_id')
                ->orderBy('name', 'asc')
                ->get();

            // all_brands
            $data['all_brands'] = DB::table('api_brand_category')
                ->select('api_brands.id', 'api_brand_category.category_id', 'api_brands.name')
                ->leftJoin('api_brands', 'api_brands.id', '=', 'api_brand_category.brand_id')
                ->orderBy('api_brands.name', 'asc')
                ->get();

            return $data;
        });

        return response()->json($result, 200);
    }

}
