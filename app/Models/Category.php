<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Collection;
use Kalnoy\Nestedset\NodeTrait;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

/**
 * Class Category
 * @package App
 */
class Category extends Model
{

    use NodeTrait;
    use UserActionsObserverableTrait;

    public function scopeFilter($query) {}

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'api_categories';
    protected $fillable = [
        'name',
        'status',
        'image_id',
        'image_big_id',
        'image_menu_id',
        'ordering',
        'bannerservices',
        'parent_id',
        'alias',
        'nickname_1',
        'nickname_2',
        'nickname_3',
        'slug',
        'purchase_guide_link',
        'max_amount',
        'min_amount',
        'showing_group_base_filters'
    ];

    protected $appends = ['link', 'amp_link', 'price_list_link'];

    public function customChildren()
    {
        return $this->hasMany(Category::class, 'parent_id')
            ->select('id', 'name', 'parent_id')
            ->with(['customChildren' => function ($query) {
                $query->select('id', 'name', 'parent_id');
            }]);
    }

    public static function flattenChildes($parent)
    {
        $result = collect([]);
        foreach ($parent->children as $child) {
            $result->push($child);
            $result = $result->merge(static::flattenChildes($child));
        }
        return $result->filter();
    }


    /**
     * @return HasOne
     */
    public function url_meta(): HasOne
    {
        return $this->hasOne(UrlMeta::class)
            ->whereNull('brand_id')
            ->whereNull('guaranty_id')
            ->where('type', 'products');
    }

    /**
     * @return BelongsToMany
     */
    public function modules(): BelongsToMany
    {
        return $this->belongsToMany(Module::class, 'api_category_module', 'category_id', 'module_id');
    }

    /**
     * @return BelongsToMany
     */
    public function activeItTakhfifBanners(): BelongsToMany
    {
        return $this->belongsToMany(ItTakhfifBanner::class, 'api_category_it_takhfif_banner', 'category_id', 'banner_id');
    }

    /**
     * @return BelongsToMany
     */
    public function modules1(): BelongsToMany
    {
        return $this->belongsToMany(Module::class, 'api_category_module_1', 'category_id', 'module_id');
    }

    /**
     * @return HasMany
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    /**
     * @return HasMany
     */
    public function productsMustShowOnSitemap(): HasMany
    {
        $date = Carbon::now()->subDays(30);
        $date = $date->format('Y-m-d H:i:s');
        $halfDate = Carbon::now()->subDays(15);
        $halfDate = $halfDate->format('Y-m-d H:i:s');

        return $this
            ->products()
            ->where('status', 'p')
            ->where(function ($query) use ($date, $halfDate) {
                $query
                    ->where(function ($query) use ($halfDate) {
                        $query
                            ->whereHas('prices', function ($query) use ($halfDate) {
                                $query
                                    ->where('status', 'p')
                                    ->where('updated_at', '>', $halfDate);
                            })
                            ->orWhereHas('comments');
                    })
                    ->orWhere('created_at', '>', $date);
            });
    }

    /**
     * @return HasOne
     */
    public function lastUpdatedProductMustShowOnSitemap(): HasOne
    {
        $date = Carbon::now()->subDays(30);
        $date = $date->format('Y-m-d H:i:s');
        $halfDate = Carbon::now()->subDays(15);
        $halfDate = $halfDate->format('Y-m-d H:i:s');

        return $this
            ->hasOne(Product::class)
            ->where('status', 'p')
            ->where(function ($query) use ($date, $halfDate) {
                $query
                    ->where(function ($query) use ($halfDate) {
                        $query
                            ->whereHas('prices', function ($query) use ($halfDate) {
                                $query
                                    ->where('status', 'p')
                                    ->where('updated_at', '>', $halfDate);
                            })
                            ->orWhereHas('comments');
                    })
                    ->orWhere('created_at', '>', $date);
            })
            ->orderBy('last_price_updated_at', 'desc')
            ->orderBy('updated_at', 'desc');
    }

    /**
     * @return BelongsToMany
     */
    public function cFields(): BelongsToMany
    {
        return $this->belongsToMany(CField::class, 'api_category_cfield', 'category_id', 'cfield_id')
            ->orderBy('api_category_cfield.ordering', 'ASC');
    }

    /**
     * @return BelongsToMany
     */
    public function adCfields(): BelongsToMany
    {
        return $this->cFields()->wherePivot('ad', true)->where('status', 'p');
    }

    /**
     * @return BelongsToMany
     */
    public function brands(): BelongsToMany
    {
        return $this->belongsToMany(Brand::class, 'api_brand_category', 'category_id', 'brand_id');
    }

    /**
     * @return HasMany
     */
    public function faqs(): HasMany
    {
        return $this->hasMany(Faq::class);
    }

    /**
     * @return HasMany
     */
    public function gCfields(): HasMany
    {
        return $this->hasMany(GCfield::class);
    }

    /**
     * @return HasManyThrough
     */
    public function prices(): HasManyThrough
    {
        return $this->hasManyThrough(
            Price::class,
            Product::class,
            'category_id',
            'product_id'
        )
            ->orderBy('updated_at', 'desc');
    }

    /**
     * @param null $offset
     * @param null $limit
     * @return hasOne
     */
    public function latestProduct($offset = null, $limit = null): HasOne
    {
        $result = $this->hasOne(Product::class)
            ->select('api_products.*')
            ->join('api_prices', 'api_prices.product_id', '=', 'api_products.id')
            ->orderBy('api_prices.updated_at', 'desc');

        if ($offset && $limit)
            $result->offset($offset)->limit($limit);

        return $result;
    }

    /**
     * @return string|array
     */
    public function getAliasAttribute(): string|array
    {
        $this->attributes['alias'] = $this->attributes['alias'] ? $this->attributes['alias'] : $this->attributes['name'];
        $this->attributes['alias'] = str_replace(' ', '-', $this->attributes['alias']);

        return $this->attributes['alias'];
    }

    /**
     * @return MorphMany
     */
    public function images(): MorphMany
    {
        return $this->morphMany(File::class, 'fileable');
    }

    /**
     * @return mixed
     */
    public function getImageAttribute(): mixed
    {
        $this->attributes['image'] = isset($this->images[0]) ? $this->images[0] : null;
        return $this->attributes['image'];
    }

    /**
     * @return string|null
     */
    public function getLinkAttribute(): ?string
    {
        if (!isset($this->attributes['id'])) {
            return null;
        }

        $this->attributes['link'] = route('site.category.products', ['category_id' => $this->attributes['id']]);
        return $this->attributes['link'];
    }

    /**
     * @return string|null
     */
    public function getAmpLinkAttribute(): ?string
    {
        if (!isset($this->attributes['id'])) {
            return null;
        }

        return route('site.category.products.amp', ['category_id' => $this->attributes['id']]);
    }

    /**
     * @return string|null
     */
    public function getPriceListLinkAttribute(): ?string
    {
        if (!isset($this->attributes['id']) || !isset($this->attributes['alias'])) {
            return null;
        }

        $this->attributes['price_list_link'] = route('site.category.prices', [
            'category_id' => $this->attributes['id'],
            'category_alias' => $this->attributes['alias']
        ]);
        return $this->attributes['price_list_link'];
    }

    /**
     * @return null
     */
    public function getPageTitleAttribute()
    {
        if ($this->url_meta) {
            return $this->url_meta->page_title;
        }

        return null;
    }

    /**
     * @return null
     */
    public function getMetaKeywordsAttribute()
    {
        if ($this->url_meta) {
            return $this->url_meta->meta_keywords;
        }

        return null;
    }


    /**
     * @return null
     */
    public function getMetaDescriptionAttribute()
    {
        if ($this->url_meta) {
            return $this->url_meta->meta_description;
        }

        return null;
    }

    /**
     * @return null
     */
    public function getDescriptionAttribute()
    {
        if ($this->url_meta) {
            return $this->url_meta->description_top;
        }

        return null;
    }

    /**
     * @return null
     */
    public function getDescriptionTopAttribute()
    {
        if ($this->url_meta) {
            return $this->url_meta->description_top;
        }

        return null;
    }

    /**
     * @return null
     */
    public function getDescriptionBottomAttribute()
    {
        if ($this->url_meta) {
            return $this->url_meta->description_bottom;
        }

        return null;
    }

    /**
     * @return HasOne
     */
    public function extraInfo(): HasOne
    {
        return $this->hasOne(CategoryExtraInfo::class);
    }

    /**
     * @return Collection
     */
    public function getParentsAttribute(): Collection
    {
        $parents = collect([]);

        $parent = $this->parent;

        while (!is_null($parent)) {
            $parents->push($parent);
            $parent = $parent->parent;
        }

        return $parents;
    }

    /**
     * @param $limit
     * @return \Illuminate\Database\Eloquent\Collection
     * December 25, 2023
     */
    public function getLimitedProducts($limit): \Illuminate\Database\Eloquent\Collection
    {
        return $this
            ->products()
            ->select(['id', 'name', 'category_id', 'clicks_per_date'])
            ->withCount([
                'pricesAll as sellers_count',
                // 'clicks as clicks_count' => function ($query) {
                //     $query->where('updated_at', '>=', now()->subMonth());
                // }
            ])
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
            })
            ->take($limit)
            ->orderBy('clicks_per_date', 'desc')
            ->get();
    }

    public function crawlResources()
    {
        return $this->belongsToMany(CrawlResource::class, 'api_category_crawl_resource');
    }
}
