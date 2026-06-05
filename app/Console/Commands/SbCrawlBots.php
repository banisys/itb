<?php

namespace App\Console\Commands;

use App\Console\MyCommand;
use App\Jobs\ProcessSbBotsCrawl;
use App\Jobs\ProcessSbProductsSelect;
use App\Lib\CrawlerSbBot;
use App\Models\PackExt;
use App\Models\SbBot;
use Illuminate\Support\Facades\DB;

/**
 * Class SbCrawlBots
 * @package App\Console\Commands
 */
class SbCrawlBots extends MyCommand
{

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'z-sb:crawl-bots {--ID}';


    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Make a job to crawl all waiting sb sites. If use with --ID then force an sb-bot with that id to start crawling';


    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    private function checkEnableOrDisableBots()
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

    private function query()
    {
        // Get a list of all bots that waiting to crawl and start crawling
        return SbBot::select(['id', 'user_id', 'state', 'crawl_per_page', 'crawl_current_page', 'total',
            'crawl_last_status', 'crawl_last_message', 'crawl_last_date', 'json_options', 'display_buffer'])
            ->with([
                'user' => function ($query) {
                    $query->select(['id']);
                },
                'user.seller' => function ($query) {
                    $query->select(['id', 'user_id', 'website']);
                },
                'user.bot' => function ($query) {
                    $query->select(['id', 'user_id', 'currency']);
                }
            ])
            ->where('processing', 0)
            ->where('status', 'e')
            ->where('state', 'c')
            ->where('crawler_type',SbBot::CRAWLED_BY_WORDPRESS)
            ->where(function ($query) {
                $query
                    ->whereNull('crawl_last_message')
                    ->orWhere('crawl_last_message', '');
            });
    }

    private function forceQuery()
    {
        // Get a list of all bots that waiting to crawl and start crawling

        return SbBot::select(['id', 'user_id', 'state', 'status', 'crawl_per_page', 'crawl_current_page', 'total',
            'crawl_last_status', 'crawl_last_message', 'crawl_last_date', 'json_options', 'display_buffer'])
            ->with([
                'user' => function ($query) {
                    $query->select(['id']);
                },
                'user.seller' => function ($query) {
                    $query->select(['id', 'user_id', 'website', 'store_name']);
                },
                'user.bot' => function ($query) {
                    $query->select(['id', 'user_id', 'currency']);
                }
            ])
            ->where('status', 'e');
    }

    /**
     *
     */
    public function handle()
    {
        if ($this->option('ID')) {
            $id = (int)$this->ask('Enter sb-bot id?');
            $sbBot = $this->forceQuery()->where('id', $id)->first();
            if ($sbBot) {
                echo
                    'store_id: ' . $sbBot->user->seller->id . "\n" .
                    'store_name: ' . $sbBot->user->seller->store_name . "\n" .
                    'website: ' . $sbBot->user->seller->website . "\n" .
                    'bot_status: ' . $sbBot->status . "\n" .
                    'bot_state: ' . $sbBot->state . "\n" .
                    'bot_crawl_per_page: ' . $sbBot->crawl_per_page . "\n" .
                    'bot_crawl_current_page: ' . $sbBot->crawl_current_page . "\n".
                    'bot_json_options: ' . $sbBot->json_options . "\n".
                    'bot_display_buffer: ' . $sbBot->display_buffer . "\n";
                $crawlerSbBot = new CrawlerSbBot([$sbBot]);
                $crawlerSbBot->crawlSite(true);
            } else {
                echo 'Not found! or not in crawling mode!';
            }
        } else {
            // Check enabled or disabled
            $this->checkEnableOrDisableBots();

            $list = $this->query()->orderBy('crawl_last_date', 'asc')->get();
            $pack = new PackExt($list, 'user_id', 200, 10);

            foreach ($pack->chunks as $i => $chunk) {
                ProcessSbBotsCrawl::dispatch($chunk)
                    ->onQueue('sb-bot')
                    ->delay(now()->addSeconds(30));

                unset($pack->chunks[$i]);
            }

            $this->query()->update([
                'processing' => 1,
                'updated_at' => DB::raw('updated_at'),
            ]);


            // Change state of bots with no pending product to 's'
            $sbBots = SbBot::where('state', 'r')
                ->whereDoesntHave('user.sbProducts', function ($query) {
                    $query
                        ->where('status', 'p');
                })
                ->get();

            foreach ($sbBots as $sbBot) {
                $sbBot->state = 's';
                $sbBot->save();

                ProcessSbProductsSelect::dispatchAfterResponse($sbBot->user_id);
            }

        }
    }


}
