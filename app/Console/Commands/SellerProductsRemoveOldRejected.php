<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class SellerProductsRemoveOldRejected extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sellerproducts:remove-old-rejected';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'remove seller products that rejected and older than 7 days';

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
        /*$n = Carbon::now();
        $n->subDays(7);

        DB::table('api_sellers_products')
            ->where('status', 'rejected')
            ->where('updated_at', '<', $n)
            ->delete();*/
    }

}
