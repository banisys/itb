<?php

namespace App\Lib\Traits;

use App\Models\Category;
use App\Models\Page;
use App\Models\Product;
use Illuminate\Http\Request;

/**
 * Trait GetBannersTrait
 * @package App\Lib\Traits
 */
trait GetBannersTrait
{

    /**
     * @param $cacheKey
     * @param Page $page
     * @param Category|null $category
     * @param Product|null $product
     * @return array|bool
     */
    public function getBanners($cacheKey, Page $page, Category $category = null, Product $product = null): bool|array
    {
        $request = Request::capture();

        $position = $request->input('position', null);
        if (!$position) {
            return false;
        }


        $modules = $this->getModules($cacheKey, $page, $category, $product);


        if (!isset($modules[$position])) {
            return false;
        }


        $result = [];
        foreach ($modules[$position] as $module) {
            if ($module->bannerService && $module->bannerService->data && $module->image) {
                $ret = [
//                    'link' => route('site.redirect.banner', ['id' => $module->id]),
                    'link' => $module->bannerService->data['image']->link,
                    'analytics' => $module->bannerService->data['analytics'],
                    'target' => $module->bannerService->data['image']->link_target,
//                    'rel' => $module->bannerService->data['image']->rel,
                    'rel' => 'sponsored nofollow noopener',
                    'type' => $module->image->type,
                    'alt' => $module->image->alt,
                    'title' => $module->image->title,
                    'url' => $module->image->url,
                    'poster' => $module->image->type === 'video' ? str_replace('-xx.mp4', '-poster-xx.jpg', $module->image->url['xx']) : '',
                ];
                $result[] = $ret;
            }
        }


        return $result;
    }

}
