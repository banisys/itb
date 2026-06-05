<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class UnpublishExpiredPrices extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'z-prices:unpublish-expired-prices';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Unpublishing prices that have not been updated for more than 6 months.';

    public function handle()
    {
        DB::table('prices')
            ->where('status', 'p')
            ->where('updated_at', '<', Carbon::now()->subMonths(6))
            ->update(['status' => 'u']);
    }
}


