<?php

namespace App\Models\Crawler;
use App\Models\SbBot as CrawlerBot;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CrawlerCategory extends Model
{
    use HasFactory;

    protected $table = 'api_crawler_categories';
    protected $connection = 'mysql';
    protected $fillable = [
        'parent_id',
        'bot_id',
        'link',
        'title',
        'stage',
        'status',
        'attempts',
        'last_page',
    ];

    public function Bot(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(CrawlerBot::class);
    }

    public function getCategoryProductsCrawlerRequestBodyAttribute(): array
    {
        $bot = $this->bot;
        $params = (object)$bot->params;
        $url = $this->link;
        return [
            "is_csr" => $bot->is_csr,
            "url" => $this->bot->seller->website . '/' . $url,
            "headless" => $params->headless ?? true,
            "user_agent" => $params?->user_agent ?? "",
            "timeout" => $params?->timeout ?? 200,
            "selectors" => $params?->product_selector ?? "",
            "waited_xpath" => $params?->waited_xpath ?? "",
            "window_width" => $params?->window_width ?? "1920",
            "window_height" => $params?->window_height ?? "800",

        ];
    }
}
