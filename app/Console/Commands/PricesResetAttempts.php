<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Class PricesResetAttempts
 * @package App\Console\Commands
 */
class PricesResetAttempts extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'z-prices:reset-attempts';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'reset prices attempts';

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
        $query = function () {
            return DB::table('api_prices')
                ->where('attempts', '>', 0);
        };

        $count = $query()->count();
        $query()->update(['attempts' => 0]);

        $this->line("\n" .'<fg=green>Attempts of ' . $count . ' prices resets.</>' . "\n");
    }

}
