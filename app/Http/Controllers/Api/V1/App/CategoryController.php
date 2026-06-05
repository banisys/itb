<?php

namespace App\Http\Controllers\Api\V1\App;

use App\Events\PageSpeedLogEvent;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Setting;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

/**
 * Class CategoryController
 * @package App\Http\Controllers\Api\V1\App
 * December 25, 2023
 */
class CategoryController extends Controller
{

    public function popular(Request $request): JsonResponse
    {
        $type = $request->input('type', 'pinned');
        $page = $request->input('page', 1);

        $result = Cache::remember('app.products.carousel.popular.' . $type . '.' . $page, 900, function () use ($request, $type) {
            if (!in_array($type, ['pinned', 'unpinned'])) {
                abort(404);
            }

            if (!$widget_popular_products_setting = Setting::get('widget.popular.products', null)) {
                return response()->json(['message' => 'widget.popular.products setting not sets!'], 500);
            }
            $widget_popular_products_setting = json_decode($widget_popular_products_setting, true);

            // get category ids for pinned and unpinned
            $selected_category_ids = array_map(function ($cat) {
                return $cat['id'];
            }, $widget_popular_products_setting["{$type}_selected_categories"]);

            //Log::info(json_encode($selected_category_ids));
            //dd($selected_category_ids);

            // load list
            $categories = $this->getModelQuery()
                ->whereIn('api_categories.id', $selected_category_ids)
                ->paginate(2);

            // prepare list
            foreach ($categories as &$category) {
                $category->products = $category->getLimitedProducts(10);
                $this->prepareModelObject($category, true);
            }

            return $this->fix_images_url($categories);
        });

        // run page-speed-log event just before return data
        event(new PageSpeedLogEvent('app-products-carousel-popular'));

        return response()->json($result, 200);
    }

    public function home(): JsonResponse
    {
        $result = Cache::remember('app.categories.home', 900, function () {
            $category_ids = Setting::get('app.categories.home', null);
            $category_ids = json_decode($category_ids);

            $cat_ids = [];
            foreach ($category_ids as $group) {
                $cat_ids = array_merge($cat_ids, $group);
            }


            // load list
            $categories = $this->getModelQuery()
                ->whereIn('id', $cat_ids)
                ->get();

            // prepare list
            $result = [];
            foreach ($categories as $category) {
                $this->prepareModelObject($category);
            }

            foreach ($category_ids as $i => $group) {
                foreach ($group as $item) {
                    $result[$i][] = $categories[$categories->search(function ($category) use ($item){
                        return $category->id === $item;
                    })];
                }
            }

            return $result;
        });

        // run page-speed-log event just before return data
        event(new PageSpeedLogEvent('app-categories-home'));

        return response()->json($result, 200);
    }

    /**
     * @param Authenticatable|null $user
     * @return mixed
     * December 25, 2023
     */
    public function getModelQuery(Authenticatable $user = null): mixed
    {
        return Category::select(['id', 'name']);
    }

    /**
     * @param Model $object
     * December 25, 2023
     */
    public function prepareModelObject(Model $object, $has_products = false): void
    {
        if ($has_products) {
            foreach ($object->products as $product) {
                $min = $product->minimumPriceAll();
                $product->amount = $min ? $min->amount : 0;

                $product->makeHidden(['category_id', 'link', 'modified_at', 'amp_link',
                    'minimumPriceBot', 'minimumPriceMan']);

                if ($image = $product->image) {
                    $image->checkHidden();
                }
            }
        }

        $object->makeHidden(['link', 'amp_link', 'price_list_link']);
    }

    /**
     * @param $categories
     * @return mixed
     * January 15, 2024
     */
    private function fix_images_url($categories): mixed
    {
        $categories = json_decode(json_encode($categories), true);

        foreach ($categories['data'] as &$col) {
            foreach ($col['products'] as &$product) {
                if (isset($product['image'])) {
                    $product['image']['url'] = [
                        'tiny_2x' => $product['image']['url']['tiny_2x'] ?? null,
                    ];
                }
            }
        }

        return $categories;
    }

}