<?php

namespace App\Http\Controllers\Api\V1\App;

use App\Events\PageSpeedLogEvent;
use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ProductController extends Controller
{

    public function selling(Request $request): JsonResponse
    {
        $result = Cache::remember('app.products.carousel.selling', 900, function () {
            $products = $this->getModelQuery()
                ->take(5)
                ->orderBy('clicks', 'desc')
                ->get();

            // prepare list
            foreach ($products as &$product) {
                $this->prepareModelObject($product);
            }

            return [
                'data' => $this->fix_images_url($products)
            ];
        });

        // run page-speed-log event just before return data
        event(new PageSpeedLogEvent('app-products-carousel-selling'));

        return response()->json($result, 200);
    }

    public function new(Request $request): JsonResponse
    {
        $result = Cache::remember('app.products.carousel.new', 900, function () {
            $products = $this->getModelQuery()
                ->take(5)
                ->orderBy('id', 'desc')
                ->get();

            // prepare list
            foreach ($products as &$product) {
                $this->prepareModelObject($product);
            }

            return [
                'data' => $this->fix_images_url($products)
            ];
        });

        // run page-speed-log event just before return data
        event(new PageSpeedLogEvent('app-products-carousel-new'));

        return response()->json($result, 200);
    }

    /**
     * @param Authenticatable|null $user
     * @return mixed
     * December 25, 2023
     */
    public function getModelQuery(Authenticatable $user = null): mixed
    {
        return Product::select(['id', 'name', 'category_id'])
            ->withCount(['pricesAll as sellers_count'])
            ->with([
                'minimumPriceBot' => function ($query) {
                    $query->select(['id', 'product_id', 'amount', 'last_updated_by']);
                },
                'minimumPriceMan' => function ($query) {
                    $query->select(['id', 'product_id', 'amount', 'last_updated_by']);
                },
                'image' => function ($query) {
                    $query->select(['id', 'fileable_id', 'fileable_type', 'path', 'title', 'alt']);
                }
            ])
            ->where('status', 'p')
            ->where(function ($query) {
                $query
                    ->whereHas('minimumPriceBot')
                    ->orWhereHas('minimumPriceMan');
            });
    }

    /**
     * @param Model $object
     * December 25, 2023
     */
    public function prepareModelObject(Model $object): void
    {
        $min = $object->minimumPriceAll();
        $object->amount = $min ? $min->amount : 0;

        $object->makeHidden(['category_id', 'link', 'modified_at', 'amp_link',
            'minimumPriceBot', 'minimumPriceMan']);

        if ($image = $object->image) {
            $image->checkHidden();
        }
    }

    /**
     * @param $products
     * @return mixed
     * January 15, 2024
     */
    private function fix_images_url($products): mixed
    {
        $products = json_decode(json_encode($products), true);

        foreach ($products as &$product) {
            if (isset($product['image'])) {
                $product['image']['url'] = [
                    'tiny_2x' => $product['image']['url']['tiny_2x'] ?? null,
                ];
            }
        }

        return $products;
    }

}