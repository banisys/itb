<?php

namespace App\Listeners;

use App\Events\Event;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Class UpdateProductLastPriceUpdatedAt
 * @package App\Listeners
 */
class UpdateProductLastPriceUpdatedAt
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * @param Event $event
     */
    public function handle(Event $event): void
    {
        $product_id = $event->model->product_id;

        $now = Carbon::now();
        DB::table('api_products')->where('id', $product_id)->update([
            'last_price_updated_at' => $now->format('Y-m-d H:i:s'),
        ]);
    }

}
