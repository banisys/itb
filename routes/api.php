<?php

use App\Http\Controllers\Admin\BannerServiceController;
use App\Http\Controllers\Admin\CrmController;
use App\Http\Controllers\Admin\ItTakhfifBannerController;
use App\Http\Controllers\Admin\ItTakhfifServiceController;
use App\Http\Controllers\Admin\MembershipServiceController;
use App\Http\Controllers\Admin\PerformanceController;
use App\Http\Controllers\Admin\SalesExpertController;
use App\Http\Controllers\Admin\TurnoverController;
use App\Http\Controllers\Api\V1\CategoryController as ApiCategoryController;
use App\Http\Controllers\Api\V1\SearchController;
use App\Http\Controllers\Api\V1\SellerPanel\AuthController;
use App\Http\Controllers\Api\V1\SellerPanel\BotController;
use App\Http\Controllers\Api\V1\SellerPanel\DocumentController;
use App\Http\Controllers\Api\V1\SellerPanel\GeneralController;
use App\Http\Controllers\Api\V1\SellerPanel\MessageController;
use App\Http\Controllers\Api\V1\SellerPanel\OrderController as SellerOrderController;
use App\Http\Controllers\Api\V1\SellerPanel\PriceController;
use App\Http\Controllers\Api\V1\SellerPanel\SbProductController;
use App\Http\Controllers\Api\V1\SellerPanel\StoreInfosController;
use App\Http\Controllers\Api\V1\SellerPanel\TicketController;
use App\Http\Controllers\Api\V1\Site\HomeController;
use App\Http\Controllers\Api\V1\VoipController as ApiVoipController;
use App\Http\Controllers\SpaController;
use Illuminate\Support\Facades\Route;
use App\Lib\Routes\RouteApiApp;
use App\Lib\Routes\RouteApiRemotePanel;
use App\Http\Controllers\Api\V1\Mag\ProductController as MagProductController;
use App\Lib\Routes\Crawler\RouteCrawler;

/*****************seller****************/

/*****************seller****************/
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

/****************************************/
Route::get('/slider', [HomeController::class,'slider']);
Route::get('/category', [HomeController::class,'category']);
/****************************************/


Route::middleware('auth:api')->get('/admin/init', [SpaController::class,'init']);

Route::group(['middleware' => ['auth:api']], function () {
    // crm/spa
    Route::get('/admin/crm/spa', [CrmController::class,'spa']);
    Route::get('/admin/crm/spa/must-contact', [CrmController::class,'mustContact']);
    Route::get('/admin/crm/spa/must-contract', [CrmController::class,'mustContract']);
    Route::get('/admin/crm/spa/must-followup', [CrmController::class,'mustFollowup']);
    Route::get('/admin/crm/spa/must-extend', [CrmController::class,'mustExtend']);
    Route::get('/admin/crm/spa/must-contact-for-extend', [CrmController::class,'mustContactForExtend']);
    Route::get('/admin/crm/spa/must-create-product', [CrmController::class,'mustCreateProduct']);
    Route::get('/admin/crm/spa/must-update-price', [CrmController::class,'mustUpdatePrice']);
    Route::get('/admin/crm/spa/must-activate-robot', [CrmController::class,'mustActivateRobot']);
    Route::get('/admin/crm/spa/free-stores', [CrmController::class,'freeStores']);
    Route::get('/admin/crm/spa/registered-stores', [CrmController::class,'registeredStores']);
    Route::get('/admin/crm/spa/pause-stores', [CrmController::class,'pauseStores']);
    Route::get('/admin/crm/spa/pause-to-free-stores', [CrmController::class,'pauseToFreeStores']);
    Route::get('/admin/crm/spa/black-stores', [CrmController::class,'blackStores']);
    Route::post('/admin/crm/spa/assign-by-same', [CrmController::class,'assignBySame']);
    Route::post('/admin/crm/spa/assign-by-performance', [CrmController::class,'assignByPerformance']);

    // api/admin/it-takhfif-services
    Route::resource('/admin/it-takhfif-services', ItTakhfifServiceController::class);
    Route::resource('/admin/it-takhfif-banners', ItTakhfifBannerController::class);
    Route::post('/admin/it-takhfif-banners/{id}/duplicate', [ItTakhfifBannerController::class,'duplicate']);

    // banner-services
    Route::get('/admin/banner-services/{store_id}', [BannerServiceController::class,'index']);
    Route::get('/admin/banner-services/{store_id}/create', [BannerServiceController::class,'create']);
    Route::get('/admin/banner-services/{id}/edit', [BannerServiceController::class,'edit']);
    Route::post('/admin/banner-services/{store_id}', [BannerServiceController::class,'store']);
    Route::put('/admin/banner-services/{id}', [BannerServiceController::class,'update']);
    Route::delete('/admin/banner-services/{id}', [BannerServiceController::class,'destroy']);

    // banner-services/banners
    Route::get('/admin/banner-services/banners/{banner_service_id}', [BannerServiceController::class,'bannersIndex']);
    Route::get('/admin/banner-services/banners/{banner_service_id}/create', [BannerServiceController::class,'BannersCreate']);
    Route::get('/admin/banner-services/banners/{id}/edit', [BannerServiceController::class,'BannersEdit']);
    Route::post('/admin/banner-services/banners/{banner_service_id}', [BannerServiceController::class,'BannersStore']);
    Route::put('/admin/banner-services/banners/{id}', [BannerServiceController::class,'BannersUpdate']);
    Route::delete('/admin/banner-services/banners/{id}', [BannerServiceController::class,'BannersDestroy']);

    // membership-services
    Route::get('/admin/membership-services/{store_id}', [MembershipServiceController::class,'index']);
    Route::get('/admin/membership-services/{store_id}/create', [MembershipServiceController::class,'create']);
    Route::get('/admin/membership-services/{id}/edit', [MembershipServiceController::class,'edit']);
    Route::post('/admin/membership-services/{store_id}', [MembershipServiceController::class,'store']);
    Route::put('/admin/membership-services/{id}', [MembershipServiceController::class,'update']);
    Route::delete('/admin/membership-services/{id}', [MembershipServiceController::class,'destroy']);

    // sales-experts
    Route::get('/admin/sales-experts', [SalesExpertController::class,'index']);
    Route::post('/admin/sales-experts/{sales_expert_id}/transfer', [SalesExpertController::class,'transfer']);

    // performances
    Route::get('/admin/performances', [PerformanceController::class,'index']);

    // turnovers
    Route::get('/admin/turnovers', [TurnoverController::class,'index']);
    Route::put('/admin/turnovers/{id}', [TurnoverController::class,'update']);
});

//Route::get('/v1/categories', [ApiCategoryController::class,'index']);
Route::get('/v1/all-categories-brands', [ApiCategoryController::class,'categoriesBrands']);

// VOIP
Route::group(['prefix' => 'v1/voip', 'as' => 'voip.', 'namespace' => 'Api\V1', 'middleware' => 'bearer-token'], function () {
    Route::get('token', [ApiVoipController::class,'getToken'])->name('get-token');
    Route::post('begin-dial', [ApiVoipController::class,'beginDial'])->name('begin-dial');
    Route::post('cdr', [ApiVoipController::class,'cdr'])->name('cdr');
    Route::post('end-dial', [ApiVoipController::class,'endDial'])->name('end-dial');
});

//Route::get('/admin/home/user', 'Admin\HomeController@user');

/*Route::get('/banner-services', 'PostController@index');
Route::post('/post/create', 'PostController@store');
Route::get('/post/edit/{id}', 'PostController@edit');
Route::post('/post/update/{id}', 'PostController@update');
Route::delete('/post/delete/{id}', 'PostController@delete');*/

//<====================
\App\Helpers\RouteAppV1Helper::init();
//<====================

////////////////////////////////public search

////notice => check updating and creating types

Route::get('search/products/public', [SearchController::class, 'products']);

Route::get('search/filters/public', [SearchController::class, 'filters']);

Route::post('search/searched', [SearchController::class, 'searched']);

Route::post('search/behavior', [SearchController::class, 'behavior']);

Route::group(["prefix" => "seller-dashboard"], function () {
    Route::middleware('auth:sanctum')->group(function () {
        //Auth controllers
        Route::get('logout', [AuthController::class, 'logout']);
        Route::patch('password', [AuthController::class, 'updatePassword']);
        //Auth controllers
        Route::get('get-basic-infos', [GeneralController::class, 'getBasicInfos'])->name('seller.get-basic-infos');
        //General controllers
        Route::get('get-seller-membership-services', [GeneralController::class, 'getSellerMembershipServices'])->name('seller.get-membership-services');
        Route::get('get-bank-accounts', [GeneralController::class, 'getBankAccounts'])->name('seller.bank-accounts');
        Route::post('check-discount-code',[GeneralController::class, 'checkDiscountCode'])->name('seller.check-discount-code');
        Route::post('save-store-personality',[GeneralController::class, 'saveStorePersonality'])->name('seller.save-store-personality');
        Route::post('set-seller-invoice', [GeneralController::class, 'setSellerInvoice'])->name('seller.set-invoice');
        Route::get('get-seller-payments', [GeneralController::class, 'getSellerPayments'])->name('seller.get-payments');
        Route::post('check-invoice-code', [GeneralController::class, 'checkInvoiceCode'])->name('seller.check-invoice-code');
//        Route::get('get-seller-orders-factor', [GeneralController::class, 'getSellerOrdersFactor'])->name('seller.get-orders-factor');

//        Route::post('orders', [SellerOrderController::class, 'store']);
        Route::get('get-home-infos', [GeneralController::class, 'getHomeInfos'])->name('seller.get-home-infos');
        Route::get('get-violations', [GeneralController::class, 'getViolations'])->name('seller.get-violations');
        //General controllers
        //Price controllers
        Route::get('get-new-price-page-infos', [PriceController::class, 'index'])->name('seller.get-new-price-page-infos');
        Route::get('get-seller-searched-products', [PriceController::class, 'getSellerSearchedProducts'])->name('seller.get-seller-searched-products'); //done!
        Route::get('get-seller-searched-filters', [PriceController::class, 'getSellerSearchedFilters'])->name('seller.get-seller-searched-filters'); //done!
        Route::get('get-seller-searched-ids', [PriceController::class, 'getSellerSearchedIds'])->name('seller.get-seller-searched-ids'); //done!
        Route::post('set-seller-price', [PriceController::class, 'store'])->name('seller.set-seller-price'); //done!
        Route::post('edit-seller-price', [PriceController::class, 'update'])->name('seller.edit-seller-price'); //done!
        Route::post('destroy-seller-price', [PriceController::class, 'destroy'])->name('seller.destroy-seller-price'); //done!
        Route::get('get-seller-related-prices-products', [PriceController::class, 'getSellerRelatedPricesProducts'])->name('seller.get-related-prices-products');
        Route::post('publish-seller-price/{id}', [PriceController::class, 'publish'])->name('seller.publish-seller-price');
        Route::post('update-seller-prices', [PriceController::class, 'uSPrices'])->name('seller.update-seller-prices');
        Route::get('get-store-infos', [StoreInfosController::class, 'getStoreInfos'])->name('seller.get-store-infos');
        Route::post('update-store-infos', [StoreInfosController::class, 'updateStoreInfos'])->name('seller.update-store-infos');

        //<== branches
        Route::post('edit-branch', [StoreInfosController::class, 'editBranch']);
        Route::get('get-branches', [StoreInfosController::class, 'getBranches']);
        Route::post('destroy-branch', [StoreInfosController::class, 'destroyBranch']);

        //Price controllers
        //Documents controllers
        Route::resource('seller-documents', DocumentController::class)->only(['index', 'store']);
        Route::get('seller-documents/image/{id}', [DocumentController::class, 'image'])->name('documents.image');
        //Documents controllers
        //bot controllers
        Route::get('get-bot-infos', [BotController::class, 'index']);
        //Route::get('bot/create', [BotController::class, 'create']);
        Route::post('set-bot', [BotController::class, 'store']);
        Route::post('update-bot', [BotController::class, 'update']);
        Route::get('bot/edit', [BotController::class, 'edit']);
        //bot controllers
        //sb-categories
        Route::get('get-sb-categories', [SbProductController::class, 'getSbCategories'])->name('get-sb-categories.index');
        Route::get('sb-products', [SbProductController::class, 'index'])->name('sb-products.index');
        Route::post('sb-products/{id}/select', [SbProductController::class, 'select'])->name('sb-products.select');
        Route::get('sb-products/statistics', [SbProductController::class, 'statistics'])->name('sb-products.statistics');
        /********************/
        Route::get('tickets', [TicketController::class, 'tickets']);//ok
        Route::post('ticket', [TicketController::class, 'ticket']);//ok
        Route::get('tickets/departments', [TicketController::class, 'departments']);//ok
        Route::get('ticket/{ticket_id}/messages', [TicketController::class, 'messages']);//here


        Route::post('ticket/{ticket_id}/replay', [TicketController::class, 'replay']);//ok
        Route::post('ticket/{ticket_id}/close', [TicketController::class, 'close']);//ok
        /********************/
        Route::delete('message/{message_id}', [MessageController::class, 'destroy']);
        Route::get('messages/{type}', [MessageController::class, 'index']);
        Route::get('chats/{message_id}', [MessageController::class, 'chats']);
        Route::post('chats/{message_id}', [MessageController::class, 'store']);
        Route::get('new-messages/count', [GeneralController::class, 'count']);
        /********************/
    });
});

RouteApiRemotePanel::init();
RouteApiApp::init();

Route::get('mag/products', [MagProductController::class, 'index']);

RouteCrawler::init();
