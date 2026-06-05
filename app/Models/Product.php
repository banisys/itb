<?php

namespace App\Models;

use App\Lib\Traits\ModelCheckHiddenTrait;
use App\Lib\Traits\ModelScopeSearchIdTrait;
use Carbon\Carbon;
use App\Lib\Traits\DeepFindTrait;
use App\Lib\Traits\ElasticTrait;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\HigherOrderBuilderProxy;
use Illuminate\Database\Eloquent\Model;
use App\Helpers\Helper;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Models\Activity;
use Spatie\Activitylog\Traits\LogsActivity;

/**
 * Class Product
 * @package App
 */
class Product extends Model
{
    use LogsActivity;
    use UserActionsObserverableTrait;
    use DeepFindTrait;
    use ElasticTrait;
    use ModelScopeSearchIdTrait;
    use ModelCheckHiddenTrait;

    protected $table = 'api_products';
    protected $connection = 'mysql';
    protected array $hidden_public = [
        'ordering',
        'clicks',
        'clicks_per_date',
        'prices_all_count',
        'link',
        'modified_at',
        'amp_link',
        'minimumPriceBot',
        'minimumPriceMan'
    ];

// ---- logs options ----

    public function tapActivity(Activity $activity, string $eventName)
    {
        $ignoreFields = ['updated_at', 'created_at', 'meta_keywords'];
        $o = [];

        foreach (array_keys($this->getDirty()) as $field) {
            if (!in_array($field, $ignoreFields)) {
                $o[$field] = ['old' => $this->getOriginal($field), 'new' => $this->$field];
            }
        }
        $activity->properties = $o;
    }

    public function getActivitylogOptions(): LogOptions
    {
        $logOptions = LogOptions::defaults();
        $logOptions->logName = 'product';
        $logOptions->setDescriptionForEvent(function (string $eventName) {
            return $eventName;
        });
        return $logOptions;
    }

    // ---- logs options ----

    protected $fillable = [
        'category_id', 'brand_id', 'name', 'title', 'page_title',
        'meta_keywords', 'meta_description', //'description',
        'pics_page_title',
        'pics_meta_keywords', 'pics_meta_description', //'pics_description',
        'status', 'clicks', 'clicks_per_date',
        'created_by', 'updated_by', 'robots', 'user_id', 'product_id', 'users_score_average', 'users_score_count',
        'created_at', 'updated_at', 'source_link', 'part_number', 'lock_pricing', 'creator_sys', 'visible'
    ];
    protected $appends = ['link', 'modified_at', 'amp_link'];
    protected $casts = ['last_price_updated_at' => 'datetime'];

    public static function boot()
    {
        parent::boot();

        static::deleting(function ($product) {
            // before delete() method call this
            $product->sellerProduct()->delete();

        });

        static::deleted(function ($product) {
            self::deleteElasticProduct($product);
        });

        static::updated(function ($product) {
            self::updateElasticProduct($product);
        });

        static::created(function ($product) {
            self::createElasticProduct($product);
            self::setProductAccessing($product);
        });
    }

    public function scopeSort($query)
    {
        $sort = request('sort_field');

        $direction = request('sort_direction') ?? 'desc';
        if (isset($sort) && trim($sort) != '') {
            if (in_array($sort, ['id', 'status', 'created_by', 'created_at', 'name', 'clicks', 'comments_count'])) {
                $query->orderBy($sort, $direction);

            } elseif ($sort === 'creator.name') {
                $query->leftJoin('api_users', 'api_users.id', '=', 'api_products.created_by')
                    ->select('api_products.*')
                    ->orderBy('api_users.name', $direction);
            }
        }
    }

    public function scopeFilter($query)
    {

        $queryString = request('query');

        if (isset($queryString) && trim($queryString) != '') {
            $query->where(function ($q) use ($queryString) {
                $q->where('name', 'like', '%' . $queryString . '%')
                    ->orWhere('title', 'like', '%' . $queryString . '%');
            });
        }

        $parentCategoryId = request('parent_category_id');
        if ($parentCategoryId !== null) {
            $categoryIds = array_map(function ($c) {
                return $c['id'];
            }, Category::descendantsAndSelf($parentCategoryId)->toArray());

            $query->whereIn('category_id', $categoryIds);
        }

        $categoryId = request('category_id');
        if ($categoryId !== null) {
            $categoryIds = array_map(function ($c) {
                return $c['id'];
            }, Category::descendantsAndSelf($categoryId)->toArray());

            $query->whereIn('category_id', $categoryIds);
        }

        $brandId = request('brand_id');
        if ($brandId !== null) {
            $query->where('brand_id', $brandId);
            if (isset($queryString) && trim($queryString) != '') {
                $query->where('name', 'like', '%' . $queryString . '%')
                    ->orWhere('title', 'like', '%' . $queryString . '%');
            }

            $name = request('name');
            if (isset($name) && trim($name) != '' && $name != 'all') {
                $query->where('name', 'like', '%' . $name . '%');
            }

            $title = request('title');
            if (isset($title) && trim($title) != '' && $title != 'all') {
                $query->where('title', 'like', '%' . $title . '%');
            }

            $id = request('id');
            if (isset($id) && trim($id) != '' && $id != 'all') {
                $query->where('id', $id);
            }
            $notId = request('notId');
            if (isset($notId) && trim($notId) != '' && $notId != 'all') {
                $query->where('id', '!=', $notId);
            }
        }
    }

    /**
     * @param $product
     */
    public static function setProductAccessing($product)
    {
        $user = User::find($product->created_by);
        if ($user->can('has-onlyown', $product) && !ProductAccessing::where('product_id', $product->id)
                ->where('user_id', $product->created_by)->count()) {
            // set accessing
            ProductAccessing::create([
                'product_id' => $product->id,
                'user_id' => $product->created_by,
                'created_at' => Helper::toGregorian($product->created_at),
            ]);
        }
    }

    /**
     * @param $data
     * @return mixed
     */
    public static function checkSeo($data): mixed
    {
        $data['page_title'] = $data['page_title'] ?? 'قیمت ' . $data['name'];
        $data['meta_keywords'] = $data['meta_keywords'] ?? ('عکس ' . $data['name'] . ', ' . 'عکس ' . $data['title']);
        $data['meta_description'] = $data['meta_description'] ?? ('عکس ' . $data['name'] . ' ' . 'عکس ' . $data['title']);

        return $data;
    }

    /**
     * @return HasOne
     */
    public function announce(): HasOne
    {
        return $this->hasOne(Announce::class, 'product_id');
    }

    /**
     * @return BelongsToMany
     */
    public function bookmarkedUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'api_user_product_bookmark', 'product_id', 'user_id');
    }

    /**
     * @return BelongsToMany
     */
    public function variableGroups(): BelongsToMany
    {
        return $this->belongsToMany(ProductVariableGroup::class, 'api_product_variable', 'product_id', 'pvg_id');
    }


    /**
     * @return HasMany
     */
    public function prosAndCons(): HasMany
    {
        return $this->hasMany(ProAndCon::class, 'product_id');
    }

    /**
     * @return HasMany
     */
    public function pros(): HasMany
    {
        return $this->hasMany(ProAndCon::class, 'product_id')->where('type', 'pro');
    }

    /**
     * @return HasMany
     */
    public function cons(): HasMany
    {
        return $this->hasMany(ProAndCon::class, 'product_id')->where('type', 'con');
    }

    /**
     * @return HasOne
     */
    public function productDescription(): HasOne
    {
        return $this->hasOne(ProductDescription::class);
    }

    /**
     * @param array $options
     */
    public function save(array $options = [])
    {
        foreach ($this->appends as $i => $attribute) {
            if (isset($this->$attribute)) {
                unset($this->$attribute);
            }
        }

        parent::save($options);
    }

    /**
     * @return MorphToMany
     */
    public function tags(): MorphToMany
    {
        return $this->morphToMany(Tag::class, 'taggable', 'api_taggables');
    }

    /**
     * @return BelongsTo
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * @return MorphMany
     */
    public function images(): MorphMany
    {
        return $this->morphMany(File::class, 'fileable')->orderBy('ordering', 'asc');
    }

    /**
     * @return MorphOne
     */
    public function image(): MorphOne
    {
        return $this->morphOne(File::class, 'fileable')->orderBy('ordering', 'asc');
    }

    /**
     * @return BelongsTo
     */
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    /**
     * @return HasMany
     */
    public function prices(): HasMany
    {
        return $this->hasMany(Price::class);
    }


    /**
     * @return HasMany
     */
    public function cFieldProducts(): HasMany
    {
        return $this->hasMany(CFieldProduct::class);
    }

    /**
     * @param $units
     * @return array
     */
    public function elasticAttrs($units): array
    {
        $attrs = [];
        $numeric = [
            'units' => [],
            'indicators' => [],
        ];
        $string = [];
        $boolean = [];
        foreach (CFieldProduct::
        with([
            'cFieldValues' => function ($query) {
                $query->select('api_c_field_values.id', 'value');
            }])->
        select(
            'api_cfield_product.cfield_id',
            'api_cfield_product.g_cfield_id',
            'api_cfield_product.product_id',
            'api_cfield_product.id',
            'api_cfield_g_cfield.id AS cgc_id',
            'api_cfield_g_cfield.type AS cgc_type',
            'api_cfield_g_cfield.string_values_type AS cgc_str_type',
            'unit_id',
            'unit_value',
            'boolean_status',
            'string_value_rtl',
            'string_value'
        )->
        leftJoin('api_cfield_g_cfield', function ($join) {
            $join->on('api_cfield_g_cfield.cfield_id', '=', 'api_cfield_product.cfield_id')->
            on('api_cfield_g_cfield.g_cfield_id', '=', 'api_cfield_product.g_cfield_id');
        })->
        where('product_id', $this->id)->
        groupBy('api_cfield_product.id')->
        get()->
        toArray() as $c_product) {
            if ($c_product['cgc_type'] == 'numeric' && $units->find($c_product['unit_id']) && $units->find($c_product['unit_id'])) {
                if ($c_product['unit_value'] && $c_product['unit_id']) {
                    $numeric['units'][] =
                        [
                            'cGCId' => $c_product['cgc_id'],
                            'uId' => $c_product['unit_id'],
                            'value' => (float)$c_product['unit_value']
                        ];
                    $numeric['indicators'][] =
                        [
                            'cGCId' => $c_product['cgc_id'],
                            'uGId' => $units->find($c_product['unit_id'])->unit_group_id,
                            'value' => (float)$units->find($c_product['unit_id'])->factor * (float)$c_product['unit_value']
                        ];
                }
            }
            if ($c_product['cgc_type'] == 'string') {
                $c_f_v_ids = collect($c_product['c_field_values'])->pluck('id')->toArray();
                if (count($c_f_v_ids)) {
                    $string[] = [
                        'cGCId' => $c_product['cgc_id'],
                        'value' => $c_f_v_ids
                    ];
                }
            }
            if ($c_product['cgc_type'] == 'boolean') {
                if ($c_product['boolean_status'] !== null) {
                    $boolean[] = [
                        'cGCId' => $c_product['cgc_id'],
                        'value' => $c_product['boolean_status']
                    ];
                }
            }
        }
        $attrs['numeric'] = $numeric;
        $attrs['string'] = $string;
        $attrs['boolean'] = $boolean;
        return $attrs;
    }

    /**
     * @return HasMany
     */
    public
    function faqs(): HasMany
    {
        return $this->hasMany(Faq::class);
    }


    /**
     * @return Builder|HasMany
     */
    public
    function pricesOnline()
    {
        $now = Carbon::now();
        $now->subDays(15);
        $now = $now->format('Y-m-d H:i:s');

        return $this->hasMany(Price::class)
            ->where('updated_at', '>', $now)
            ->where('status', 'p')
            ->where('bot_status', 'a')
            ->whereNotNull('bot_url')
            ->where('amount', '>', 0)
            ->whereHas('user.bot', function ($query) {
                $query
                    ->where('status', 'a')
                    ->where('active', 1);
            });
    }

    /**
     * @return HasMany
     */
    public
    function pricesOffline()
    {
        $now = Carbon::now();
        $now->subDays(15);
        $now = $now->format('Y-m-d H:i:s');

        return $this->hasMany(Price::class)
            ->where('status', 'p')
            ->where('updated_at', '>', $now)
            ->where('amount', '>', 0)
            ->where(function ($query) {
                $query
                    ->orWhere('bot_status', '<>', 'a')
                    ->orWhereNull('bot_url')
                    ->orWhereDoesntHave('user.bot')
                    ->orWhereHas('user.bot', function ($query) {
                        $query->where(function ($query) {
                            $query
                                ->orWhere('status', '<>', 'a')
                                ->orWhere('active', '<>', 1);
                        });
                    });

            });
    }

    /**
     * @return HasMany
     */
    public
    function nonzeroPrices(): HasMany
    {
        return $this->hasMany(Price::class)->where('amount', '>', 0);
    }

    /**
     * @return HasMany
     */
    public
    function archives(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    /**
     * @return HasOne
     */
    public
    function latestPrice(): HasOne
    {
        return $this->hasOne(Price::class)->latest('updated_at');
    }

    /**
     * @return HasOne
     */
    public
    function maxPrice(): HasOne
    {
        $now = Carbon::now();
        $now->subDays(15);
        $now = $now->format('Y-m-d H:i:s');

        return $this->hasOne(Price::class)
            ->orderBy('amount', 'desc')
            ->where('status', 'p')
            ->where('updated_at', '>', $now)
            ->where('amount', '>', 0);
    }

    /**
     * @return HasOne
     */
    public
    function minPriceNewOld(): HasOne
    {
        return $this->hasOne(Price::class)
            ->orderBy('amount', 'asc')
            ->where('status', 'p')
            ->where('amount', '>', 0);
    }


    /**
     * @return HasOne
     * December 11, 2023
     */
    public function minPrice(): HasOne
    {
        return $this->hasOne(MinPrice::class);
        /*$now = Carbon::now();
        $now->subDays(15);
        $now = $now->format('Y-m-d H:i:s');

        return $this->hasOne(Price::class)
            ->orderBy('amount', 'asc')
            ->where('status', 'p')
            ->where('updated_at', '>', $now)
            ->where('amount', '>', 0)
            ->take(1);*/
    }

    /**
     * @return HasOne
     */
    public
    function minPriceTodayByBot(): HasOne
    {
        $now = Carbon::now();

        return $this->hasOne(Price::class)
            ->orderBy('amount', 'asc')
            ->where('status', 'p')
            ->where('last_updated_by', 'BOT')
            ->where('updated_at', '>=', $now->format('Y-m-d 00:00:00'));
    }

    /**
     * @return HasOne
     */
    public
    function maxPriceTodayByBot(): HasOne
    {
        $now = Carbon::now();

        return $this->hasOne(Price::class)
            ->orderBy('amount', 'desc')
            ->where('status', 'p')
            ->where('last_updated_by', 'BOT')
            ->where('updated_at', '>=', $now->format('Y-m-d 00:00:00'));
    }

    /**
     * @return HasOne
     */
    public
    function minPriceTodayByMan(): HasOne
    {
        $now = Carbon::now();

        return $this->hasOne(Price::class)
            ->orderBy('amount', 'asc')
            ->where('status', 'p')
            ->where('last_updated_by', 'MAN')
            ->where('updated_at', '>=', $now->format('Y-m-d 00:00:00'));
    }

    /**
     * @return HasOne
     */
    public
    function maxPriceTodayByMan(): HasOne
    {
        $now = Carbon::now();

        return $this->hasOne(Price::class)
            ->orderBy('amount', 'desc')
            ->where('status', 'p')
            ->where('last_updated_by', 'MAN')
            ->where('updated_at', '>=', $now->format('Y-m-d 00:00:00'));
    }

    /**
     * @return Builder|HasOne
     */
    public
    function minPriceOnline(): HasOne|Builder
    {
        $now = Carbon::now();
        $now->subDays(config('price.days_limit_for_valid_prices'));
        $now = $now->format('Y-m-d H:i:s');

        return $this->hasOne(Price::class)
            ->orderBy('amount')
            ->where('status', 'p')
            ->where('updated_at', '>', $now)
            ->where('amount', '>', 0)
            ->where('bot_status', 'a')
            ->whereNotNull('bot_url')
            ->whereHas('user.bot', function ($query) {
                $query
                    ->where('status', 'a')
                    ->where('active', 1);
            });
    }

    /**
     * @return HasOne
     */
    public
    function minPriceOffline(): HasOne
    {
        $now = Carbon::now();
        $now->subDays(config('price.days_limit_for_valid_prices'));
        $now = $now->format('Y-m-d H:i:s');

        return $this->hasOne(Price::class)
            ->orderBy('amount')
            ->where('status', 'p')
            ->where('updated_at', '>', $now)
            ->where('amount', '>', 0)
            ->where(function ($query) {
                $query
                    ->orWhere('bot_status', '<>', 'a')
                    ->orWhereNull('bot_url')
                    ->orWhereHas('user.bot', function ($query) {
                        $query
                            ->orWhere('status', '<>', 'a')
                            ->orWhere('active', '<>', 1);
                    });
            });
    }

    /**
     * @return Carbon
     */
    public
    function getModifiedAtAttribute(): Carbon
    {
        $val = $this->last_price_updated_at ? $this->last_price_updated_at : (isset($this->attributes['updated_at']) ? $this->attributes['updated_at'] : null);
        return new Carbon($val);
    }

    /**
     * @param $val
     */
    public
    function setModifiedAtAttribute($val)
    {
        $this->attributes['modified_at'] = $val;
    }

    /**
     * @return BelongsToMany
     */
    public
    function cFields(): BelongsToMany
    {
        return $this->belongsToMany(CField::class, 'api_cfield_product', 'product_id',
            'cfield_id')->withPivot('value');
    }


    /**
     * @return MorphMany
     */
    public
    function comments(): MorphMany
    {
        return $this->morphMany(Comment::class, 'commentable');
    }

    /**
     * @return array|false|string|string[]|null
     */
    public
    function getAliasAttribute(): array|bool|string|null
    {
        $search = [' ', '.', '/', '&', '+'];
        $replace = ['-', '-', '-', '-', '-'];

        return str_replace($search, $replace, mb_strtolower($this->attributes['name']));
        //return str_slug($this->attributes['name'], '-', 'fa');
    }

    /**
     * @param $val
     */
    public
    function setCreatedAtAttribute($val)
    {
        $this->attributes['created_at'] = Helper::toGregorian($val);
    }

    /**
     * @return string|null
     */
    public
    function getCreatedAtAttribute(): ?string
    {
        return Helper::toJalali($this->attributes['created_at']);
    }

    /**
     * @return string|null
     */
    public
    function getUpdatedAtAttribute(): ?string
    {
        return isset($this->attributes['updated_at']) ? Helper::toJalali($this->attributes['updated_at']) : null;
    }

    /**
     * @return BelongsTo
     */
    public
    function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * @return BelongsTo
     */
    public
    function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * @return HasOne
     */
    public
    function sellerProduct(): HasOne
    {
        return $this->hasOne(SellerProduct::class);
    }

    /**
     * @return BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return float
     */
    public function getSeoRateAttribute(): float
    {
        $values = [
            'meta_keywords' => 1,
            'meta_description' => 2,
            'page_title' => 4,
        ];

        $rate = 0;
        foreach ($values as $attribute => $value) {
            $rate += $this->$attribute ? $value : 0;
        }

        return round((100 / 7) * $rate);
    }


    /**
     * @return array|false|string|string[]|null
     */
    public
    function getAliasFaAttribute(): array|bool|string|null
    {
        return str_replace(' ', '-', mb_strtolower($this->attributes['name_fa']));
    }

    /**
     * @return array|false|string|string[]|null
     */
    public
    function getAliasEnAttribute(): array|bool|string|null
    {
        return str_replace(' ', '-', mb_strtolower($this->attributes['name_en']));
    }

    /**
     * @return string|null
     */
    public
    function getLinkAttribute(): ?string
    {
        if (!isset($this->attributes['id'])) {
            return null;
        }

        return route('site.product', ['product_id' => $this->attributes['id']]);
    }

    /**
     * @return string|null
     */
    public
    function getAmpLinkAttribute(): ?string
    {
        if (!isset($this->attributes['id'])) {
            return null;
        }

        return route('site.product.amp', ['product_id' => $this->attributes['id']]);
    }

    /**
     * @param $parent
     * @param array $attributes
     * @param $table
     * @param $exists
     * @param null $using
     * @return CFieldProduct|Pivot
     */
    public
    function newPivot($parent, array $attributes, $table, $exists, $using = null): CFieldProduct|Pivot
    {
        if ($parent instanceof CField) {
            return new CFieldProduct($attributes);
        }

        return parent::newPivot($parent, $attributes, $table, $exists, $using);
    }

    /**
     * @param $cfields_value
     */
    public
    function syncCFields($cfields_value)
    {
        $remove_ids = [];
        foreach ($cfields_value as $i => $cfield_value) {
            if (empty($cfield_value['value'])) {
                $remove_ids[] = $cfield_value['cfield_id'];
                unset($cfields_value[$i]);
            }
        }


        DB::table('api_cfield_product')
            ->where('product_id', $this->attributes['id'])
            //->whereIn('cfield_id', $remove_ids)
            ->delete();

        $this->cFields()->sync($cfields_value);
    }

    /**
     * @return Collection
     */
    public
    function primaryAttributes()
    {
        return DB::table('api_cfield_product')
            ->select(['api_cfield_g_cfield.shortname AS c_label',
                'api_cfield_product.shortvalue AS value',
                'api_cfield_product.shortvalue_rtl AS rtl',
                'api_cfield_g_cfield.icon AS c_icon'])
            ->leftJoin('api_g_cfields', 'api_g_cfields.id', '=', 'api_cfield_product.g_cfield_id')
            ->leftJoin('api_cfields', 'api_cfields.id', '=', 'api_cfield_product.cfield_id')
            ->leftJoin('api_cfield_g_cfield', function ($join) {
                $join
                    ->on('api_cfield_g_cfield.cfield_id', '=', 'api_cfield_product.cfield_id')
                    ->whereRaw('wp_api_cfield_g_cfield.g_cfield_id = wp_api_cfield_product.g_cfield_id');
            })
            ->whereNotNull('api_cfield_product.shortvalue')
            ->where('api_cfield_product.product_id', $this->attributes['id'])
            ->orderBy('api_g_cfields.ordering', 'asc')
            ->orderBy('api_cfield_g_cfield.ordering', 'asc')
            ->take(4)
            ->get();
    }

    /**
     * @return array
     */
    public
    function newCfields(): array
    {
        $simpleStr = function ($item): array {
            if ($item['string_value']) {
                $value = $item['string_value'];
                $rtl = $item['string_value_rtl'];
            } elseif ($item['value']) {
                $value = $item['value'];
                $rtl = $item['value_rtl'];
            }
            return [
                'value' => $value ?? null,
                'rtl' => $rtl ?? null,
            ];
        };
        $units = Unit::with('unitGroup')->get();
        $c_products = CFieldProduct::
        with([
            'cFieldValues' => function ($query) {
                $query->select('api_c_field_values.id', 'value', 'rtl');
            }])->
        select([
            'api_cfield_product.cfield_id',
            'api_cfield_product.g_cfield_id AS g_id',
            'api_cfield_product.product_id',
            'api_cfield_product.id',
            'api_cfield_g_cfield.id AS cgc_id',
            'api_cfield_g_cfield.type AS cgc_type',
            'api_cfield_g_cfield.boolean_zero_equal',
            'api_cfield_g_cfield.boolean_one_equal',
            'api_cfield_g_cfield.string_values_type AS cgc_str_type',
            'api_cfield_g_cfield.ordering AS cgc_ordering',
            'api_cfield_product.value',
            'api_cfield_product.value_rtl',
            'api_cfields.label AS c_label',
            'api_g_cfields.nickname AS g_nickname',
            'api_g_cfields.ordering AS g_ordering',
            'unit_id',
            'unit_value',
            'boolean_status',
            'string_value_rtl',
            'string_value',
            'api_g_cfields.label AS g_label',
            'api_cfield_product.updated_at'])->
        leftJoin('api_cfield_g_cfield', function ($join) {
            $join->
            on('api_cfield_g_cfield.cfield_id', '=', 'api_cfield_product.cfield_id')->
            on('api_cfield_g_cfield.g_cfield_id', '=', 'api_cfield_product.g_cfield_id');
        })->
        leftJoin('api_cfields', 'api_cfields.id', '=', 'api_cfield_product.cfield_id')->
        leftJoin('api_g_cfields', 'api_g_cfields.id', '=', 'api_cfield_product.g_cfield_id')->
        where('product_id', $this->id)->
        groupBy('api_cfield_product.id')->
        get()->
        toArray();
        $g_c_fields = [];
        foreach ($c_products as $item) {
            if (!isset($g_c_fields[$item['g_id']])) {
                $g_c_fields[$item['g_id']] = [
                    'label' => $item['g_label'],
                    'nickname' => $item['g_nickname'],
                    'cfields' => [],
                ];
            }
            if ($item['cgc_type'] === 'numeric') {
                if (!$item['unit_value']) {
                    continue;
                }
                $unit = $units->find($item['unit_id']);
                if ($item['unit_id'] && $unit) {
                    $unit_value = (float)$item['unit_value'];
                    $c_g_c_u_g = CGCFieldUnitGroup::where('unit_group_id', $unit->unit_group_id)->
                    where('cfield_g_cfield_id', $item['cgc_id'])->
                    first();
                    if (!$unit_value && $c_g_c_u_g && $c_g_c_u_g->unit_zero_equal) {
                        $value = $c_g_c_u_g->unit_zero_equal;
                        $rtl = 1;
                    } else {
                        if ($c_g_c_u_g && !$c_g_c_u_g->unit_with_space) {
                            $value = $unit_value . $unit->symbol;
                        } else {
                            $value = $unit_value . ' ' . $unit->symbol;
                        }

                        if (!preg_match('/[^A-Za-z0-9]/', $unit->symbol)) // '/[^a-z\d]/i' should also work.
                        {
                            $rtl = 0;
                        } else {
                            $rtl = 1;
                        }
                    }
                } else if ($simpleStr($item)['value']) {
                    $value = $simpleStr($item)['value'];
                    $rtl = $simpleStr($item)['rtl'];
                }
            }
            if ($item['cgc_type'] === 'string') {
                if ($item['cgc_str_type'] === 'JG') {
                    if ($simpleStr($item)['value']) {
                        $value = $simpleStr($item)['value'];
                        $rtl = $simpleStr($item)['rtl'];
                    }
                } else {
                    if (count($item['c_field_values']) === 1) {
                        $value = $item['c_field_values'][0]['value'];
                        $rtl = $item['c_field_values'][0]['rtl'];
                    } else if (count($item['c_field_values']) > 1) {
                        $value = implode(', ', array_column((array)$item['c_field_values'], 'value'));
                        $rtl = $item['c_field_values'][0]['rtl'] ?? 0;
                    } else {
                        if ($simpleStr($item)['value']) {
                            $value = $simpleStr($item)['value'];
                            $rtl = $simpleStr($item)['rtl'];
                        }
                    }
                }
            }
            if ($item['cgc_type'] === 'boolean') {
                if ($item['boolean_status'] !== null) {
                    if ($item['boolean_status']) {
                        $value = $item['boolean_one_equal'];
                    } else {
                        $value = $item['boolean_zero_equal'];
                    }
                    $rtl = 1;
                } else if ($simpleStr($item)['value']) {
                    $value = $simpleStr($item)['value'];
                    $rtl = $simpleStr($item)['rtl'];
                }
            }
            if (isset($value) && isset($rtl)) {
                $g_c_fields[$item['g_id']]['g_ordering'] = $item['g_ordering'];
                $g_c_fields[$item['g_id']]['cfields'][] = [
                    'label' => $item['c_label'],
                    'value' => $value,
                    'rtl' => $rtl,
                    'unit_with_space' => $unit_with_space ?? null,
                    'cgc_ordering' => $item['cgc_ordering'],
                    'updated_at' => $item['updated_at'],
                ];
            }
        }
        return collect($g_c_fields)->sortBy('g_ordering')->filter(function ($q) {
            if (count($q['cfields'])) {
                return true;
            }
            return false;
        })->map(function ($q) {
            return [
                "label" => $q['label'],
                "nickname" => $q['nickname'],
                "cfields" => collect($q['cfields'])->sortBy('cgc_ordering')->values(),
                "g_ordering" => $q['g_ordering'] ?? 0,
            ];
        })->
        values()->
        toArray();
    }

    /**
     * @return HasMany
     */
    public
    function sbProducts(): HasMany
    {
        return $this->hasMany(SbProduct::class);
    }

    /**
     * @return HasOne
     */
    public
    function lastPriceSnapshot(): HasOne
    {
        return $this->hasOne(PricesSnapshot::class)->orderBy('date', 'desc');
    }

    /**
     * @param GCfield $gcfield
     * @param CField $cfield
     * @param $data
     */
    public
    function saveAttribute(GCfield $gcfield, CField $cfield, $data)
    {
        $now = now();

        $record = DB::table('api_cfield_product')
            ->where('cfield_id', $cfield->id)
            ->where('product_id', $this->attributes['id'])
            ->where('g_cfield_id', $gcfield->id)
            ->first();

        if ($record) {
            $data['updated_at'] = $now->format('Y-m-d H:i:s');
            if (isset($data['cfield_id'])) {
                unset($data['cfield_id']);
            }
            if (isset($data['g_cfield_id'])) {
                unset($data['g_cfield_id']);
            }
            if (isset($data['product_id'])) {
                unset($data['product_id']);
            }


            DB::table('api_cfield_product')
                ->where('cfield_id', $cfield->id)
                ->where('product_id', $this->attributes['id'])
                ->where('g_cfield_id', $gcfield->id)
                ->update($data);
        } else {
            $temp = CfieldGCfield::where('cfield_id', $cfield->id)
                ->where('g_cfield_id', $gcfield->id)->first();
            if ($temp) {
                $data['value_rtl'] = (isset($data['value_rtl']) && !is_numeric($data['value_rtl'])) ? $data['value_rtl'] : $temp->value_rtl;
                $data['shortvalue_rtl'] = (isset($data['shortvalue_rtl']) && !is_numeric($data['shortvalue_rtl'])) ? $data['shortvalue_rtl'] : $temp->shortvalue_rtl;
            }

            $data['cfield_id'] = $cfield->id;
            $data['product_id'] = $this->attributes['id'];
            $data['g_cfield_id'] = $gcfield->id;
            $data['created_at'] = $data['updated_at'] = $now->format('Y-m-d H:i:s');

            DB::table('api_cfield_product')->insert($data);
        }
    }

    /**
     * @param $id
     * @return void
     */
    public
    static function deleteWithRelations($id): void
    {
        // delete prices, violations, user_reports
        foreach (DB::table('api_prices')->where('product_id', $id)->get() as $price) {
            DB::table('api_violations')->where('price_id', $price->id)->delete();
            DB::table('api_user_reports')->where('price_id', $price->id)->delete();
        }
        DB::table('api_prices')->where('product_id', $id)->delete();

        // delete prices_snapshots
        PricesSnapshot::where('product_id', $id)->delete();

        // delete ads, ad_tag, ad_cfield, transactions
        foreach (DB::table('api_ads')->where('product_id', $id)->get() as $item) {
            DB::table('api_ad_tag')->where('ad_id', $item->id)->delete();
            DB::table('api_ad_cfield')->where('ad_id', $item->id)->delete();
            DB::table('api_transactions')->where('ad_id', $item->id)->delete();
        }
        DB::table('api_ads')->where('product_id', $id)->delete();

        // delete sb_products, sb_category_product
        foreach (DB::table('api_sb_products')
                     ->select('product_id', 'id')
                     ->where('product_id', $id)
                     ->get() as $sbProduct) {
            DB::table('api_sb_category_product')
                ->where('sb_product_id', $sbProduct->id)->delete();
            DB::table('api_sb_reject_causes')
                ->where('sb_product_id', $sbProduct->id)->delete();
        }
        DB::table('api_sb_products')->where('product_id', $id)->delete();

        // delete product_descriptions
        DB::table('api_product_descriptions')->where('product_id', $id)->delete();

        // delete user_actions
        DB::table('api_user_actions')
            ->where('actionable_type', 'product')
            ->where('actionable_id', $id)
            ->delete();

        // delete files
        DB::table('api_files')
            ->where('fileable_type', 'product')
            ->where('fileable_id', $id)
            ->delete();

        // delete cfield_product, c_field_value_c_field_product
        foreach (DB::table('api_cfield_product')
                     ->where('product_id', $id)
                     ->get() as $item) {
            DB::table('api_c_field_value_c_field_product')
                ->where('c_field_product_id', $item->id)->delete();
        }
        DB::table('api_cfield_product')
            ->where('product_id', $id)
            ->delete();

        // delete pros_and_cons
        DB::table('api_pros_and_cons')
            ->where('product_id', $id)
            ->delete();

        // delete products
        DB::table('api_products')->where('id', $id)->delete();
    }

    /**
     * @return HigherOrderBuilderProxy|mixed|null
     */
    public
    function minRealPrice(): mixed
    {
        $price = $this->minPriceOnline()->first();
        if ($price) {
            return $price->amount;
        }

        $price = $this->minPriceOffline()->first();
        if ($price) {
            return $price->amount;
        }

        return null;
    }

    /**
     * @return HasOne
     */
    private
    function minimumPrice(): HasOne
    {
        $now = Carbon::now();
        $now->subDays(15);
        $now = $now->format('Y-m-d H:i:s');

        return $this->hasOne(Price::class)
            ->where('status', 'p')
            ->where('updated_at', '>=', $now)
            //->where('amount', '>', 0)
            ->orderBy('amount', 'asc');
    }

    /**
     * @return HasMany
     */
    public function pricesAll(): HasMany
    {
        return $this->hasMany(Price::class)
            ->where('status', 'p')
            ->orderBy('amount');
    }

    /**
     * @return mixed
     */
    public function minimumPriceAll(): mixed
    {
        $ret = $this->minimumPriceBot;
        if ($ret) {
            return $ret;
        } else {
            return $this->minimumPriceMan;
        }
    }

    /**
     * @return HasOne
     */
    public function minimumPriceBot(): HasOne
    {
        return $this->minimumPrice()->where('last_updated_by', 'BOT');
    }

    /**
     * @return HasOne
     */
    public function minimumPriceMan(): HasOne
    {
        return $this->minimumPrice()->where('last_updated_by', 'MAN');
    }

    /**
     * @param $query
     * @param $q
     * @return mixed
     * October 30, 2023
     */
    public function scopeSearch($query, $q): mixed
    {
        if (null !== $q && 0 !== stripos($q, 'id:')) {
            $query
                ->where('name', 'like', '%' . $q . '%')
                ->orWhere('title', 'like', '%' . $q . '%')
                ->orWhere('page_title', 'like', '%' . $q . '%')
                ->orWhere('meta_keywords', 'like', '%' . $q . '%')
                ->orWhere('meta_description', 'like', '%' . $q . '%')
                ->orWhere('part_number', 'like', '%' . $q . '%')
                ->orWhere('source_link', 'like', '%' . $q . '%')
                ->orWhereHas('productDescription', function ($query) use ($q) {
                    $query->search($q);
                });

            $qs = explode(' ', trim($q));
            if (count($qs) > 1) {
                $query
                    ->orWhere(function ($query) use ($qs) {
                        foreach ($qs as $q) {
                            $q = trim($q);
                            $query->where('name', 'like', '%' . $q . '%');
                        }
                    })
                    ->orWhere(function ($query) use ($qs) {
                        foreach ($qs as $q) {
                            $q = trim($q);
                            $query->where('title', 'like', '%' . $q . '%');
                        }
                    });
            }
        }

        return $query;
    }

    /**
     * @param $query
     * @param $status
     * @return mixed
     * November 04, 2023
     */
    public function scopeFilterStatus($query, $status): mixed
    {
        // p: published, u: unpublished
        if (in_array($status, ['p', 'u'])) {
            $query->where('status', $status);
        }

        return $query;
    }

    /**
     * @param $query
     * @param $parent_category_id
     * @return mixed
     * November 04, 2023
     */
    public function scopeFilterParentCategoryId($query, $parent_category_id): mixed
    {
        if (null !== $parent_category_id) {
            $category_ids = array_map(function ($c) {
                return $c['id'];
            }, Category::descendantsAndSelf($parent_category_id)->toArray());

            $query->whereIn('category_id', $category_ids);
        }

        return $query;
    }

    /**
     * @param $query
     * @param $category_id
     * @return mixed
     * November 04, 2023
     */
    public function scopeFilterCategoryId($query, $category_id): mixed
    {
        if (null !== $category_id) {
            $category_ids = array_map(function ($c) {
                return $c['id'];
            }, Category::descendantsAndSelf($category_id)->toArray());

            $query->whereIn('category_id', $category_ids);
        }

        return $query;
    }

    /**
     * @param $query
     * @param $brand_id
     * @return mixed
     * November 04, 2023
     */
    public function scopeFilterBrandId($query, $brand_id): mixed
    {
        if (null !== $brand_id) {
            $query->where('brand_id', $brand_id);
        }

        return $query;
    }

    /**
     * @param $query
     * @param $created_by
     * @return mixed
     * November 04, 2023
     */
    public function scopeFilterCreatedBy($query, $created_by): mixed
    {
        if (null !== $created_by) {
            $query->where('created_by', $created_by);
        }

        return $query;
    }

    /**
     * @param $query
     * @param $updated_by
     * @return mixed
     * November 04, 2023
     */
    public function scopeFilterUpdatedBy($query, $updated_by): mixed
    {
        if (null !== $updated_by) {
            $query->where('updated_by', $updated_by);
        }

        return $query;
    }

    /**
     * @param $query
     * @param $robots
     * @return mixed
     * November 04, 2023
     */
    public function scopeFilterRobots($query, $robots): mixed
    {
        if (in_array($robots, ['noindex, follow', 'noindex, follow'])) {
            $query->where('robots', $robots);
        }

        return $query;
    }

    /**
     * @param $query
     * @param $user_id
     * @return mixed
     * November 04, 2023
     */
    public function scopeFilterUser($query, $user_id): mixed
    {
        if (null !== $user_id) {
            $query->where('user_id', $user_id);
        }

        return $query;
    }

    /**
     * @param $query
     * @param $has_price
     * @return mixed
     * November 04, 2023
     */
    public function scopeFilterHasPrice($query, $has_price): mixed
    {
        // 1: has, 2: not have
        if (in_array($has_price, ['1', '0'])) {
            switch ($has_price) {
                case '0':
                    $query->whereDoesntHave('nonzeroPrices');
                    break;
                case '1':
                    $query->whereHas('nonzeroPrices');
                    break;
            }
        }

        return $query;
    }

    /**
     * @param $query
     * @param $seo
     * @return mixed
     * November 04, 2023
     */
    public function scopeFilterSeo($query, $seo): mixed
    {
        // h: high, m: medium, l: low
        if (in_array($seo, ['h', 'm', 'l'])) {
            switch ($seo) {
                case 'h':
                    $query
                        ->whereNotNull('page_title')
                        ->whereNotNull('meta_keywords')
                        ->whereNotNull('meta_description');
                    break;
                case 'm':
                    $query
                        ->whereNotNull('page_title')
                        ->where(function ($query) {
                            $query
                                ->orWhere(function ($query) {
                                    $query
                                        ->whereNull('meta_description')
                                        ->whereNull('meta_keywords');
                                })
                                ->orWhere(function ($query) {
                                    $query
                                        ->whereNull('meta_description')
                                        ->whereNotNull('meta_keywords');
                                })
                                ->orWhere(function ($query) {
                                    $query
                                        ->whereNotNull('meta_description')
                                        ->whereNull('meta_keywords');
                                });
                        });
                    break;
                case 'l':
                    $query->whereNull('page_title');
                    break;
            }
        }

        return $query;
    }

    /**
     * @return HasMany
     */
    public function clicks(): HasMany
    {
        return $this->hasMany(Click::class);
    }

}
