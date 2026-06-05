<?php

namespace App\Console\Commands;

use App\Jobs\PythonBotCrawler;
use App\Models\PythonBot;
use App\Models\SbBot;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;

/**
 * Class PythonBotCrawlHomePages
 * @package App\Console\Commands
 */
class PythonBotCrawlHomePages extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'z-python-bot:crawl-home-pages {bot?} {force?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Crawl home page of sellers websites';

    /**
     * Execute the console command.
     *
     * @return void
     */
    public function handle(): void
    {
        $id = $this->argument('bot');
        $force = $this->argument('force');
        $bots = PythonBot::select(['id', 'user_id'])
            ->where(function ($query) use ($id) {
                if ($id) {
                    $query->where('id', $id);
                }
            })
            ->where(function ($query) use ($force) {
                if (!$force) {
                    $query->whereIn('check_bot_status', ['p', 'r'])
                        ->where('active', 1)
                        ->where('status', 'a')
                        ->where('attempts', '<=', 3)
                        ->where('processing', 0);
                }
            })
            ->orderBy('attempts', 'asc')
            ->orderBy('updated_at', 'asc')
            ->take(10)
            ->get();

        // create sbBots if not exists
        $this->createSbBots($bots);

        $bots = $bots->pluck('id');

        $i = 1;
        $totalQueue = 5;
        foreach ($bots->chunk(5) as $j => $items) {
            //            $pythonCrawler = new PythonCrawler();
            //            $pythonCrawler->setSiteLinksByPython($items);
            PythonBotCrawler::dispatch($items->toArray(), 'home-page')
                ->onQueue('python-bot-home-page-' . $i)
                ->delay(now()->addSeconds(30 * $j));
            if ($i < $totalQueue) {
                $i++;
            } else {
                $i = 1;
            }
            PythonBot::whereIn('id', $items->toArray())->update([
                'processing' => 1,
                'updated_at' => DB::raw('updated_at'),
            ]);
        }
    }

    private function createSbBots($pythonBots)
    {
        foreach ($pythonBots as $pythonBot) {
            if (!SbBot::where('user_id', $pythonBot->user_id)->count()) {
                SbBot::create([
                    'user_id' => $pythonBot->user_id,
                    'max_product_changes_count' => $pythonBot->user->activeMembershipService?->prices_count + 500,
                    'product_changes_count' => 0,
                    'status' => 'd',
                    'state' => 's',
                    'crawl_per_page' => 0,
                    'crawl_current_page' => 0,
                    'total' => 0,
                    'crawl_last_status' => null,
                    'crawl_last_message' => null,
                    'crawl_last_date' => null,
                    'processing' => 0,
                    'plugin_version' => null,
                    'json_options' => 0,
                    'display_buffer' => 0,
                ]);
            }
        }
    }

}
