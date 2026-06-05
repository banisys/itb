<?php

namespace App\Listeners;

use App\Events\Event;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Class UpdateProductVisible
 * @package App\Listeners
 */
class UpdateProductVisible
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
        $status = $event->model->status;

        if ($status === 'p') {
            DB::table('api_products')
                ->where('id', $product_id)
                ->where('visible', 0)
                ->where('creator_sys', 'SB')
                ->update([
                    'visible' => 1,
                ]);
        }
    }

}
