<?php

namespace App\Lib\Traits;

use App\Models\Crawler\CrawlerBotRequest;
use App\Models\Crawler\CrawlerCategory;
use App\Models\Seller;

trait CrowlerBotTrait
{
    public function seller()
    {
        return $this->belongsTo(Seller::class, 'user_id','user_id');
    }

    public function crawlerCategory()
    {
        return $this->hasMany(CrawlerCategory::class, 'bot_id');
    }

    public function approvedCategories()
    {
        return $this->crawlerCategory()->where('status', 'approved');
    }

    public function getApprovedCategoriesLinks(): array
    {
        $domain = $this->domain;
        return $this->approvedCategories()->select('link')->get()
            ->map(function ($category) use ($domain) {
                $link = $category->link;
                if (!str_starts_with($link, 'http://') && !str_starts_with($link, 'https://')) {
                    $link = $domain . "/" . ltrim($link, '/');
                }
                return $link;
            })->toArray();
    }


    public function getCategoryProductsSelectorAttribute()
    {
        $bot = $this;
        $params = (object)$bot->params;
        return $params?->category_products_selector ?? null;
    }

    public function getPaginationPatternAttribute()
    {
        $bot = $this;
        $params = (object)$bot->params;
        return $params?->pagination_pattern ?? null;

    }

    public function getDomainAttribute()
    {
        $bot = $this;
        $website_url = $bot->seller?->website;
        $parsed_url = parse_url($website_url);
        $parsed_url['scheme'] = 'https';
        $domain = $parsed_url['scheme'] . '://' .
            (isset($parsed_url['host']) ? $parsed_url['host'] : '') .
            (isset($parsed_url['path']) ? $parsed_url['path'] : '') .
            (isset($parsed_url['query']) ? '?' . $parsed_url['query'] : '') .
            (isset($parsed_url['fragment']) ? '#' . $parsed_url['fragment'] : '');
        return $domain;
    }

    public function requests()
    {
        return $this->belongsToMany(CrawlerBotRequest::class, 'api_crawler_bot_request', 'bot_id', 'request_id')->withTimestamps();
    }
    public function getIsCrawlableAttribute():bool
    {
        $bot = $this;
        return $bot->status =='e'  ;
    }
}