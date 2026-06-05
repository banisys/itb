<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;

class Module extends Model
{

    use UserActionsObserverableTrait;

    protected $table = 'api_modules';
    protected $fillable = ['moduleposition_id', 'ordering', 'status', 'roles', 'note'];
    public $timestamps = false;

    public static function boot()
    {
        parent::boot();

        static::deleting(function ($module) {
            $module->image()->delete();
        });
    }

    /**
     * @return BelongsTo
     */
    public function bannerService(): BelongsTo
    {
        return $this->belongsTo(BannerService::class);
    }

    /**
     * @return BelongsToMany
     */
    public function pages(): BelongsToMany
    {
        return $this->belongsToMany(Page::class, 'api_module_page');
    }

    /**
     * @return BelongsToMany
     */
    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'api_category_module');
    }

    /**
     * @return BelongsToMany
     */
    public function categories1(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'api_category_module_1');
    }

    /**
     * @return HasOne
     */
    public function widget(): HasOne
    {
        return $this->hasOne(Widget::class);
    }

    /**
     * @return BelongsTo
     */
    public function moduleposition(): BelongsTo
    {
        return $this->belongsTo(Moduleposition::class);
    }

    /**
     * @return mixed
     */
    public function getRolesAttribute()
    {
        return json_decode($this->attributes['roles']);
    }

    /**
     * @param $val
     */
    public function setRolesAttribute($val)
    {
        $this->attributes['roles'] = json_encode($val);
    }

    /**
     * @return MorphMany
     */
    public function images(): MorphMany
    {
        return $this->morphMany(File::class, 'fileable');
    }

    /**
     * @return MorphOne
     */
    public function image(): MorphOne
    {
        return $this->morphOne(File::class, 'fileable')->withDefault([
            'id' => '',
            'title' => '',
            'alt' => '',
            'link' => '',
            'link_target' => '',
            'ordering' => '',
            'rel' => 'nofollow noopener',
        ]);
    }








    /*
    public static $positions = [
        'bottom1' => 'bottom1',
        'bottom2' => 'bottom2',
        'breadcrumb' => 'breadcrumb',
        'categories_menu' => 'categories_menu',
        'copyright' => 'copyright',
        'custom1' => 'custom1',
        'custom2' => 'custom2',
        'custom3' => 'custom3',
        'custom4' => 'custom4',
        'footer' => 'footer',
        'footer_menu' => 'footer_menu',
        'header' => 'header',
        'links' => 'links',
        'main_menu' => 'main_menu',
        'search' => 'search',
        'sidebar' => 'sidebar',
        'slideshow' => 'slideshow',
        'slideshow_right' => 'slideshow_right',
        'slogan' => 'slogan',
        'social' => 'social',
        'top_menu' => 'top_menu',
    ];
    public static $types = [
        'articles.new' => 'جدیدترین مقالات',
        'breadcrumb' => 'مسیر سایت',
        'categories.tree' => 'دسته بندی درختی',
        'html' => 'html',
        'links' => 'لینک',
        'menu.categories' => 'منوی دسته بندی ها',
        'menu.footer' => 'منوی پایین',
        'menu.main' => 'منوی اصلی',
        'menu.user' => 'منوی کاربر',
        'products.new' => 'جدیدترین محصولات',
        'products.top' => 'پربازدید ترین محصولات',
        'search' => 'جستجو',
        'sellers' => 'فروشندگان',
        'slideshow' => 'اسلایدشو',
    ];*/

    /**
     * @return BelongsTo
     */
    /*public function getRolesAttribute()
    {
        $ids = json_decode($this->attributes['roles']);
        if (!$ids)
            $ids = [];

        return Role::whereIn('id', $ids)->get();
    }*/

    /**
     * @return BelongsToMany
     */
   /* public function getPagesAttribute()
    {
        $id = $this->attributes['id'];

        return Page::orWhere('modules', 'like', '%[' . $id . ',%')
            ->orWhere('modules', 'like', '%,' . $id . ',%')
            ->orWhere('modules', 'like', '%,' . $id . ']%')->get();
    }*/

    /**
     * @return BelongsToMany
     */
    /*public function getCategoriesAttribute()
    {
        $id = $this->attributes['id'];

        return Category::orWhere('modules', 'like', '%[' . $id . ',%')
            ->orWhere('modules', 'like', '%,' . $id . ',%')
            ->orWhere('modules', 'like', '%,' . $id . ']%')->get();
    }*/

    /**
     * @param $value
     * @return mixed
     */
    /*public function getParamsAttribute($value)
    {
        return json_decode($value);
    }*/

    /*public function setParamsAttribute($val)
    {
        $this->attributes['params'] = json_encode($val);
    }*/

    /*public function getPages()
    {
        $module_id = $this->attributes['id'];

        return Page::select('api_pages.*')
            ->join('api_module_assignment', function ($join) {
                $join
                    ->on('api_module_assignment.page_id', '=', 'api_pages.id')
                    ->orWhereNull('api_module_assignment.page_id');
            })
            ->where('api_module_assignment.module_id', $module_id)
            ->get();
    }*/

}
