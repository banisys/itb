<?php

namespace App\Http\Controllers\Api\V1\SellerPanel;

use App\Models\Brand;
use App\Models\Category;
use App\Models\SbProduct;

class EssentialMethods
{
    /**
     * @param $product
     * @param $user
     * @return array
     */
    static function relatedProductDetails($product, $user): array
    {
        $details = [
            'price_id' => null,
            'price_guaranty_id' => null,
            'price_processing' => 0,
            'price_status' => 'p',
            'price_amount' => 0,
            'price_clicks' => 0,
            'price_description' => null,
            'price_guaranty_duration' => 0,
            'user_priced' => false,
            'priced_by' => null,
            'priced_bot_url' => null,
        ];
        $related_price = $user->prices()
            ->where('product_id', $product['id'])
            ->first();
        $sbProductCount = SbProduct::where('user_id',$user->id)->where('product_id',$product['id'])->count();
        if ($related_price) {
            $details['price_id'] = $related_price->id;
            $details['price_guaranty_id'] = $related_price->guaranty_id;
            $details['price_processing'] = $related_price->processing;
            $details['price_status'] = $related_price->status;
            $details['price_amount'] = $related_price->amount;
            $details['price_clicks'] = $related_price->clicks;
            $details['price_description'] = $related_price->description;
            $details['price_guaranty_duration'] = $related_price->guaranty_duration;
            $details['user_priced'] = true;
            $details['priced_by'] = $related_price->last_updated_by;
            $details['price_bot_url'] = $related_price->bot_url;
            $details['price_has_sb_product'] = (bool) $sbProductCount;
        }
        $related_brand = Brand::find($product['brand_id']);
        $details['product_brand_name'] = $related_brand ? $related_brand->page_title : '';
        $category = Category::find($product['category_id']);
        $category->getParentsAttribute()->sortBy('id')->pluck('name', 'id')->toArray();
        $details['product_category_inheritance'] = $category->getParentsAttribute()->sortBy('id')->pluck('name', 'id')->toArray();
        $current_category = [$category->id => $category->name];
        $details['product_category_inheritance'] = $details['product_category_inheritance'] + $current_category;
        return $details;
    }
}
