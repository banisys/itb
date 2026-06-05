<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Class PricesResetProcessing
 * @package App\Console\Commands
 */
class PricesResetProcessing extends Command
{

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'z-prices:reset-processing';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Reset prices processing older than 24 hours';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $date = Carbon::now()->subHours(24);

        $query = function () use ($date) {
            return DB::table('api_prices')
                ->where('processing', '>', 0)
                ->where('updated_at', '<', $date->format('Y-m-d H:i:s'));
        };

        $count = $query()->count();
        $query()->update(['processing' => 0]);

        $this->line("\n" .'<fg=green>Processing of ' . $count . ' prices resets.</>' . "\n");
    }

}
