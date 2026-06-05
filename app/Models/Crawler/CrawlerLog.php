<?php

namespace App\Models\Crawler;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CrawlerLog extends Model
{
    use HasFactory;

    protected $table = 'crawler_logs';
    protected $connection = 'mysql';
    protected $fillable = [
        'bot_id',
        'request_url',
        'request_body',
        'response',
        'response_status',
        'start_time',
        'end_time',
    ];

    public function Bot(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(CrawlerBot::class);

    }

}
