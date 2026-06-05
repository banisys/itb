<?php

namespace App\Models\Crawler;

use Illuminate\Database\Eloquent\Model;

class CrawlerBotRequest extends Model
{
    public function bot()
    {
        return $this->belongsTo(CrawlerBot::class, 'bot_id');
    }
}