<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class PricesUnprocess extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'z-prices:unprocess';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'unprocess unfinished crawling prices if there is no job in queue';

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
        /*
        $date = Carbon::now();
        $date->subHours(5);

        DB::table('api_prices')
            ->where('processing', 1)
            ->where('updated_at', '<', $date->format('Y-m-d H:i:s'))
            ->update([
                'processing' => 0,
                'updated_at' => DB::raw('updated_at'),
            ]);*/
    }

}
