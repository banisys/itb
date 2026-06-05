<?php

namespace App\Lib\Traits;

use App\Models\Category;
use App\Models\Product;
use Curl\Curl;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

/**
 * Trait GetRelatedArticlesTrait
 * @package App\Lib\Traits
 */
trait GetRelatedArticlesTrait
{

    /**
     * @param null $category_id
     * @param null $product_id
     * @return mixed
     */
    public function getRelatedArticles($category_id = null, $product_id = null): mixed
    {
        $category = null;
        if ($category_id) {
            $category = Category::select(['id', 'name', 'parent_id'])
                ->where('id', $category_id)
                ->with(['parent' => function ($query) {
                    $query->select(['id', 'name']);
                }])
                ->first();
        }

        $product = null;
        if ($product_id) {
            $product = Product::select(['id', 'category_id'])
                ->with([
                    'category' => function ($query) {
                        $query->select(['id', 'name', 'parent_id']);
                    },
                    'category.parent' => function ($query) {
                        $query->select(['id', 'name', 'parent_id']);
                    }
                ])
                ->where('id', $product_id)
                ->first();
        }

        $tag_category = isset($category) ? $category->name : ((isset($product) && $product->category) ? $product->category->name : '');
        $tag_parent_category = (isset($category) && $category->parent) ? $category->parent->name : ((isset($product) && $product->category) ? $product->category->parent->name : '');

        //dd($tag_category, $tag_parent_category);

        $curl = new Curl();


        $request = Request::capture();
        if ($request->getClientIp() == '127.0.0.1') {
            //$url = 'http://127.0.0.1/projects/itbazar.com/git-client/itb/public/json/articles';
            $url = 'https://www.itbazar.com/json/articles';
        } else {
            $url = route('site.json.articles');
        }


        $curl->get($url, [
            'wp' => 1,
            'tag_category' => $tag_category,
            'tag_parent_category' => $tag_parent_category,
        ]);


        if ($curl->error) {
            return [];
        }


        return $curl->response;
    }

    /**
     * @param null $category_id
     * @param null $product_id
     * @return mixed
     *
     * @deprecated
     */
    public function getRelatedArticlesOld($category_id = null, $product_id = null): mixed
    {
        $cacheKey = 'related-articles:' . $category_id . ':' . $product_id;


        // check cache state
        $this->checkCacheState($cacheKey);


        return Cache::remember($cacheKey, 900, function () use ($category_id, $product_id) {
            if ($category_id) {
                $category = $this->getCategory($category_id);
            }

            if ($product_id) {
                $product = $this->getProduct($product_id);
            }

            $tag_category = isset($category) ? $category->name : (isset($product) ? $product->category->name : '');
            $tag_parent_category = (isset($category) && $category->parent) ? $category->parent->name : (isset($product) ? $product->category->parent->name : '');

            $curl = new Curl();

            $request = Request::capture();
            if ($request->getClientIp() == '127.0.0.1') {
                $url = 'http://127.0.0.1/projects/itbazar.com/git-client/itb/public/json/articles';
            } else {
                $url = route('site.json.articles');
            }

            $curl->get($url, [
                'wp' => 1,
                'tag_category' => $tag_category,
                'tag_parent_category' => $tag_parent_category,
            ]);


            if ($curl->error) {
                return [];
            }


            return $curl->response;
        });
    }

}
