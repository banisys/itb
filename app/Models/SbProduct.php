<?php

namespace App\Models;


use App\Events\SbProductEvent;
use App\Helpers\Helper;
use App\Lib\Traits\LogTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Facades\DB;


/**
 * Class SbProduct
 * @package App
 */
class SbProduct extends Model
{

    use LogTrait;

    protected $table = 'api_sb_products';
    protected $fillable = ['user_id', 'title', 'product_id', 'external_product_id', 'regular_price', 'sale_price',
        'status', 'state', 'guaranty_id', 'guaranty_duration', 'status_changed_at', 'select', 'short_description', 'is_on_sale',
        'is_in_stock', 'permalink', 'categories', 'thumbnail', 'thumbnail_filename', 'images', 'images_filenames',
        'custom_fields', 'attributes', 'variations', 'create_join_check', 'processing','crawl_last_date',
        'python_bot_product_id', 'ai_data'
    ];
    protected $attributes = [''];
    protected $casts = ['categories' => 'array', 'images' => 'array', 'custom_fields' => 'array', 'attributes' => 'array',
        'variations' => 'array'];

    public static function boot()
    {
        parent::boot();

        // set log configs
        $columns = [
            'status', 'state', 'product_id',
            'external_product_id', 'regular_price',
            'sale_price', 'title',
        ];
        $actions = ['updating' => 'updated','created' => 'created','deleted' => 'deleted'];
        $type = 'sbproduct';

        // set important columns for logs
        foreach ($actions as $actionKey => $action){
            static::$actionKey(function ($sbProduct) use ($columns,$type,$action) {
                self::createLog($sbProduct,$columns,$type,$action);
            });
        }
    }

    /**
     * @return MorphMany
     */
    public function logs(): MorphMany
    {
        return $this->morphMany(CustomLog::class, 'loggable');
    }


    /**
     * @return BelongsTo
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }


    /**
     * @return BelongsTo
     */
    public function guaranty(): BelongsTo
    {
        return $this->belongsTo(Guaranty::class, 'guaranty_id');
    }


    /**
     * @return BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }


    /**
     * @return BelongsToMany
     */
    public function sbCategories(): BelongsToMany
    {
        return $this->belongsToMany(SbCategory::class, 'api_sb_category_product', 'sb_product_id', 'sb_category_id');
    }


    public function thumb()
    {

    }

    /**
     * @return bool
     */
    public function approve(): bool
    {
        if (isset($this->attributes['status']) && $this->attributes['status'] === 'p') {
            $this->attributes['status'] = 'a';
            $this->attributes['state'] = 't';
            if (isset($this->attributes['thumbnail_filename']) && isset($this->attributes['select']) && $this->attributes['select'] === 's') {
                $this->attributes['state'] = 'j';
            }

            return $this->save();
        }

        return false;
    }

    /**
     * @return bool
     */
    public function setPending(): bool
    {
        if (isset($this->attributes['status']) && $this->attributes['status'] !== 'p') {
            $this->attributes['product_id'] = null;
            $this->attributes['status'] = 'p';
            $this->attributes['state'] = 'r';

            // Remove causes
            DB::table('api_sb_reject_causes')->where('sb_product_id', $this->attributes['id'])->delete();

            return $this->save();
        }

        return false;
    }

    /**
     * @return bool
     */
    public function temporaryReject(): bool
    {
        if (isset($this->attributes['status']) && isset($this->attributes['state'])) {
            if ($this->attributes['status'] === 'p') {
                $this->attributes['status'] = 'tr';
                $this->attributes['product_id'] = null;
            }

            if ($this->attributes['status'] === 'a' && $this->attributes['state'] === 'j') {
                $this->attributes['status'] = 'tr';
                $this->attributes['product_id'] = null;
                $this->attributes['state'] = 'r';
            }
            // event log
            event(new SbProductEvent($this, 'temporary_rejection'));
            return $this->save();

        }

        return false;
    }


    /**
     * @return bool
     */
    public function permanentReject(): bool
    {
        if (isset($this->attributes['status']) && isset($this->attributes['state']) &&
            ($this->attributes['status'] === 'p' || ($this->attributes['state'] === 'j' && $this->attributes['status'] === 'a'))) {
            $this->attributes['status'] = 'pr';
            $this->attributes['product_id'] = null;
            $this->attributes['select'] = 'u';
            event(new SbProductEvent($this, 'permanent_rejection'));
            return $this->save();
        }

        return false;
    }

    public function getLastPermanentCauseAttribute()
    {
        $this->attributes['last_permanent_cause'] = $this->sbRejectCauses->where('type','p')->orderBy('id','desc')->first();
    }

    public function getAttributeLastTemporaryCauseAttribute()
    {
        $this->attributes['last_permanent_cause'] = $this->sbRejectCauses->where('type','t')->orderBy('id','desc')->first();
    }

    /**
     * @return HasMany
     */
    public function sbRejectCauses(): HasMany
    {
        return $this->hasMany(SbRejectCause::class,'sb_product_id');
    }

    /**
     * @return array|string|null
     */
    public function getCrawlLastDateAttribute(): array|string|null
    {
        return Helper::toJalali($this->attributes['crawl_last_date']);
    }

    /**
     * @param $query
     * @return mixed
     */
    public function scopeSelected($query): mixed
    {
        return $query->where('select', 's');
    }

    /**
     * @param $query
     * @return mixed
     */
    public function scopeCreateOrJoin($query): mixed
    {
        return $query->where('state', 'j');
    }

    public function sbBot()
    {
        return $this->hasOne(SbBot::class, 'user_id', 'user_id');
    }

}
