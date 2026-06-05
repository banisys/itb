<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Kalnoy\Nestedset\NodeTrait;


/**
 * Class Page
 * @package App
 */
class Page extends Model
{


    use NodeTrait;
    use UserActionsObserverableTrait;


    protected $table = 'api_pages';
    protected $fillable = ['name', 'label', 'title', 'page_title', 'meta_keywords', 'meta_description',
        'description', 'css_class', 'modules', 'bannerservices', 'parent_id', 'status', 'route_uri',
        'route_name', 'type'];

    /**
     * @return BelongsToMany
     */
    public function modules(): BelongsToMany
    {
        return $this->belongsToMany(Module::class, 'api_module_page', 'page_id', 'module_id');
    }

    /**
     * @return BelongsToMany
     */
    public function activeItTakhfifBanners(): BelongsToMany
    {
        return $this->belongsToMany(ItTakhfifBanner::class, 'api_category_it_takhfif_banner', 'category_id', 'banner_id');
    }

    /**
     * name: uses in breadcrumb
     * title: uses as h1
     * page_title: uses as browser title
     *
     * @param array $postfix
     */
    public function prepareSeo(array $postfix = ['name' => '', 'title' => '', 'page_title' => ''])
    {
        // breadcrumb
        $temp = [];
        if ($this->attributes['label']) {
            $temp[] = $this->attributes['label'];
        }

        if (isset($postfix['name']) && $postfix['name']) {
            $temp[] = $postfix['name'];
        }

        $this->attributes['name'] = join(' ', $temp);

        // h1
        $temp = [];
        if ($this->attributes['title']) {
            $temp[] = $this->attributes['title'];
        }

        if (isset($postfix['title']) && $postfix['title']) {
            $temp[] = $postfix['title'];
        }

        $this->attributes['title'] = join(' ', $temp);

        // browser title
        $temp = [];
        if ($this->attributes['page_title']) {
            $temp[] = $this->attributes['page_title'];
        }

        if (isset($postfix['page_title']) && $postfix['page_title']) {
            if (isset($this->attributes['route_name'])) {
                switch ($this->attributes['route_name']) {
                    case 'site.product':
                    case 'site.category.products':
                    case 'site.category.brand.products':
                        $temp = [];
                        break;

                }
            }

            $temp[] = $postfix['page_title'];
        }

        $temp[] = '-';
        if($this->attributes['type'] == 'ad') {
            $temp[] = 'آی تی آگهی';
        } else {
            $temp[] = __('ITBazar');
        }

        $this->attributes['page_title'] = join(' ', $temp);

        if (isset($postfix['meta_keywords'])) {
            $this->attributes['meta_keywords'] = $postfix['meta_keywords'];
        }

        if (isset($postfix['meta_description'])) {
            $this->attributes['meta_description'] = $postfix['meta_description'];
        }

    }
}
