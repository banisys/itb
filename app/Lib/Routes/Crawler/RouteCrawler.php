<?php

namespace App\Lib\Routes\Crawler;

use App\Http\Controllers\Api\V1\Crawler\CrawlerBotController;
use App\Http\Controllers\Api\V1\Crawler\CrawlerCategoryController;
use App\Http\Controllers\Api\V1\Crawler\CrawlerProductController;
use Illuminate\Support\Facades\Route;

class RouteCrawler
{
    public static function init()
    {
        Route::group(['prefix' => 'v1/crawler', 'as' => 'crawler.'], function () {
            Route::group(['middleware' => ['auth:sanctum']], function () {

                /*************** bot routes ***************/

                Route::post('bots/{bot}/crawl-categories', [CrawlerBotController::class, 'getCategoriesFromCrawler']);
                Route::post('bots/{bot}/store-categories-from-crawler', [CrawlerBotController::class, 'storeCategoriesFromCrawler']);
                Route::post('bots/{bot}/send-crawl-request', [CrawlerBotController::class, 'sendCrawlRequest']);


                /*************** categories routes ***************/

                Route::get('categories', [CrawlerCategoryController::class, 'index']);
                Route::post('categories', [CrawlerCategoryController::class, 'store']);
                Route::put('categories/{category}', [CrawlerCategoryController::class, 'update']);

                Route::delete('categories/{category}', [CrawlerCategoryController::class, 'destroy']);

                Route::get('categories/{category}/get-crawled-products', [CrawlerCategoryController::class, 'getCrawledProducts']);
                Route::post('categories/{category}/store-crawled-products', [CrawlerCategoryController::class, 'storeCrawledProducts']);
                Route::post('categories/update-status', [CrawlerCategoryController::class, 'updateStatus']);
                Route::post('categories/fetch', [CrawlerCategoryController::class, 'fetch']);
                Route::post('categories/status', [CrawlerCategoryController::class, 'updateAllStatus']);
                Route::post('categories/delete', [CrawlerCategoryController::class, 'destroyAll']);
                Route::post('categories/{category}/store-category-products-from-crawler', [CrawlerCategoryController::class, 'storeProductsFromCrawler']);



            });
        });
    }
}
