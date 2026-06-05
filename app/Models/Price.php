<?php

namespace App\Models;

use App\Helpers\Helper;
use App\Lib\Traits\ModelScopePublishedTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;
use Illuminate\Database\Eloquent\Relations\MorphMany;

/**
 * Class Price
 * @package App
 */
class Price extends Model
{

    protected $table = 'api_prices';
    protected $fillable = ['product_id', 'user_id', 'guaranty_id', 'processing',
        'guaranty_duration', 'amount', 'description', 'clicks', 'status', 'bot_url', 'bot_status',
        'last_updated_by', 'attempts', 'reject_bot_comment', 'created_by'];
    protected $appends = ['last_update'];


    public function scopeFilter($query)
    {
        $queryString = request('query');
        if (isset($queryString) && trim($queryString) != '') {
            $query->where(function ($q) use ($queryString) {
//                $q->where('question', 'like', '%' . $queryString . '%')
//                    ->orWhere('answer', 'like', '%' . $queryString . '%');
            });
        }
        $productId = request('product_id');
        if (isset($productId) && trim($productId) != '') {
            $query->where('product_id', $productId);
        }

    }

    public static function boot()
    {
        parent::boot();

        static::deleting(function ($price) {
            // before delete() method call this
            $price->violations()->delete();
            $price->userReport()->delete();
        });
    }

    /**
     * @return HasMany
     */
    public function logs(): HasMany
    {
        return $this->hasMany(PriceCrawlErrorLog::class, 'price_id');
    }

    /**
     * @return BelongsTo
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class)->select(['id', 'category_id', 'brand_id', 'name', 'title', 'status',
            'clicks', 'created_at', 'updated_at']);
    }

    /**
     * @return BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * @return BelongsTo
     */
    public function guaranty(): BelongsTo
    {
        return $this->belongsTo(Guaranty::class)->select(['id', 'name', 'company_name', 'website', 'tel', 'fax', 'address',
            'email', 'score', 'status', 'created_at', 'updated_at']);
    }

    /**
     * @param $value
     * @return int
     */
    public static function clean($value): int
    {
        $fa = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹', ','];
        $en = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9', ''];
        return (integer)trim(str_replace($fa, $en, $value));
    }

    /**
     * @return string
     * @throws \Exception
     */
    public function getLastUpdateAttribute(): string
    {
        $this->attributes['last_update'] = Helper::formatLastUpdate($this->updated_at);

        return $this->attributes['last_update'];
    }

    /**
     * @return HasMany
     */
    public function violations(): HasMany
    {
        return $this->hasMany(Violation::class);
    }

    /**
     * @return string|null
     */
    public function getSuspendEndAtAttribute(): ?string
    {
        return Helper::toJalali($this->attributes['suspend_end_at']);
    }

    /**
     * @return HasOne
     */
    public function userReport(): HasOne
    {
        return $this->hasOne(UserReport::class);
    }

    /**
     * @return MorphMany
     */
    public function userActions(): MorphMany
    {
        return $this->morphMany(UserAction::class, 'actionable')->orderBy('id', 'desc');
    }

    /**
     * @return HasOneThrough
     */
    public function sbProduct(): HasOneThrough
    {
        return $this->hasOneThrough(SbProduct::class, Product::class);
    }

    /**
     * @param $query
     * @return mixed
     * November 20, 2023
     */
    public function scopeUpdated($query): mixed
    {
        $date = now();
        $date->subDays(15);
        $date = $date->format('Y-m-d H:i:s');
        //dd($date);
        return $query->where('api_prices.updated_at', '>=', $date);
    }

    /**
     * @param $query
     * @return mixed
     * November 20, 2023
     */
    public function scopePublished($query): mixed
    {
        return $query->where('api_prices.status', 'p');
    }

}
