<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class PricesUnsuspend extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'z-prices:unsuspend';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'unsuspend prices at specified times every 1 minutes';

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
     *
     */
    public function handle()
    {
        $now = Carbon::now();

        DB::table('api_prices')
            ->where('status', 's')
            ->where('num_violations', '<', 4)
            ->whereNotNull('suspend_end_at')
            ->where('suspend_end_at', '<=', $now)
            ->update([
                'api_prices.status' => 'u',
                'suspend_end_at' => null
            ]);
    }

}
