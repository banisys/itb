<?php

namespace App\Http\Controllers\Api\V1\Mag;

use App\Http\Controllers\SiteController;
use App\Models\Brand;
use App\Models\Category;
use App\Models\MinPrice;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Class HomeController
 * @package App\Http\Controllers
 */
class ProductController extends SiteController
{
    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $minPrices = MinPrice::when($request->input('category_id'), function ($q) use ($request) {
            $category = Category::find($request->input('category_id'));
            if (optional($category)->parent_id) {
                $q->where('category_id', $request->input('category_id'));
            } else {
                $categoriesId = Category::where('parent_id', optional($category)->id)->pluck('id');
                $q->whereIn('category_id', $categoriesId);
            }
        })
            ->when($request->input('brand_id'), function ($q) use ($request) {
                $q->where('brand_id', $request->input('brand_id'));
            })
            ->when($request->input('product_ids'), function ($q) use ($request) {
                $productIds = explode(",", $request->input('product_ids'));
                $q->whereIn('product_id', $productIds);
            })
            ->when($request->input('tag_names'), function ($q) use ($request) {
                $categoryNames = [];
                $brandNames = [];

                foreach ($request->input('tag_names') as $tagName)
                    preg_match('/[\x{0600}-\x{06FF}]/u', $tagName) ?
                        array_push($categoryNames, $tagName) :
                        array_push($brandNames, $tagName);

                $categoryIds = Category::whereIn('name', $categoryNames)->pluck('id');
                $brandIds = Brand::whereIn('name', $brandNames)->pluck('id');

                if ($categoryIds->count()) $q->whereIn('category_id', $categoryIds);
                if ($brandIds->count()) $q->whereIn('brand_id', $brandIds);
            })
            ->whereHas('product', function ($q) {
                $q->where('status', 'p');
            })
            ->with([
                'product:id,name',
                'product.image:fileable_id,fileable_type,path',
                'product.minPrice:product_id,min_price_amount_desc,sellers_count'
            ])
            ->latest('sellers_count')->take(10)->get();

        $products = [];
        foreach ($minPrices as $minPrice) array_push($products, $minPrice->product);

        return response()->json($products, 200);
    }
}
