<?php

namespace App\Helpers;

use App\Http\Controllers\Api\V1\App\CategoryController;
use App\Http\Controllers\Api\V1\App\General\GeneralController;
use App\Http\Controllers\Api\V1\App\General\PostController;
use App\Http\Controllers\Api\V1\App\General\ProductController as GeneralProductController;
use App\Http\Controllers\Api\V1\App\General\SellerController;
use App\Http\Controllers\Api\V1\App\Registered\AuthController;
use App\Http\Controllers\Api\V1\App\Registered\MessageController;
use App\Http\Controllers\Api\V1\Site\HomeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\App\Registered\SellerController as RegisteredSellerController;
use App\Http\Controllers\Api\V1\App\Registered\ProductController as RegisteredProductController;
use App\Http\Controllers\Api\V1\App\ProductController;

/**
 * Class RouteAdminHelper
 * @package App\Helpers
 */
class RouteAppV1Helper
{
    public static function init(): void
    {
        Route::group(['prefix' => 'v1'], function () {
            Route::get('/products/carousel/popular', [CategoryController::class, 'popular']);
            Route::get('/products/carousel/selling', [ProductController::class, 'selling']);
            Route::get('/products/carousel/new', [ProductController::class, 'new']);


            // Taheri
            Route::get('sliders', [GeneralController::class, 'sliders']);
            Route::get('it-discounts', [GeneralController::class, 'itDiscounts']);
            Route::get('shortcuts', [GeneralController::class, 'shortcuts']);
            Route::get('categories-brands', [GeneralController::class, 'categoriesBrands']);
            Route::get('categories', [GeneralController::class, 'categories']);
            Route::get('brands', [GeneralController::class, 'brands']);
            Route::get('search/products', [GeneralController::class, 'products']);
            Route::get('search/filters', [GeneralController::class, 'filters']);
            Route::post('compare', [GeneralController::class, 'compare']);
            Route::get('search/posts', [PostController::class, 'posts']);
            Route::get('post/{characteristic}/description', [PostController::class, 'description']);
            Route::post('check-user', [AuthController::class, 'checkUser']);
            Route::post('verify-mobile', [AuthController::class, 'verifyMobile']);
            Route::post('verify-email', [AuthController::class, 'verifyEmail']);
            Route::post('choose-email', [AuthController::class, 'chooseEmail']);
            // Route::post('login-or-register', [AuthController::class, 'normalLogin']);
            Route::get('seller/{seller_id}', [SellerController::class, 'seller']);
            Route::get('product/{product_id}', [GeneralProductController::class, 'index']);
            Route::get('product/{product_id}/description', [GeneralProductController::class, 'description']);
            Route::get('seller/{seller_id}/comments', [SellerController::class, 'comments']);//<=here
            Route::get('seller/{seller_id}/products', [SellerController::class, 'products']);//<=here
            Route::get('product/{product_id}/comments', [GeneralProductController::class, 'comments']);
            Route::get('product/{product_id}/products', [GeneralProductController::class, 'products']);
            Route::get('product/{product_id}/posts', [GeneralProductController::class, 'posts']);
            Route::get('product/{product_id}/prices', [GeneralProductController::class, 'prices']);
            Route::get('product/{product_id}/snapshots', [GeneralProductController::class, 'snapshots']);

            Route::middleware('auth:sanctum')->group(function () {
                Route::post('seller/comment', [RegisteredSellerController::class, 'comment']);
                Route::post('product/comment', [RegisteredProductController::class, 'comment']);
                Route::post('product/bookmark', [RegisteredProductController::class, 'bookmark']);
                Route::get('bookmarked', [RegisteredProductController::class, 'bookmarked']);
                Route::post('product/report', [RegisteredProductController::class, 'report']);
                Route::post('message', [MessageController::class, 'message']);
                Route::delete('message/{message_id}', [MessageController::class, 'destroy']);
                Route::get('messages', [MessageController::class, 'index']);
                Route::get('chats/{message_id}', [MessageController::class, 'chats']);
                Route::post('reply/{message_id}', [MessageController::class, 'reply']);
                Route::get('new-messages/count', [MessageController::class, 'count']);
                Route::post('like-comment/{comment_id}', [RegisteredProductController::class, 'likeComment']);
                Route::post('edit-profile',[AuthController::class,'editProfile']);
                Route::post('get-verify-code',[AuthController::class,'getProfileVerifyCode']);
                Route::post('me',[AuthController::class,'me']);
            });

        });
    }
}