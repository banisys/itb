<?php

namespace App\Console\Commands;

use App\Models\Brand;
use App\Models\MinPrice;
use App\Models\Price;
use App\Models\Product;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Class BrandPricesCache
 * @package App\Console\Commands
 * December 11, 2023
 */
class BrandPricesCache extends Command
{

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'z-brand-prices:cache';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Cache brand prices';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    private function makeCache()
    {
        $header = ['brand_id', 'category_id', 'sellers_count'];

        $brand_categories = Product::select(['category_id', 'brand_id',
            DB::raw('(select count(*) from wp_api) as sellers_count')])
            ->groupBy(['category_id', 'brand_id'])
            ->get();

        $rows = [];
        foreach ($brand_categories as $brand_category) {
            $rows[] = [
                'brand_id' => $brand_category->brand_id,
                'category_id'  => $brand_category->category_id,
                'sellers_count' => $brand_category->sellers_count,
            ];
        }

        $this->table($header, $rows);
    }

    /**
     * December 09, 2023
     */
    public function handle()
    {
        $start = microtime(true);

        $this->makeCache();

        $end = microtime(true);

        $msg = 'z-brand-prices:cache command completed in ' . (round($end - $start, 3)) . ' second(s)';

        Log::info($msg);
        $this->line($msg);
    }

}
