<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Morilog\Jalali\Jalalian;

/**
 * Class ProductsResetClicks
 * @package App\Console\Commands
 */
class ProductsResetClicks extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'z-products:reset-clicks';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Reset products clicks at first day of jalali month';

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
    public function handle(): void
    {
        /*if (1 === Jalalian::now()->getDay()) {
            DB::table('api_products')->update(['clicks' => 0]);
        }*/
    }

}
