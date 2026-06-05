<?php

namespace App\Console\Commands;

use App\Console\MyCommand;
use App\Models\ItTakhfifBanner;
use App\Models\ItTakhfifService;
use App\Models\Setting;
use Carbon\Carbon;

/**
 * Class ItTakhfifServicesStatus
 * @package App\Console\Commands
 */
class ItTakhfifServicesStatus extends MyCommand
{

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'z-it-takhfif-services:status';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Deactivate or activate it takhfif services and banners';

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
        $date = Carbon::now();

        // check services
        $now = $date->format('Y-m-d H:i:s');
        ItTakhfifService::where('active', 0)
            ->where('start_at', '<', $now)
            ->where('end_at', '>', $now)
            ->update(['active' => 1]);

        ItTakhfifService::where('active', 1)
            ->where(function ($query) use ($now) {
                $query
                    ->where('start_at', '>', $now)
                    ->orWhere('end_at', '<', $now);
            })
            ->update(['active' => 0]);

        // check banners
        $it_takhfif_extend_time = (int) Setting::get('it-takhfif.extend-time', 0);
        $date->subHours($it_takhfif_extend_time);
        $exNow = $date->format('Y-m-d H:i:s');

        ItTakhfifBanner::where('active', 0)
            ->where('start_at', '<', $now)
            ->where('end_at', '>', $exNow)
            ->update(['active' => 1]);

        ItTakhfifBanner::where('active', 1)
            ->where(function ($query) use ($now, $exNow) {
                $query
                    ->where('start_at', '>', $now)
                    ->orWhere('end_at', '<', $exNow);
            })
            ->update(['active' => 0]);
    }

}
