<?php

namespace App\Http\Controllers\Api\V1\Crawler;

use App\Http\Controllers\Controller;
use App\Models\SbBot as  CrawlerBot;
use App\Services\Crawler\CrawlerService;

class CrawlerBotController extends Controller
{
    public function __construct(private CrawlerService $crawlerService)
    {
    }

    public function getCategoriesFromCrawler(CrawlerBot $bot)
    {
        return $this->crawlerService->getCategories($bot);

    }
    public function storeCategoriesFromCrawler(CrawlerBot $bot)
    {
        return $this->crawlerService->storeCategories($bot);

    }
    public function sendCrawlRequest(CrawlerBot $bot)
    {
        return $this->crawlerService->sendProductsCrawlRequest($bot);

    }
}
