<?php

namespace App\Console\Commands;

use App\Models\Seller;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Console\Command;

/**
 * Class StoresCheckBasket
 * @package App\Console\Commands
 */
class StoresCheckBasket extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'z-stores:check-basket';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check store basket every day';


    /**
     * @return void
     */
    public function handle(): void
    {
        $subMonths = Setting::get('sub_month_for_suspend_store',4);
        Seller::with(['user'])
            ->whereDoesntHave('user.membershipServices',function($query) use ($subMonths){
                $query->where('api_membership_services.created_at','>=',Carbon::today()->subMonths($subMonths));
            })->whereDoesntHave('user.bannerServices',function($query) use ($subMonths){
                $query->where('api_banner_services.created_at','>=',Carbon::today()->subMonths($subMonths));
            })->whereDoesntHave('user.itTakhfifServices',function($query) use ($subMonths){
                $query->where('api_it_takhfif_services.created_at','>=',Carbon::today()->subMonths($subMonths));
            })
            ->where('basket', 's')->update(['basket' => 'c']);
    }
}
