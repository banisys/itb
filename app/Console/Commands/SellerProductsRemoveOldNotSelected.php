<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class SellerProductsRemoveOldNotSelected extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sellerproducts:remove-old-notselected';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'remove seller products that does not selected after 10 days';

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
        $n = Carbon::now();
        $n->subDays(10);

        DB::table('api_sellers_products')
            ->where('status', 'readed')
            ->where('updated_at', '<', $n)
            ->delete();
    }

}
