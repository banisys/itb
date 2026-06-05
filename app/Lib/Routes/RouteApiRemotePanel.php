<?php

namespace App\Lib\Routes;

use App\Http\Controllers\Api\V1\RemotePanel\AdminNoteController;
use App\Http\Controllers\Api\V1\RemotePanel\BotController;
use App\Http\Controllers\Api\V1\RemotePanel\BotLogController;
use App\Http\Controllers\Api\V1\RemotePanel\CartableController;
use App\Http\Controllers\Api\V1\RemotePanel\ProductController;
use App\Http\Controllers\Api\V1\RemotePanel\SiteLinkController;
use App\Http\Controllers\Api\V1\RemotePanel\StoreController;
use App\Http\Controllers\Api\V1\RemotePanel\StoreProductController;
use App\Http\Controllers\Api\V1\RemoteWorkPanel\AuthController;
use Illuminate\Support\Facades\Route;

/**
 * RouteApiRemotePanel
 * App\Lib\Routes
 *
 * February 28, 2024
 */
class RouteApiRemotePanel
{

    /**
     * @return void
     *
     * February 28, 2024
     */
    public static function init(): void
    {
        Route::group(['prefix' => 'v1/remote-panel'], function () {
            Route::group(['middleware' => ['auth:sanctum']], function () {
                // stores
                Route::get('/stores', [StoreController::class, 'index']);
                Route::get('/stores/filters', [StoreController::class, 'filters']);
                Route::get('/stores/sorts', [StoreController::class, 'sorts']);

                // bots
                Route::get('/bots', [BotController::class, 'index']);
                Route::get('/bots/filters', [BotController::class, 'filters']);
                Route::get('/bots/sorts', [BotController::class, 'sorts']);
                Route::post('/bots', [BotController::class, 'store']);
                Route::put('/bots/{id}', [BotController::class, 'update']);
                Route::delete('/bots/{id}', [BotController::class, 'destroy']);


                Route::get('/bot-logs', [BotLogController::class, 'index']); //<=??
                Route::get('/bot-logs/filters', [BotController::class, 'filters']);
                Route::get('/bot-logs/sorts', [BotController::class, 'sorts']);
                Route::post('/bot-logs', [BotController::class, 'store']);
                Route::put('/bot-logs/{id}', [BotController::class, 'update']);
                Route::delete('/bot-logs/{id}', [BotController::class, 'destroy']);





                Route::get('/admin-notes', [AdminNoteController::class, 'index']);
                Route::get('/admin-notes/sorts', [AdminNoteController::class, 'sorts']);
                Route::post('/admin-notes', [AdminNoteController::class, 'store']);
                Route::put('/admin-notes/{id}', [AdminNoteController::class, 'update']);
                Route::delete('/admin-notes/{id}', [AdminNoteController::class, 'destroy']);

                // site-links
                Route::get('/site-links', [SiteLinkController::class, 'index']);
                Route::get('/site-links/filters', [SiteLinkController::class, 'filters']);
                Route::get('/site-links/sorts', [SiteLinkController::class, 'sorts']);
                Route::delete('/site-links/{id}', [SiteLinkController::class, 'destroy']);
                Route::post('/site-links/{id}/reject', [SiteLinkController::class, 'reject']);
                Route::post('/site-links/{id}/accept', [SiteLinkController::class, 'accept']);

                // store-products
                Route::get('/store-products', [StoreProductController::class, 'index']);
                Route::get('/store-products/filters', [StoreProductController::class, 'filters']);
                Route::get('/store-products/sorts', [StoreProductController::class, 'sorts']);
                Route::delete('/store-products/{id}', [StoreProductController::class, 'destroy']);
                Route::post('/store-products/{id}/reject', [StoreProductController::class, 'reject']);
                Route::post('/store-products/{id}/accept', [StoreProductController::class, 'accept']);

                // products
                Route::get('/products', [ProductController::class, 'index']);
                Route::get('/products/filters', [ProductController::class, 'filters']);
                Route::get('/products/sorts', [ProductController::class, 'sorts']);
                Route::get('/products/{id}/logs', [ProductController::class, 'logs']);
                Route::post('/products', [ProductController::class, 'store']);
                Route::put('/products/{id}', [ProductController::class, 'update']);
                Route::delete('/products/{id}', [ProductController::class, 'destroy']);

                // cartable
                Route::get('/cartable', [CartableController::class, 'index']);
                Route::post('/cartable', [CartableController::class, 'store']);
                Route::put('/cartable/{id}', [CartableController::class, 'update']);
                Route::post('/cartable/{id}/complete', [CartableController::class, 'complete']);
                Route::post('/cartable/{id}/send', [CartableController::class, 'send']);
                Route::post('/cartable/{id}/reject', [CartableController::class, 'reject']);
                Route::post('/cartable/{id}/join', [CartableController::class, 'join']);

                // me
                Route::get('/me', [AuthController::class, 'me']);
            });

            // auth routes
            Route::post('/login', [AuthController::class, 'login']);
            /*Route::post('/change-password-code', [AuthController::class, 'getCode']);
            Route::post('/update-password', [AuthController::class, 'updatePassword']);          */

            // admin routes
            Route::group(['prefix' => 'admin', 'middleware' => ['auth:sanctum']], function () {
                /*Route::apiResource('settings', SettingController::class)->only(['index', 'update']);

                Route::apiResource('user-agents', UserAgentController::class);
                Route::post('user-agents/deleteAll', [UserAgentController::class, 'destroyAll']);

                Route::apiResource('reject-causes', RejectCauseController::class)->except('show');
                Route::post('reject-causes/deleteAll', [RejectCauseController::class, 'destroyAll']);

                Route::apiResource('selector-types', SelectorTypeController::class);
                Route::post('selector-types/deleteAll', [SelectorTypeController::class, 'destroyAll']);

                Route::apiResource('categories', CategoryController::class);
                Route::post('categories/deleteAll', [CategoryController::class, 'destroyAll']);


                Route::get('products/get-brands', [RemoteWorkPanelAdminProductController::class, 'getBrandsByCategoryId']);
                Route::apiResource('products', RemoteWorkPanelAdminProductController::class);
                Route::post('products/deleteAll', [RemoteWorkPanelAdminProductController::class, 'destroyAll']);
                Route::post('products/update-pros-and-cons', [RemoteWorkPanelAdminProductController::class, 'updateProsCons']);
                Route::post('products/check-pricing', [RemoteWorkPanelAdminProductController::class, 'checkPricing']);
                Route::post('products/cField/store', [RemoteWorkPanelAdminProductController::class, 'cFieldStore']);
                Route::post('products/cField/destroy', [RemoteWorkPanelAdminProductController::class, 'cFieldDestroy']);
                Route::post('products/read-attributes-by-bot/{id}', [RemoteWorkPanelAdminProductController::class, 'readAttributesByBot']);


                Route::apiResource('files', FileController::class);
                Route::post('files/deleteAll', [FileController::class, 'destroyAll']);

                Route::apiResource('comments', CommentController::class);

                Route::get('site-links/get-bots', [PythonSiteLinkController::class, 'getBots']);
                Route::apiResource('site-links', PythonSiteLinkController::class);
                Route::post('site-links/deleteAll', [PythonSiteLinkController::class, 'destroyAll']);

                Route::get('/python-products/get-site-links', [PythonProductController::class, 'getSiteLinks']);
                Route::get('/python-products/get-products', [PythonProductController::class, 'getProducts']);
                Route::get('/python-products/get-brands', [PythonProductController::class, 'getBrands']);
                Route::get('/python-products/get-categories', [PythonProductController::class, 'getCategories']);
                Route::apiResource('/python-products', PythonProductController::class);
                Route::post('/python-products/deleteAll', [PythonProductController::class, 'destroyAll']);
                Route::put('/python-products/reject/{botProduct}', [PythonProductController::class, 'rejectUpdate']);

                Route::get('bots/get-sellers', [PythonBotController::class, 'getSellers']);
                Route::apiResource('bots', PythonBotController::class);
                Route::post('bots/deleteAll', [PythonBotController::class, 'destroyAll']);
                Route::post('bots/test', [PythonBotController::class, 'botTest']);
                Route::post('bots/crawl', [PythonBotController::class, 'homePageCrawl']);
                Route::get('bots/sync/data', [PythonBotController::class, 'sync']);

                Route::get('logs', [RemoteWorkPanelAdminLogsLogController::class, 'index']);
                Route::post('logs/deleteAll', [RemoteWorkPanelAdminLogsLogController::class, 'destroyAll']);

                Route::get('reject-histories', [RejectHistoryController::class, 'index']);
                Route::post('reject-histories/deleteAll', [RejectHistoryController::class, 'destroyAll']);

                Route::apiResource('crawler-logs', CrawlerLogController::class)->only('index');
                Route::post('crawler-logs/deleteAll', [CrawlerLogController::class, 'destroyAll']);


                Route::get('sellers/get-states', [SellerController::class, 'getStates']);
                Route::apiResource('sellers', SellerController::class);
                Route::post('sellers/deleteAll', [SellerController::class, 'destroyAll']);

                Route::get('force-sellers/get-sellers', [ForceSellerController::class, 'getSellers']);
                Route::apiResource('force-sellers', ForceSellerController::class);
                Route::post('force-sellers/deleteAll', [ForceSellerController::class, 'destroyAll']);


                Route::get('sellers/all-sales-expert', [SellerController::class, 'getAllSalesExpert']);
                Route::get('sellers/sales-expert/{seller}', [SellerController::class, 'getSalesExpertStore']);
                Route::put('sellers/sales-expert/{seller}', [SellerController::class, 'assignSalesExpert']);
                Route::get('sellers/store-name/{seller}', [SellerController::class, 'getStoreName']);


                Route::group(['prefix' => 'work-tables'], function () {
                    Route::get('get-python-products', [WorkTableController::class, 'getPythonProducts']);
                    Route::post('get-new-product', [WorkTableController::class, 'getNewProduct']);
                    Route::post('linked', [WorkTableController::class, 'linkPythonProduct']);
                    Route::post('change-product-status', [WorkTableController::class, 'changeProductStatus']);
                    Route::get('get-categories', [WorkTableController::class, 'getCategories']);
                    Route::get('get-brands', [WorkTableController::class, 'getBrands']);
                });
                Route::apiResource('faqs', FaqController::class)->only(['index', 'store', 'update']);
                Route::post('faqs/deleteAll', [FaqController::class, 'destroyAll']);

                Route::apiResource('prices', PriceController::class);
                Route::post('prices/deleteAll', [PriceController::class, 'destroyAll']);*/
            });
        });
    }
}
