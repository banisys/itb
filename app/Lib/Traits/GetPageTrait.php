<?php

namespace App\Lib\Traits;

use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;

/**
 * Trait GetPageTrait
 * @package App\Lib\Traits
 */
trait GetPageTrait
{    
    /**
     * @param $cacheKey
     * @param array $postfix
     * @return mixed
     */
    public function GetPage($cacheKey, Array $postfix = ['name' => '', 'title' => '', 'page_title' => '']): mixed
    {
        $cacheKey = 'page-' . $cacheKey;

        // check cache state
        $this->checkCacheState($cacheKey);

        $page = Cache::remember($cacheKey, 900, function () use ($postfix) {
            $route = Route::current();

            $page = Page::select('id', 'name', 'label', 'title', 'route_uri', 'route_name', 'type', 'page_title', 'meta_keywords',
                'meta_description', 'description', 'css_class', 'parent_id', '_lft', '_rgt')
                ->with([
                    'parent' => function ($query) {
                        $query->select('id', 'name', 'label', 'title', 'route_uri', 'route_name', 'type', 'page_title', 'meta_keywords',
                            'meta_description', 'description', 'css_class', 'parent_id', '_lft', '_rgt');
                    },
                    'parent.parent' => function ($query) {
                        $query->select('id', 'name', 'label', 'title', 'route_uri', 'route_name', 'type', 'page_title', 'meta_keywords',
                            'meta_description', 'description', 'css_class', 'parent_id', '_lft', '_rgt');
                    }
                ])
                //->withCount(['activeItTakhfifBanners'])
                ->where('route_name', $route->getName())
                ->first();


            if ($page) {
                $page->prepareSeo($postfix);
            }

            return $page;
        });

        $request = Request::capture();
        $page_num = (int)$request->input('page', null);
        if ($page_num > 1) {
            $page['page_title'] = str_replace(' - آی تی بازار', '', $page['page_title']) .
                ' - ' . 'صفحه ' . $page_num . ' - ' . 'آی تی بازار';
        }

        return $page;
    }

}
