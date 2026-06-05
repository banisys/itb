<?php

namespace App\Jobs;

use App\Models\Click;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\DB;

/**
 * Class ProcessProductClicksUpdates
 * @package App\Jobs
 */
class ProcessProductClicksUpdates implements ShouldQueue
{

    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected array $pIds;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(array $pIds)
    {
        $this->pIds = $pIds;
    }

    public function handle()
    {
        // Update product clicks
        DB::table('api_products')->where('id', $this->pIds['product_id'])
            ->update([
                'clicks' => DB::raw('clicks + 1'),
            ]);


        DB::table('api_prices')->whereIn('id', $this->pIds['price_ids'])
            ->update([
                'clicks' => DB::raw('clicks + 1'),
            ]);


        Click::updateOrCreate(
            [
                'ip' => $this->pIds['user_ip'],
                'product_id' => $this->pIds['product_id']
            ],[
                'count' => DB::raw('count + 1'),
            ]
        );
    }
}
