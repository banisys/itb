<?php

namespace App\Console\Commands;

use App\Helpers\Helper;
use App\Models\Price;
use App\Models\Seller;
use Carbon\Carbon;
use Illuminate\Console\Command;

/**
 * Class SellerSendProductsCount
 * @package App\Console\Commands
 */
class SellerSendProductsCount extends Command
{

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'z-seller:send-products-count';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send SMS to active sellers about number of products that have been created today.';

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
     * Execute the console command.
     *
     * @return void
     */
    public function handle(): void
    {
        $sellers = Seller::with(['user'])
            ->select('id', 'user_id')
            ->where('status', 'a')
            ->whereHas('user.activeMembershipService')
            ->get();

        $start = Carbon::yesterday()->addHours(16)->format('Y-m-d H:i:s');
        $end = Carbon::today()->addHours(16)->format('Y-m-d H:i:s');

        foreach ($sellers as $seller) {
            $priceCount = Price::where('user_id', $seller->user_id)
                ->where(function ($query) use($seller) {
                    $query
                        ->whereNull('created_by')
                        ->orWhere('created_by', '<>', $seller->user_id);
                })
                ->whereHas('product',function ($query) use($seller) {
                    $query->where('status','p');
                })
                ->whereBetween('created_at', [$start, $end])
                ->count();

            if ($priceCount > 0 && $seller->user->mobile) {
                //$this->line($seller->user->id . ': ' . $priceCount);
                Helper::sendOTPByTemplate('ITBProductsCreated', $seller->user->mobile, $seller->user_id, ['token' => $priceCount]);
            }
        }
    }
}
