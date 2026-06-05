<?php

namespace App\Models;

use App\Helpers\Helper;
use App\Lib\Traits\CrowlerBotTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Class SbBot
 * @package App
 */
class SbBot extends Model
{
    use CrowlerBotTrait;

    const  CRAWLED_BY_WORDPRESS = 0;
    const  CRAWLED_BY_PYTHON = 1;
    protected $table = 'api_sb_bots';
    protected $fillable = [
        'params',
        'user_id',
        'max_product_changes_count',
        'product_changes_count',
        'status',// d: disabled, e: enabled
        'state', // c: crawl, r: review, s: select
        'crawl_per_page',
        'crawl_current_page',
        'total',
        'crawl_last_status',
        'crawl_last_message',
        'crawl_last_date',
        'processing',
        'plugin_version',
        'crawler_type'
    ];

    protected $casts = [
        'params' => 'json',

    ];

    /**
     * @return BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * @return HasMany
     */
    public function sbMapAttributes(): HasMany
    {
        return $this->hasMany(SbMapAttribute::class);
    }

    /**
     * @return string|null
     */
    public function crawlLastDateFa(): ?string
    {
        $this->attributes['crawl_last_date_fa'] = '';

        if (isset($this->attributes['crawl_last_date'])) {
            $this->attributes['crawl_last_date_fa'] = Helper::toJalali($this->attributes['crawl_last_date']);
        }

        return $this->attributes['crawl_last_date_fa'];
    }

    /**
     * @return string|null
     */
    public function getCrawlLastDateFaAttribute(): ?string
    {
        return $this->crawlLastDateFa();
    }

    /**
     * @return float|int|string
     */
    public function statePercentage(): float|int|string
    {
        $this->attributes['state_percentage'] = '';


        if (isset($this->attributes['crawl_per_page']) && isset($this->attributes['crawl_last_page']) &&
            isset($this->attributes['total'])) {
            if ($this->attributes['total'] > 0) {
                $step = $this->attributes['crawl_per_page'] / $this->attributes['total'];
                $progress = (int)$this->attributes['crawl_current_page'] * $step * 100;
                if ($progress > 100) {
                    $progress = 100;
                }
                $this->attributes['state_percentage'] = (int)($progress / 3);
            }
        }


        // s: 33, i: 33, f: 33
        if (isset($this->attributes['state'])) {
            switch ($this->attributes['state']) {
                case 's':
                    break;
                case 'i':
                    $this->attributes['state_percentage'] = $this->attributes['state_percentage'] + 33;
                    break;
                case 'a':
                    $this->attributes['state_percentage'] = $this->attributes['state_percentage'] + 66;
                    break;
                case 'c':
                    $this->attributes['state_percentage'] = 100;
                    break;
            }
        }

        return $this->attributes['state_percentage'];
    }

    /**
     * @return mixed
     */
    public function sbProductsCount(): mixed
    {
        if (!isset($this->attributes['sb_products_count'])) {
            $this->attributes['sb_products_count'] = $this->user
                ->sbProducts()
                ->count();
        }

        return $this->attributes['sb_products_count'];
    }

    /**
     * @return mixed
     */
    public function sbProductsSelectedCount(): mixed
    {
        if (!isset($this->attributes['sb_products_selected_count'])) {
            $this->attributes['sb_products_selected_count'] = $this
                ->user
                ->sbProducts()
                ->where('state', 'j')
                ->where('select', 's')
                ->count();
        }

        return $this->attributes['sb_products_selected_count'];
    }

    /**
     * @return mixed
     */
    public function sbProductsReadyCount(): mixed
    {
        if (!isset($this->attributes['sb_products_ready_count'])) {
            $this->attributes['sb_products_ready_count'] = $this->user
                ->sbProducts()
                ->where('state', 'f')
                ->where('status', 'a')
                ->count();
        }

        return $this->attributes['sb_products_ready_count'];
    }

    /**
     * @param array $data
     */
    public function syncMapAttribute(array $data)
    {
        foreach ($data as $i => $sbMapAttribute) {
            $temp = SbMapAttribute::where('sb_bot_id', $this->attributes['id'])
                ->where('attribute_id', $sbMapAttribute->attribute_id)
                ->first();

            if (!$temp) {
                $temp = SbMapAttribute::where('sb_bot_id', $this->attributes['id'])
                    ->where('attribute_name', $sbMapAttribute->attribute_name)
                    ->first();
            }


            if ($temp) {
                $temp->attribute_id = $sbMapAttribute->attribute_id;
                $temp->attribute_name = $sbMapAttribute->attribute_name;
                $temp->attribute_type = $sbMapAttribute->attribute_type;
                $temp->cfield_id = $sbMapAttribute->cfield_id;
                $temp->save();
            } else {
                $this->sbMapAttributes()->save($sbMapAttribute);
            }
        }
    }

}
