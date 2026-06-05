<?php

namespace App\Console\Commands;

use App\Jobs\ProcessPricesCrawl;
use App\Models\Price;
use App\Models\Seller;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Class PricesCrawlNew
 * @package App\Console\Commands
 */
class PricesCrawlNew extends Command
{

    protected $signature = 'z-prices:newcrawl';
    protected $description = 'crawl seller prices';

    /**
     * PricesCrawl constructor.
     */
    public function __construct()
    {
        parent::__construct();
    }


    /**
     * @return void
     */
    public function handle(): void
    {
        if ('1' == Setting::get('bot.status', 0)) {
            $sellers = Seller::select('user_id')
                ->with(['user.sbbot'])
//                ->where('user_id',16911)
                ->whereHas('user.bot', function ($query) {
                    $query
                        ->where('status', 'a')
                        ->where('active', 1);
                })->whereHas('user.membershipService', function ($query) {
                    $query->where('active', 1);
                })
                ->get();
            $date = Carbon::now();
            $minute = (integer)Setting::get('bot.period', 360);
            $date->subMinutes($minute);
            $date = $date->format('Y-m-d H:i:s');
            $pricesQuery = function ($userId) use ($date) {
                return Price::select('id')->where('user_id', $userId)
                    ->where('attempts', '<=', 4)
                    ->where(function ($query) {
                        $query
                            ->where(function ($query) {
                                $query
                                    ->where('status', 'u');
                                //->where('amount', 0);
                            })
                            ->orWhere('status', 'p');
                    })
                    ->where('bot_status', 'a')
                    ->where('processing', 0)
                    ->where('updated_at', '<=', $date)
                    ;
            };
            $i = 1;
            $totalQueue = 10;
            foreach ($sellers as $seller) {
                $sbbot = $seller->user->sbbot;
                $count = $pricesQuery($seller->user_id)->count();
                if ($count) {
                    $s = (($minute - 60) * 60) / ($count / 10);
                    $pricesIds = $pricesQuery($seller->user_id)
                        ->orderBy('updated_at', 'asc')
                        ->orderBy('attempts', 'asc')
                        ->take(100)->pluck('id');
                    foreach ($pricesIds->chunk(10) as $j => $items) {
                        for ($c = 1; $c <= $totalQueue; $c++) {
                            $totalJobCount = DB::table('api_jobs')->count();
                            $jobCount = DB::table('api_jobs')->where('queue', 'price-' . $i)->count();
                            if ($jobCount / ($totalJobCount ? $totalJobCount : 1) <= 0.15) {
                                break;
                            } else {
                                if ($i < $totalQueue) {
                                    $i++;
                                } else {
                                    $i = 1;
                                }
                            }
                        }
                        ProcessPricesCrawl::dispatch($items->toArray(), $sbbot)
                            ->onQueue('price-' . $i)
                            ->delay(now()->addSeconds($s * $j));
                        if ($i < $totalQueue) {
                            $i++;
                        } else {
                            $i = 1;
                        }
                        Price::whereIn('id', $items->toArray())->update([
                            'processing' => 1,
                            'updated_at' => DB::raw('updated_at'),
                        ]);
                    }
                }
            }
        }
    }

}
