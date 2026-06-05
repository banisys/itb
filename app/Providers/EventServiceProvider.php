<?php

namespace App\Providers;

use App\Events\CrmEvent;
use App\Events\PageSpeedLogEvent;
use App\Events\PriceEvent;
use App\Events\ProductEvent;
use App\Events\SbProductEvent;
use App\Events\SellerProductEvent;
use App\Events\SmsEvent;
use App\Events\UserEvent;
use App\Events\UserLogEvent;
use App\Listeners\CreateCrmRecently;
use App\Listeners\CreateUserAction;
use App\Listeners\PageSpeedLogListener;
use App\Listeners\SmsListener;
use App\Listeners\UpdateProductLastPriceUpdatedAt;
use App\Listeners\UpdateProductVisible;
use App\Listeners\Users\LoginLogoutListener;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

/**
 * Class EventServiceProvider
 * @package App\Providers
 */
class EventServiceProvider extends ServiceProvider
{
    /**
     * The event to listener mappings for the application.
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [
        Registered::class => [
            SendEmailVerificationNotification::class,
        ],
        ProductEvent::class => [
            CreateUserAction::class,
        ],
        SellerProductEvent::class => [
            CreateUserAction::class,
        ],
        UserEvent::class => [
            CreateUserAction::class,
        ],
        UserLogEvent::class => [
            LoginLogoutListener::class
        ],
        PriceEvent::class => [
            CreateUserAction::class,
            UpdateProductLastPriceUpdatedAt::class,
            UpdateProductVisible::class
        ],
        CrmEvent::class => [
            CreateCrmRecently::class
        ],
        SbProductEvent::class => [
            CreateUserAction::class,
        ],
        SmsEvent::class => [
            SmsListener::class
        ],
        PageSpeedLogEvent::class => [
            PageSpeedLogListener::class
        ],
    ];

    /**
     * Register any events for your application.
     */
    public function boot(): void
    {
        //
    }

    /**
     * Determine if events and listeners should be automatically discovered.
     */
    public function shouldDiscoverEvents(): bool
    {
        return false;
    }

}
