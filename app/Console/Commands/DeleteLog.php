<?php

namespace App\Console\Commands;

use App\Models\CustomLog;
use App\Models\PriceCrawlErrorLog;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Console\Command;

class DeleteLog extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'z-delete:logs';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'this command delete logs every day';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * @return void
     */
    public function handle()
    {
        $now = Carbon::now();
        // delete all price crawler logs
        $priceCrawlLogDays = (int) Setting::get('sub_day_for_delete_price_crawler_logs',7);
        PriceCrawlErrorLog::where('created_at','<',$now->subDays($priceCrawlLogDays))->delete();

        // delete custom logs
        $customLogDays = (int) Setting::get('sub_day_for_delete_custom_logs',30);
        CustomLog::where('created_at','<',$now->subDays($customLogDays))->delete();
    }
}
