<?php

namespace App\Console;

use App\Models\Setting;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

/**
 * Class Kernel
 * @package App\Console
 */
class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
        //
    ];

    /**
     * Define the application's command schedule.
     *
     * @param Schedule $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        if (!Setting::get('schedule.status', 0) ||
            Setting::get('lock.dashboard', 0) ||
            config('app.debug') === true) {
            return;
        }

        $schedule->command('z-python-bot:crawl-home-pages')->everyMinute();
        for ($i = 1; $i <= 5; $i++) {
            $schedule->command('queue:work --queue=python-bot-home-page-' . $i)->runInBackground()->withoutOverlapping();
        }
        $schedule->command('z-python-bot:crawl-internal-pages')->everyMinute();
        for ($i = 1; $i <= 5; $i++) {
            $schedule->command('queue:work --queue=python-bot-internal-page-' . $i)->runInBackground()->withoutOverlapping();
        }
        // queues
        $schedule->command('queue:work --queue=default')->runInBackground()->withoutOverlapping();
        $schedule->command('queue:work --queue=db')->runInBackground()->withoutOverlapping();
        $schedule->command('queue:work --queue=sb-bot')->runInBackground()->withoutOverlapping();
        $schedule->command('queue:work --queue=sb-product-thumbnail')->runInBackground()->withoutOverlapping();
        $schedule->command('queue:work --queue=digikala-categories')->runInBackground()->withoutOverlapping();
        $schedule->command('queue:work --queue=digikala-products')->runInBackground()->withoutOverlapping();
        $schedule->command('queue:restart')->everyThirtyMinutes()->runInBackground();
        $schedule->command('queue:retry all')->daily()->at('12:00');
        for ($i = 1; $i <= 10; $i++) {
            $schedule->command('queue:work --queue=price-' . $i)->runInBackground()->withoutOverlapping();
        }
        // run queue update prices
        $schedule->command('queue:work --queue=price-n')->runInBackground()->withoutOverlapping();

        // price
        $schedule->command('z-prices:newcrawl')->everyMinute();
        $schedule->command('z-prices:create-snapshot')->daily()->at('23:30');
        //$schedule->command('z-prices:unpublish-expired-prices')->daily()->at('23:30');
        $schedule->command('z-prices:reset-attempts')->daily()->at('23:40');
        $schedule->command('z-prices:reset-processing')->daily()->at('23:50');
        $schedule->command('z-prices:unpublish')->hourly();
        $schedule->command('z-prices:unsuspend')->everyMinute();
        $schedule->command('z-bots:check')->everyMinute();
        $schedule->command('z-min-prices:cache')->everyFiveMinutes()->withoutOverlapping();

        // sb-bots and sb-products
        $schedule->command('z-sb:crawl-bots')->everyMinute();
        $schedule->command('z-sb:crawl-products')->everyMinute();
        $schedule->command('z-sb:check-tokens')->everyFiveMinutes();
        //send request to crawl with python
        $schedule->command('crawl:send-crawl-request')->everyMinute();
        for ($i = 1; $i <= 10; $i++) {
            $schedule->command('queue:work --queue=bot_crawl_request_' . $i)->runInBackground()->withoutOverlapping();
        }
        //store crawled products
        $schedule->command('crawl:store-crawled-products')->everyMinute();
        for ($i = 1; $i <= 10; $i++) {
            $schedule->command('queue:work --queue=bot_crawl_store_products_' . $i)->runInBackground()->withoutOverlapping();
        }

        // seller-services
        $schedule->command('z-membership-services:check')->hourly();
        $schedule->command('z-membership-services:status')->everyFifteenMinutes();
        $schedule->command('z-banner-services:status')->everyFifteenMinutes();
        $schedule->command('z-it-takhfif-services:status')->everyFifteenMinutes();
        $schedule->command('z-slider-services:status')->everyFifteenMinutes();

        // sms notifications
        $schedule->command('z-seller:send-products-count')->daily()->at('16:00');
        $schedule->command('z-seller:send-please-update-prices')->daily()->at('10:00');
        $schedule->command('z-seller:send-banner-published')->hourly();
        $schedule->command('z-seller:send-panel-expired')->daily()->at('10:00');
        $schedule->command('z-seller:send-it-takhfif-expired')->daily()->at('10:00');

        // logs
        $schedule->command('z-delete:logs')->daily()->at('12:00');
        $schedule->command('z-delete:old-sms-logs')->daily()->at('12:00');
        $schedule->command('z-logs:backup-daily')->daily()->at('23:59');

        // crm
        $schedule->command('tasks:status')->daily()->at('00:00');
        $schedule->command('notifies:make')->everyMinute();
        $schedule->command('z-stores:check-basket')->daily()->at('7:30');
        $schedule->command('z-auto-assign:free-stores')->daily()->at('8:00');
        $schedule->command('sales-experts:check-stores 1')->daily()->at('21:00');
        $schedule->command('z-enamad:check')->everyFiveMinutes();
        $schedule->command('z-documents:check-expire')->daily()->at('00:01');
        $schedule->command('z-calculate:collaboration')->daily()->at('02:00');

        // products
        //$schedule->command('z-products:reset-clicks')->daily()->at('00:15');
        $schedule->command('violations:notify')->cron('0 */3 * * *');
        $schedule->command('z-product:check-accessing')->daily()->at('17:30');

        // elastic-search
        $schedule->command('unify:elastic-search-engine')->daily()->at('01:00');
        $schedule->command('z-elastic-search:index-sellers')->everySixHours();
        //$schedule->command('site-map:ping-google')->everyThirtyMinutes();

        $schedule->command('z-seller:index-categories')->daily()->at('03:00');

        $schedule->command('z-clicks:reset-clicks-per-date')->daily()->at('04:00');

    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands(): void
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }

}
