<?php

namespace App\Console\Commands;

use App\Models\PricesSnapshot;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Morilog\Jalali\Jalalian;

/**
 * Class PricesCreateSnapshot
 * @package App\Console\Commands
 */
class PricesCreateSnapshot extends Command
{

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'z-prices:create-snapshot';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a snapshot of max and min of prices of today.';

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
        $start = microtime(true);
        $now_g = Carbon::now();
        $now_g_s = $now_g->format('Y-m-d') . ' 00:00:00';

        $now_j = Jalalian::now();

        $products = Product::select(['id',
            DB::raw('(SELECT ROUND(AVG(amount)) FROM wp_api_prices AS j1 WHERE j1.product_id = wp_api_products.id AND j1.status = \'p\'
                AND j1.last_updated_by = \'BOT\' AND j1.updated_at >= \'' . $now_g_s . '\') AS avg_bot'),
            DB::raw('(SELECT ROUND(AVG(amount)) FROM wp_api_prices AS j2 WHERE j2.product_id = wp_api_products.id AND j2.status = \'p\'
                AND j2.last_updated_by = \'MAN\' AND j2.updated_at >= \'' . $now_g_s . '\') AS avg_man')])
            ->with([
                'minPriceTodayByBot' => function ($query) {
                    $query->select(['id', 'amount', 'product_id']);
                },
                'maxPriceTodayByBot' => function ($query) {
                    $query->select(['id', 'amount', 'product_id']);
                },
                'minPriceTodayByMan' => function ($query) {
                    $query->select(['id', 'amount', 'product_id']);
                },
                'maxPriceTodayByMan' => function ($query) {
                    $query->select(['id', 'amount', 'product_id']);
                },
                /*'lastPriceSnapshot' => function ($query) {
                    $query->select('product_id', 'max', 'min', 'avg', 'date');
                }*/
            ])
            ->where('last_price_updated_at', '>=', $now_g_s)
            ->whereHas('prices', function ($query) {
                $query->where('status', 'p');
            })
            ->get();

        foreach ($products as $i => $product) {
            $min = $max = $avg = 0;

            if ($product->minPriceTodayByBot && $product->maxPriceTodayByBot) {
                $min = $product->minPriceTodayByBot->amount;
                $max = $product->maxPriceTodayByBot->amount;
                $avg = $product->avg_bot;
            } elseif ($product->minPriceTodayByBot) {
                $min = $max = $avg = $product->minPriceTodayByBot->amount;
            } elseif ($product->maxPriceTodayByBot) {
                $min = $max = $avg = $product->maxPriceTodayByBot->amount;
            } else if ($product->minPriceTodayByMan && $product->maxPriceTodayByMan) {
                $min = $product->minPriceTodayByMan->amount;
                $max = $product->maxPriceTodayByMan->amount;
                $avg = $product->avg_man;
            } else if ($product->minPriceTodayByMan) {
                $min = $max = $avg = $product->minPriceTodayByMan->amount;
            } else if ($product->maxPriceTodayByBot) {
                $min = $max = $avg = $product->maxPriceTodayByBot->amount;
            }

            if ($min && $max && $avg) {
                $exists = PricesSnapshot::where('product_id', $product->id)
                        ->where('date', $now_g->format('Y-m-d'))
                        ->count() > 0;

                if (!$exists) {
                    PricesSnapshot::create(
                        [
                            'product_id' => $product->id,
                            'date' => $now_g->format('Y-m-d'),
                            'max' => $max,
                            'min' => $min,
                            'avg' => $avg,
                        ]
                    );
                }
            }
        }

        $end = microtime(true);

        echo "\n";
        echo 'time: ' . ($end - $start);
        echo "\n";
        echo 'count: ' . $products->count();
        echo "\n";
        echo 'today: ' . $now_g;
        echo "\n";
        echo 'today: ' . $now_j;
        echo "\n\n";
    }

}
