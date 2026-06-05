<?php

namespace App\Console\Commands\Crawler;

use App\Jobs\Crawler\SendCrawlRequestJob;
use App\Models\SbBot;
use App\Models\Setting;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class DispatchCrawlRequestsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'crawl:send-crawl-request {--bot_id=*}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'sample with bot ids: artisan  crawl:send-crawl-request --bot_id=1 --bot_id=2   or without bot id  crawl:send-crawl-request';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // $this->disableDeactiveBots();
        $bots_ids = $this->option('bot_id') ?? [];
        $bots = SbBot::where([
            'crawler_type' => SbBot::CRAWLED_BY_PYTHON,
            'status' => 'e',
            'state' => 'c',
            'processing' => 0
        ])->when(!empty($bots_ids), function ($query) use ($bots_ids) {
            $query->whereIn('id', $bots_ids);
        })
            ->get();
        $count = $bots->count();
        if ($count > 0) {
            $minute = (int)Setting::get('bot.period', 360);
            $s = (($minute - 60) * 60) / ($count / 10);
            $i = 1;
            $totalQueue = 10;
            foreach ($bots->chunk(10) as $j => $bots_items) {
                for ($c = 1; $c <= $totalQueue; $c++) {
                    $totalJobCount = DB::table('api_jobs')->count();
                    $jobCount = DB::table('api_jobs')->where('queue', 'bot_crawl_request_' . $i)->count();
                    if ($jobCount / ($totalJobCount ?: 1) <= 0.15) {
                        break;
                    } else {
                        if ($i < $totalQueue) {
                            $i++;
                        } else {
                            $i = 1;
                        }
                    }
                }
                SendCrawlRequestJob::dispatch($bots_items)
                    ->onQueue('bot_crawl_request_' . $i)
                    ->delay(now()->addSeconds($s * $j));
                if ($i < $totalQueue) {
                    $i++;
                } else {
                    $i = 1;
                }
                SbBot::whereIn('id', $bots_items->pluck('id')->toArray())->update(['processing' => 1]);
            }
        }
    }

    private function disableDeactiveBots()
    {
        // Disable all bots with no service
        SbBot::where(function ($query) {
            $query
                ->whereDoesntHave('user.activeMembershipService')
                ->orWhere('product_changes_count', '>=', DB::raw('wp_api_sb_bots.max_product_changes_count'))
                ->orWhereHas('user.seller', function ($query) {
                    $query
                        ->where('website', '')
                        ->orWhereNull('website');
                });
        })
            ->where('status', 'e')
            ->update(['status' => 'd']);
    }
}
