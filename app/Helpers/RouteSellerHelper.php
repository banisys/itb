<?php

namespace App\Helpers;

use App\Http\Controllers\RegisterController;
use App\Http\Controllers\Seller\BannerController;
use App\Http\Controllers\Seller\BannerServiceController;
use App\Http\Controllers\Seller\DocumentController;
use App\Http\Controllers\Seller\MembershipController;
use App\Http\Controllers\Seller\MembershipServiceController;
use App\Http\Controllers\Seller\MyServiceController;
use App\Http\Controllers\Seller\OrderController;
use App\Http\Controllers\Seller\PaymentController;
use App\Http\Controllers\Seller\ProductController;
use App\Http\Controllers\Seller\SbProductController;
use App\Http\Controllers\Seller\SellerProductController;
use App\Http\Controllers\Seller\VerifyController;
use App\Http\Controllers\Seller\WalletController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\SellerPanel\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Seller\HomeController as SellerHomeController;
use App\Http\Controllers\Seller\ProfileController as SellerProfileController;
use App\Http\Controllers\Seller\StoreController as SellerStoreController;
use App\Http\Controllers\Seller\PriceController as SellerPriceController;
use App\Http\Controllers\Seller\UserMessageController;
use App\Http\Controllers\Seller\AdminMessageController;

/**
 * Class RouteSellerHelper
 * @package App\Helpers
 */
class RouteSellerHelper
{

    public static function init(): void
    {
        Route::group(['middleware' => ['auth:web'], 'prefix' => 'seller', 'as' => 'seller.'], function () {
            /******************seller new routing*******************/
            Route::get('get-token', [AuthController::class, 'getToken'])->name('profile.get-token');
            Route::post('agreement', [HomeController::class, 'agreement'])->name('agreement');
            /******************seller new routing*******************/

            Route::get('verify-email/{code}', [RegisterController::class,'verifyEmail'])->name('verify.email');

            Route::post('popup-messages', [SellerHomeController::class,'popupMessages'])->name('popup-messages.update');

            Route::get('profile', [SellerProfileController::class,'edit'])->name('profile.edit');
            Route::patch('profile', [SellerProfileController::class,'update'])->name('profile.update');

            Route::get('store/view', [SellerStoreController::class,'view'])->name('store.view');
            Route::get('store', [SellerStoreController::class,'edit'])->name('store.edit');
            Route::patch('store', [SellerStoreController::class,'update'])->name('store.update');

            Route::get('prices', [SellerPriceController::class, 'index']);

            Route::get('prices/{id}/violations', [SellerPriceController::class, 'violations'])->name('prices.violations');

            Route::get('seller-products', [SellerProductController::class, 'index'])->name('seller-products.index');
            Route::post('seller-products/b-select', [SellerProductController::class, 'bSelect'])->name('seller-products.b-select');
            Route::post('seller-products/{id}/select', [SellerProductController::class, 'select'])->name('seller-products.select');

            Route::get('products', [ProductController::class, 'index'])->name('products.index');

            Route::resource('user-messages', UserMessageController::class);
            Route::post('user-messages/b-read', [UserMessageController::class,'bRead'])->name('user-messages.b-read');
            Route::post('user-messages/b-unread', [UserMessageController::class,'bUnread'])->name('user-messages.b-unread');

            Route::resource('admin-messages', AdminMessageController::class);
            Route::post('admin-messages/b-read', [AdminMessageController::class,'bRead'])->name('admin-messages.b-read');
            Route::post('admin-messages/b-unread', [AdminMessageController::class,'bUnread'])->name('admin-messages.b-unread');

            Route::get('my-services', [MyServiceController::class,'index'])->name('my-services.index');
            Route::get('membership-services', [MembershipServiceController::class,'index'])->name('membership-services.index');
            Route::get('banner-services', [BannerServiceController::class,'index'])->name('banner-services.index');

            Route::resource('payments', PaymentController::class);
            Route::resource('orders',OrderController::class)->except('create', 'edit');
            Route::resource('banners', BannerController::class);
            Route::resource('memberships', MembershipController::class);

            // Custom seller pages
            Route::get('how-to', [SellerHomeController::class,'howTo'])->name('how-to');
            Route::get('how-to-update-price', [SellerHomeController::class,'howToUpdatePrice'])->name('how-to-update-price');
            Route::get('how-to-request-bot', [SellerHomeController::class,'howToRequestBot'])->name('how-to-request-bot');
            Route::get('how-to-add-product', [SellerHomeController::class,'howToAddProduct'])->name('how-to-add-product');

            Route::get('pay', [SellerHomeController::class,'pay'])->name('pay.index');


            Route::get('verify', [VerifyController::class,'index'])->name('verify.index');
            Route::post('send-code', [VerifyController::class,'sendCode'])->name('send-code');
            Route::post('verify', [VerifyController::class,'verify'])->name('verify');


            // documents --------------------------------------------------------------------------------------------------------------------------------
            Route::get('documents/image/{id}', [DocumentController::class,'image'])->name('documents.image');

            // Wallet
            Route::resource('wallets', WalletController::class)->middleware('throttle:60,1');

            // sb-products
            Route::get('sb-products', [SbProductController::class,'index'])->name('sb-products.index');
            Route::post('sb-products/{id}/select', [SbProductController::class,'select'])->name('sb-products.select');
            Route::post('sb-products/bulk-select', [SbProductController::class,'bulkSelect'])->name('sb-products.bulk-select');
            Route::post('sb-products/bulk-unselect', [SbProductController::class,'bulkUnselect'])->name('sb-products.bulk-unselect');
            Route::get('sb-products/statistics', [SbProductController::class,'statistics'])->name('sb-products.statistics');

            // Transaction
//            Route::get('transactions', 'Seller\TransactionController@index')->name('transactions.index');
//            Route::get('transactions/orders', 'Seller\TransactionController@ordersIndex')->name('transactions.orders.index');


            // logout -----------------------------------------------------------------------------------------------------------------------------------
            Route::get('logout', [SellerHomeController::class,'logout'])->name('logout');
        });

        Route::get('/seller{vue?}', [SellerHomeController::class,'index'])->where('vue', '[\/\w\.-]*')->name('seller.index');

    }

}
