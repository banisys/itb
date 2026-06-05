<?php

namespace App\Http\Controllers\Site;

use App\Models\Brand;
use App\Models\CField;
use App\Http\Controllers\Controller;
use App\Lib\Traits\GetCategoriesTrait;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Class AgahiController
 * @package App\Http\Controllers\Site
 */
class AgahiController extends Controller
{

    use GetCategoriesTrait;

    /**
     * @param Request $request
     * @return mixed
     */
    public function categories(Request $request): mixed
    {
        return $this->getCategories();
    }

    /**
     * @param Request $request
     * @return mixed
     */
    public function products(Request $request): mixed
    {
        $cacheKey = 'agahi-products';

        return Cache::remember($cacheKey, 900, function () {
            return DB::table('api_products')
                ->select('id', 'name', 'category_id', 'brand_id')
                ->where('status', 'p')
                ->whereNull('product_id')
                ->orderBy('id', 'asc')
                ->get();
        });
    }

    /**
     * @param Request $request
     * @return mixed
     */
    public function pages(Request $request): mixed
    {
        $cacheKey = 'agahi-pages';

        return Cache::remember($cacheKey, 900, function () {
            return Page::get()->toTree();
        });
    }

    /**
     * @param Request $request
     * @return mixed
     */
    public function cFields(Request $request): mixed
    {
        $cacheKey = 'agahi-c-fields';

        return Cache::remember($cacheKey, 900, function () {
            return CField::select(['id', 'label', 'name'])->get();
        });
    }

    /**
     * @param Request $request
     * @return mixed
     */
    public function brands(Request $request): mixed
    {
        $cacheKey = 'agahi-brands';

        return Cache::remember($cacheKey, 900, function () {
            return Brand::select(['id', 'name', 'page_title'])->get();
        });
    }

    /**
     * @param Request $request
     * @return mixed
     */
    public function brandCategory(Request $request): mixed
    {
        $cacheKey = 'agahi-brand-category';

        return Cache::remember($cacheKey, 900, function () {
            return DB::table('api_brand_category')->select(['brand_id', 'category_id'])->get();
        });
    }



}
