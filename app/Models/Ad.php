<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Vinkla\Hashids\Facades\Hashids;

class Ad extends Model
{
    protected $guarded = [];
    protected $table = 'api_ads';

    const DEFAULT_IMAGE_EXTENSION = 'webp';
    const SECONDARY_IMAGE_EXTENSION = 'jpg';
    const SIZES = [
        'tm' => [200, 200],
        'sm' => [400, 400],
        'md' => [600, 600]
    ];
    const AD_TYPE = [
        'e' => 'معاوضه',
        's' => 'فروش',
        'b' => 'خرید',
    ];

    const PRICE_TYPE = [
        'p' => 'قیمت',
        'd' => 'توافقی',
        'f' => 'رایگان',
    ];

    const GENUINENESS = [
        'o' => 'اصل',
        'c' => 'کپی',
        'h' => 'های کپی',
        'f' => 'غیر اصل',
    ];

    const PRODUCT_CONDITION = [
        'n' => 'نو',
        'l' => 'در حد نو',
        'u' => 'کار کرده',
        'nr' => 'نیاز به تعمیر',
        'r' => 'تعمیر شده',
    ];

    const STATUS = [
        'p' => 'منتشر شده',
        'u' => 'منتشر نشده',
        'd' => 'پیش نویس',
        'e' => 'منقضی شده',
        'r' => 'حذف شده',
        'g' => 'منتقل شده',
    ];

    const STATUS_CONFIRM = [
        'p' => 'در دست بررسی',
        'c' => 'تائید شده',
        'r' => 'رد شده',
    ];

	/**
     * The "booting" method of the model.
     *
     * @return void
     */
    protected static function boot(): void
    {
        parent::boot();
        static::deleting(function($ad) {
            $ad->tags()->detach();
            $ad->cfields()->detach();
            $ad->children()->delete();
        });
    }

    /**
     * @return mixed
     */
    public function getHashidAttribute(): mixed
    {
        return Hashids::connection('ads')->encode($this->attributes['id']);
    }

    /**
     * @param $time
     * @return string
     */
    public function getCanAnswerFromAttribute($time): string
    {
        return substr($time, 0, -3);
    }

    /**
     * @param $time
     * @return string
     */
    public function getCanAnswerToAttribute($time): string
    {
        return substr($time, 0, -3);
    }

    /**
     * @return BelongsTo
     */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * @return MorphOne
     */
    public function action(): MorphOne
    {
        return $this->morphOne(UserAction::class, 'actionable');
    }

    /**
     * @return MorphMany
     */
    public function actions(): MorphMany
    {
        return $this->morphMany(UserAction::class, 'actionable');
    }

    /**
     * @return HasMany
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    /**
     * @return HasOne
     */
    public function lastUnverifiedTransaction(): HasOne
    {
        return $this->hasOne(Transaction::class)->orderBy('id', 'DESC')->where('verified', 0);
    }

    /**
     * @return BelongsTo
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * @return BelongsTo
     */
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    /**
     * @return BelongsTo
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * @return BelongsTo
     */
    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class);
    }

    /**
     * @return BelongsToMany
     */
    public function cfields(): BelongsToMany
    {
        return $this->belongsToMany(CField::class, 'api_ad_cfield', 'ad_id', 'cfield_id')->withPivot('value');
    }

    /**
     * @return BelongsToMany
     */
    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'api_ad_tag');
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
        return $this->morphOne(File::class, 'fileable')->orderBy('id', 'asc');
    }

    /**
     * @return HasOne
     */
    public function parent(): HasOne
    {
        return $this->hasOne(Ad::class, 'id', 'parent_id');
    }

    /**
     * @return HasMany
     */
    public function children(): HasMany
    {
        return $this->hasMany(Ad::class, 'parent_id', 'id');
    }

    /**
     * @return HasOne
     */
    public function lastChild(): HasOne
    {
        return $this->hasOne(Ad::class, 'parent_id', 'id')->orderBy('id', 'DESC');
    }

    /**
     * @return HasMany
     */
    public function reports(): HasMany
    {
        return $this->hasMany(AdUserReport::class);
    }

    /**
     * @param $size
     * @return array|int[]
     */
    public static function getSize($size): array
    {
        // if $size is an array, return value is an array of sizes.
        if(is_array($size)) {
            $sizes = [];
            foreach($size as $eachSize) {
                if(isset(self::SIZES[$eachSize])) {
                    $sizes[$eachSize] = self::SIZES[$eachSize];
                }
            }

            if(count($sizes) === 0) {
                $sizes['sm'] = self::SIZES['sm'];
            }

            return $sizes;
        }

        // if $size is not an array, return value is an array of one size.
        if(isset(self::SIZES[$size])) {
            return self::SIZES[$size];
        }

        return self::SIZES['sm'];
    }
}
