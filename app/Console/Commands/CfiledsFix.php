<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Class CfiledsFix
 * @package App\Console\Commands
 */
class CfiledsFix extends Command
{

    protected $signature = 'z-cfileds:fix';
    protected $description = 'Fix Products cfileds';

    public function handle()
    {
        // update data
        $products = DB::table('api_cfield_product')
            ->select(['api_cfield_product.product_id', 'api_products.category_id'])
            ->leftJoin('api_products', 'api_products.id', '=', 'api_cfield_product.product_id')
            ->where('g_cfield_id', 0)
            ->groupBy('api_cfield_product.product_id')
            ->get();

        $bar = $this->output->createProgressBar($products->count());

        echo "\n";
        $bar->start();

        $time = -microtime(true);
        foreach ($products as $i => $product) {
            $product_id = $product->product_id;
            $category_id = $product->category_id;

            $groups = DB::table('api_cfield_g_cfield')
                ->select(['api_cfield_g_cfield.cfield_id', 'api_cfield_g_cfield.g_cfield_id',
                    'api_cfield_product.product_id', 'api_g_cfields.category_id'])
                ->leftJoin('api_cfield_product', 'api_cfield_product.cfield_id', '=', 'api_cfield_g_cfield.cfield_id')
                ->leftJoin('api_g_cfields', 'api_g_cfields.id', '=', 'api_cfield_g_cfield.g_cfield_id')
                ->where('api_cfield_product.product_id', $product_id)
                ->where('api_g_cfields.category_id', $category_id)
                ->get();

            foreach ($groups as $group) {
                DB::table('api_cfield_product')
                    ->where('cfield_id', $group->cfield_id)
                    ->where('product_id', $group->product_id)
                    ->update(['g_cfield_id' => $group->g_cfield_id]);
            }

            $bar->advance();
        }
        $end = sprintf('%f', $time += microtime(true));

        $bar->finish();
        echo "\n\n";

        echo $end . " Seconds!\n";
    }

}
