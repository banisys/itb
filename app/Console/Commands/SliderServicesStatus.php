<?php

namespace App\Console\Commands;

use App\Console\MyCommand;
use App\Models\SliderService;
use Carbon\Carbon;

/**
 * Class SliderServicesStatus
 * @package App\Console\Commands
 */
class SliderServicesStatus extends MyCommand
{

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'z-slider-services:status';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Deactivate or activate slider services';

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
        SliderService::where('active', 0)
            ->where('start_at', '<', $now)
            ->where('end_at', '>', $now)
            ->update(['active' => 1]);

        SliderService::where('active', 1)
            ->where(function ($query) use ($now) {
                $query
                    ->where('start_at', '>', $now)
                    ->orWhere('end_at', '<', $now);
            })
            ->update(['active' => 0]);
    }
}
