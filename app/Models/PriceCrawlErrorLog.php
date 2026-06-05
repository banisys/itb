<?php

namespace App\Models;

use App\Helpers\Helper;
use Illuminate\Database\Eloquent\Model;

/**
 * Class PriceCrawlErrorLog
 * @package App
 */
class PriceCrawlErrorLog extends Model
{
    /**
     * @var string
     */
    protected $table = 'api_price_crawl_error_logs';
    /**
     * @var string[]
     */
    protected $fillable = ['price_id','error_code','error_message'];

    /**
     * @return string|null
     */
    public function getCreatedAtAttribute(): ?string
    {
        return Helper::toJalali($this->attributes['created_at']);
    }
}
