<?php

namespace App\Console\Commands;

use App\Jobs\PythonBotCrawler;
use App\Models\PythonBot;
use App\Models\PythonBotSiteLink;
use App\Models\Seller;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Class PythonBotCrawlInternalPages
 * @package App\Console\Commands
 */
class PythonBotCrawlInternalPages extends Command
{

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'z-python-bot:crawl-internal-pages {python-bot?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'this command created for checked site-links table';

    private function getSiteLinks($ids, $minute)
    {
        $date = Carbon::now();
        $date->subMinutes($minute);
        $links = collect();

        foreach ($ids as $botId) {
            $bot = PythonBot::find($botId);
            $siteLinks = PythonBotSiteLink::select('id', 'bot_id')
                ->where('bot_id', $botId)
                ->where(function ($query) use ($date) {
                    $query->whereHas('pythonBot', function ($query) {
                        $query->where('status', 'a')
                            ->where('active', 1)
                            ->whereHas('user.membershipService', function ($query) {
                                $query->where('active', 1);
                            });
                    });
                    //                        ->where('updated_at', '<=', $date);
                })
                ->whereCheck(0)
                //                ->where('is_product',1)
                ->where('processing', 0)
                ->where('attempts', '<=', 3)
                ->orderBy('attempts', 'asc')
                ->orderBy('updated_at', 'asc')
                ->take($bot->ssr ? $bot->ssr_sync_requests : $bot->csr_sync_requests)
                ->pluck('id');


            $links->push(...$siteLinks);
        }
        return $links;
    }

    /**
     * Execute the console command.
     *
     * @return void
     */
    public function handle(): void
    {
        $botId = $this->argument('python-bot');
        $pythonBotIds = [];
        if ($botId) {
            $pythonBotIds[] = $botId;
        } else {
            $sellers = Seller::select('user_id')
                ->whereHas('user.pythonBot', function ($query) {
                    $query
                        ->where('status', 'a')
                        ->where('active', 1);
                })
                ->whereHas('user.membershipService', function ($query) {
                    $query->where('active', 1);
                })
                ->get();

            foreach ($sellers as $seller) {
                $pythonBotIds[] = $seller->user->pythonBot->id;
            }
        }
        $this->crawlSiteLinks($pythonBotIds);
    }

    private function crawlSiteLinks($ids)
    {
        $minute = (int) Setting::get('bot.period', 360);
        $siteLinks = $this->getSiteLinks($ids, $minute);
        $count = $siteLinks->count();

        if ($count) {
            $i = 1;
            $totalQueue = 5;
            $s = (($minute - 60) * 60) / ($count / 10);
            foreach ($siteLinks->chunk(20) as $j => $items) {

                for ($c = 1; $c <= $totalQueue; $c++) {
                    $totalJobCount = DB::table('api_jobs')->count();
                    $jobCount = DB::table('api_jobs')->where('queue', 'python-bot-internal-page-' . $i)->count();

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
                //            $pythonCrawler = new PythonCrawler();
                //            $pythonCrawler->setSiteLinksBySiteLinkPython($items);
                
                PythonBotCrawler::dispatch($items->toArray(), 'internal-page')
                    ->onQueue('python-bot-internal-page-' . $i)
                    ->delay(now()->addSeconds($s * $j));

                if ($i < $totalQueue) {
                    $i++;
                } else {
                    $i = 1;
                }

                PythonBotSiteLink::whereIn('id', $items->toArray())->update([
                    'processing' => 1,
                    'updated_at' => DB::raw('updated_at'),
                ]);
            }
        }
    }
}
