<?php

namespace App\Jobs;

use App\Models\Price;
use App\Models\SbProduct;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

/**
 * Class ProcessSbProductsSelect
 * @package App\Jobs
 */
class ProcessSbProductsSelect implements ShouldQueue
{

    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $user_id;

    public function __construct($user_id)
    {
        $this->user_id = $user_id;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle(): void
    {
        $user_id = $this->user_id;
        $user = User::findOrFail($user_id);

        $prices = Price::where('user_id', $user_id)
            ->where('bot_status', 'a')
            ->get();

        $max_prices_count = $user->activeMembershipService ? $user->activeMembershipService->prices_count : 0;

        $count = 0;
        foreach ($prices as $price) {
            $prices_count = $user->prices()->count();
            $selected_count = $user->sbProducts()->where('select', 's')->count();
            $allow_select = $max_prices_count > ($prices_count + $selected_count);

            $sbBot = $user->sbBot;
            $allow_changes = false;
            if ($sbBot) {
                $max_product_changes_count = $sbBot->max_product_changes_count;
                $product_changes_count = $sbBot->product_changes_count;
                $allow_changes = $max_product_changes_count > $product_changes_count;
            }

            if ($allow_select && $allow_changes) {
                $now = now();
                $sbProduct = SbProduct::where('user_id', $user_id)
                    ->where('permalink', $price->bot_url)
                    ->first();

                if ($sbProduct) {
                    if ($sbProduct->status == 'a' && $sbProduct->state == 's') {
                        $sbProduct->select = 's';
                        $sbProduct->select_at = $now->format("Y-m-d H:i:s");
                        $sbProduct->save();
                        $count++;
                    }
                }
            } else {
                break;
            }
        }

        echo "\n" . $count . ' items selected!';
        echo "\n";
    }

}
