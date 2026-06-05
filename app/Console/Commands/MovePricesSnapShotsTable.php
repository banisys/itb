<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\PricesSnapshot;

/**
 * Class MovePricesSnapShotsTable
 * @package App\Console\Commands
 */
class MovePricesSnapShotsTable extends Command
{

    /**
     * @var string
     */
    protected $signature = 'z-move:prices-snap-shots-table';

    /**
     * @var string
     */
    protected $description = 'Moves data from old prices-snap-shots-table to new one.';

    public function handle()
    {
        $product_ids = array_map(function ($p) {
            return $p->product_id;
        }, DB::table('api_prices_snapshots')
            ->select('product_id')
            ->groupBy('product_id')
            ->orderBy('product_id', 'asc')
            ->get()->toArray());

        //dd($product_ids);

        foreach ($product_ids as $i => $product_id) {
            $prices_snapshots = DB::table('api_prices_snapshots')
                ->where('product_id', $product_id)
                ->get();

            foreach ($prices_snapshots as $prices_snapshot) {
                $data = json_decode(json_encode($prices_snapshot), true);
                PricesSnapshot::create($data);
                DB::table('api_prices_snapshots')
                    ->where('date', $data['date'])
                    ->where('product_id', $data['product_id'])
                    ->delete();
            }

            //dd($product_id, $prices_snapshots->count());
        }
    }

}
