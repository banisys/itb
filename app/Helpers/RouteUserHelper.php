<?php

namespace App\Helpers;

use App\Http\Controllers\User\AdminMessageController;
use App\Http\Controllers\User\HomeController;
use App\Http\Controllers\User\ProfileController;
use App\Http\Controllers\User\RegisterController;
use App\Http\Controllers\User\UserMessageController;
use App\Http\Controllers\User\VerifyController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;

/**
 * Class RouteUserHelper
 * @package App\Helpers
 */
class RouteUserHelper
{

    public static function init()
    {
        Route::group(['middleware' => ['auth:web'], 'prefix' => 'user', 'as' => 'user.'], function () {
            Route::post('register/seller', [RegisterController::class, 'store'])->name('seller.store');
            Route::get('register/seller', [RegisterController::class, 'create'])->name('seller.create');
            //<==
            Route::post('popup-messages', [HomeController::class, 'popupMessages'])->name('popup-messages.update');

            Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
            Route::patch('profile', [ProfileController::class, 'update'])->name('profile.update');

            Route::resource('user-messages', UserMessageController::class);
            Route::post('user-messages/b-read', [UserMessageController::class, 'bRead'])->name('user-messages.b-read');
            Route::post('user-messages/b-unread', [UserMessageController::class, 'bUnread'])->name('user-messages.b-unread');

            Route::resource('admin-messages', AdminMessageController::class);
            Route::post('admin-messages/b-read', [AdminMessageController::class, 'bRead'])->name('admin-messages.b-read');
            Route::post('admin-messages/b-unread', [AdminMessageController::class, 'bUnread'])->name('admin-messages.b-unread');

            Route::get('password', [ProfileController::class, 'password'])->name('password.edit');
            Route::patch('password', [ProfileController::class, 'updatePassword'])->name('password.update');

            Route::get('verify', [VerifyController::class, 'index'])->name('verify.index');
            Route::post('send-code', [VerifyController::class, 'sendCode'])->name('send-code');
            Route::post('verify', [VerifyController::class, 'verify'])->name('verify');

            Route::get('logout', [HomeController::class, 'logout'])->name('logout');
        });

        Route::get('/user', [HomeController::class, 'index'])->name('user.index');
    }

}
