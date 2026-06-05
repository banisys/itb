<?php

namespace App\Console\Commands;

use App\Helpers\Helper;
use App\Models\BannerService;
use Illuminate\Console\Command;

/**
 * Class SellerSendBannerPublished
 * @package App\Console\Commands
 */
class SellerSendBannerPublished extends Command
{

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'z-seller:send-banner-published';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send SMS to sellers about publishing their banners.';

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
        $date1 = now();
        $date2 = clone $date1;

        $date1 = $date1->subDay()->format('Y-m-d H:i:s');
        $date2 = $date2->subHour()->format('Y-m-d H:i:s');

        $banners = BannerService::where('active', 1)
            ->with(['user'])
            ->where('notified', 0)
            ->whereBetween('start_at', [$date1, $date2])
            ->get();

        foreach ($banners as $banner) {
            if (true === Helper::sendOTPByTemplate('ITBBannerPublished', $banner->user->mobile,
                    $banner->user_id, ['token' => $banner->duration])) {
                $banner->notified = true;
                $banner->save();
            }
        }
    }

}
