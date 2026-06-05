<?php

namespace App\Console\Commands;

use App\Models\MinPrice;
use App\Models\Product;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

/**
 * Class MinPricesCache
 * @package App\Console\Commands
 * December 09, 2023
 */
class MinPricesCache extends Command
{

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'z-min-prices:cache';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Cache minimum prices';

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
        $start = microtime(true);

        ini_set('memory_limit', '2048M');

        // insert missing
        $products = Product::select(['id', 'category_id', 'brand_id'])
            ->withCount(['pricesAll'])
            ->with([
                'minPriceOffline' => function ($query) {
                    $query->select(['id', 'product_id', 'amount', 'updated_at', 'last_updated_by', 'status']);
                },
                'minPriceOnline' => function ($query) {
                    $query->select(['id', 'product_id', 'amount', 'updated_at', 'last_updated_by', 'status']);
                },
            ])
            ->orderBy('id', 'asc')
            ->whereDoesntHave('minPrice')
            ->get();

        foreach ($products as $product) {
            $this->updateDb($product);
        }


        // get list of expired values
        $now = now()->subMinutes(10)->timestamp;
        $min_prices = MinPrice::where('checked_at', '<', $now)
            ->with([
                'product' => function ($query) {
                    $query
                        ->select(['id', 'category_id', 'brand_id'])
                        ->withCount(['pricesAll'])
                        ->with([
                            'minPriceOffline' => function ($query) {
                                $query->select(['id', 'product_id', 'amount', 'updated_at', 'last_updated_by', 'status']);
                            },
                            'minPriceOnline' => function ($query) {
                                $query->select(['id', 'product_id', 'amount', 'updated_at', 'last_updated_by', 'status']);
                            },
                        ]);
                },
            ])
            ->get();


        foreach ($min_prices as $min_price) {
            $this->updateDb($min_price->product);
        }


        $end = microtime(true);
        $msg = 'z-min-prices:cache command completed in ' . (round($end - $start, 3)) . ' second(s)';
        Log::info($msg);
        $this->line($msg);

        $this->line($min_prices->count());
    }

    /**
     * @param $product
     * @return void
     */
    private function updateDb($product): void
    {
        if ($product) {
            $now = now()->timestamp;
            $minPrice = $product->minPriceOnline ?: $product->minPriceOffline;
            $data = [
                'product_id' => $product->id,
                'category_id' => $product->category_id,
                'brand_id' => $product->brand_id,
                'sellers_count' => $product->prices_all_count,
                'min_price_id' => $minPrice?->id,
                'min_price_amount_asc' => $minPrice ? $minPrice->amount : 1000000000000,
                'min_price_amount_desc' => $minPrice ? $minPrice->amount : 0,
                'min_price_updated_at' => $minPrice?->updated_at,
                'checked_at' => $now,
            ];
            MinPrice::updateOrCreate(['product_id' => $data['product_id']], $data);
        }
    }

    /**
     * December 09, 2023
     */
    public function handle_old()
    {
        $start = microtime(true);

        $products = Product::select(['id', 'category_id', 'brand_id'])
            ->withCount(['pricesAll'])
            ->with([
                'minPriceOffline' => function ($query) {
                    $query->select(['id', 'product_id', 'amount', 'updated_at', 'last_updated_by', 'status']);
                },
                'minPriceOnline' => function ($query) {
                    $query->select(['id', 'product_id', 'amount', 'updated_at', 'last_updated_by', 'status']);
                },
            ])
            ->orderBy('id', 'asc')
            ->get();

        foreach ($products as $product) {
            $minPrice = $product->minPriceOnline ?: $product->minPriceOffline;

            $data = [
                'product_id' => $product->id,
                'category_id' => $product->category_id,
                'brand_id' => $product->brand_id,
                'sellers_count' => $product->prices_all_count,
                'min_price_id' => $minPrice?->id,
                'min_price_amount_asc' => $minPrice ? $minPrice->amount : 1000000000000,
                'min_price_amount_desc' => $minPrice ? $minPrice->amount : 0,
                'min_price_updated_at' => $minPrice?->updated_at,
            ];

            MinPrice::updateOrCreate(['product_id' => $data['product_id']], $data);
        }

        $end = microtime(true);

        $msg = 'z-min-prices:cache command completed in ' . (round($end - $start, 3)) . ' second(s)';

        Log::info($msg);
        $this->line($msg);
    }

}
