<?php

namespace App\Console\Commands;

use App\Models\Module;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Class BannerServicesStatus
 * @package App\Console\Commands
 */
class BannerServicesStatus extends Command
{

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'z-banner-services:status';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'check banner services and activate or deactivate it over time';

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
        $now = Carbon::now();
        $now = $now->format('Y-m-d H:i:s');


        DB::table('api_banner_services')
            ->where(function($query) use ($now) {
                $query
                    ->where('start_at', '>', $now)
                    ->orWhere('end_at', '<', $now);
            })
            ->where('active', 1)
            ->update(['active' => 0]);


        DB::table('api_banner_services')
            ->where('start_at', '<=', $now)
            ->where('end_at', '>=', $now)
            ->where('active', 0)
            ->update(['active' => 1]);


        Module::whereHas('bannerService', function ($query) {
            $query->where('active', 1);
        })->update(['status' => 'p']);

        Module::whereHas('bannerService', function ($query) {
            $query->where('active', 0);
        })->update(['status' => 'u']);
    }

}
