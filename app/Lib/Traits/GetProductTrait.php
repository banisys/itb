<?php

namespace App\Lib\Traits;

use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Trait GetProductTrait
 * @package App\Lib\Traits
 */
trait GetProductTrait
{

    /**
     * @param $product_id
     * @return array|mixed
     */
    public function getProduct($product_id): mixed
    {
        // cacheKey
        $cacheKey = 'product-' . $product_id;
        return Cache::remember($cacheKey, 900, function () use ($product_id) {
            $date = now();
            $date->subDays(15)->format('Y-m-d H:i:s');
            $product = Product::select([
                DB::raw('COUNT(DISTINCT wp_api_prices.id) AS sellers_count'),
                'api_products.id',
                'api_products.category_id',
                'api_products.brand_id',
                'api_products.name',
                'api_products.title',
                'api_products.page_title',
                'api_products.meta_keywords',
                'api_products.meta_description',
                'api_products.status',
                'api_products.clicks',
                'api_products.users_score_average',
                'api_products.users_score_count',
                'api_products.created_at',
                'api_products.updated_at',
                'api_products.robots',
                'api_products.last_price_updated_at',
                'api_products.part_number',
                'api_products.lock_pricing',
                'api_products.creator_sys',
                'api_products.visible',
                'api_products.score_1_count',
                'api_products.score_2_count',
                'api_products.score_3_count',
                'api_products.score_4_count',
                'api_products.score_5_count'])->
            leftJoin('api_prices', function ($join) use ($date) {
                $join
                    ->on('api_prices.product_id', '=', 'api_products.id')
                    ->where('api_prices.status', 'p')
                    ->where('api_prices.updated_at', '>=', $date);
            })->
            with([
                'images' => function ($query) {
                    $query->select(['api_files.id', 'fileable_id', 'fileable_type', 'path', 'alt', 'title']);
                },
                'brand' => function ($query) {
                    $query->select(['api_brands.id', 'name', 'alias', 'page_title']);
                },
                'category' => function ($query) {
                    $query->select(['api_categories.id', 'name', 'alias', 'page_title', 'meta_keywords', 'meta_description',
                        'description', '_lft', '_rgt', 'parent_id']);
                },
                'cfields' => function ($query) {
                    $query->select(['api_cfields.id', 'label', 'name', 'api_cfields.type', 'unit']);
                },
                'faqs' => function ($query) {
                    $query->select(['api_faqs.id', 'product_id', 'category_id', 'answer', 'question']);
                },
                'comments' => function ($query) {
                    $query
                        ->select(['api_comments.id', 'user_id', 'parent_id', 'commentable_id', 'commentable_type', 'name',
                            'score', 'text', 'created_at'])
                        ->where('api_comments.status', 'p')
                        ->whereNull('parent_id')
                        ->orderBy('id', 'desc');
                },
                'comments.children' => function ($query) {
                    $query
                        ->select(['api_comments.id', 'user_id', 'parent_id', 'commentable_id', 'commentable_type',
                            'name', 'score', 'text', 'created_at'])
                        ->where('api_comments.status', 'p')
                        ->orderBy('id', 'desc');
                },
                'comments.children.user' => function ($query) {
                    $query
                        ->select(['api_users.id', 'name', 'role_id']);
                },
                'comments.children.user.seller' => function ($query) {
                    $query
                        ->select(['api_sellers.id', 'user_id', 'store_name', 'alias']);
                },
                'comments.user' => function ($query) {
                    $query
                        ->select(['api_users.id', 'name', 'role_id']);
                },
                'comments.user.seller' => function ($query) {
                    $query
                        ->select(['api_sellers.id', 'user_id', 'store_name', 'alias']);
                },
                'productDescription' => function ($query) {
                    $query->select(['api_product_descriptions.id', 'product_id', 'description', 'pics_description']);
                },
                'announce'
            ])
                ->where('api_products.id', $product_id)
                ->where('api_products.status', 'p')
                ->groupBy('api_products.id')
                ->first();
            // Correct description for amp
            if ($product && $product->productDescription) {
                $product->productDescription->makeDescriptionAmp();
            }
            return $product;
        });
    }

    /**
     * @param int $brandId
     * @param int $categoryId
     * @return JsonResponse
     */
    public function getAllProducts(int $brandId, int $categoryId): JsonResponse
    {
        $products = [];
        if ($brandId > 0 && $categoryId > 0) {
            $products = DB::table('api_products')
                ->select(['id', 'name'])
                ->where('brand_id', $brandId)
                ->where('category_id', $categoryId)
                ->where('api_products.status', 'p')
                ->orderBy('name', 'asc')
                ->get();
        }

        return response()->json($products, 200);
    }

}
