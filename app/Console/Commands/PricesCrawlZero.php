<?php

namespace App\Console\Commands;

use App\Jobs\ProcessPricesCrawl;
use App\Models\PackExt;
use App\Models\Price;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class PricesCrawlZero extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'z-prices:crawlzero';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'crawl seller zero prices';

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
     * @return mixed
     */
    private function getQuery(): mixed
    {
        $date = Carbon::now();
        $date->subSeconds(((integer) Setting::get('bot.period', 360)) * 60);

        return Price::select('id', 'user_id', 'bot_url', 'updated_at', 'product_id')
            ->where('attempts', '<=', 2)
            ->where('status', 'u')
            ->where('amount', 0)
            ->where('bot_status', 'a')
            //->whereNotNull('bot_url')
            //->where('bot_url', '<>', '')
            ->where('updated_at', '<=', $date)
            ->where('processing', 0)
            ->whereHas('user.bot', function ($query) {
                $query
                    ->where('status', 'a')
                    ->where('active', 1);
                //->whereNotNull('selector');
            })
            ->whereHas('user.membershipService', function ($query) {
                $query->where('active', 1);
            })
            ->take(500);
    }

    /**
     * @return true
     */
    public function handle(): bool
    {
        if (Setting::get('bot.status', 0) == '1') {
            $list = $this->getQuery()
                //->orderBy('attempts', 'asc')
                ->get();

            $pack = new PackExt($list, 'user_id', 200, 5);

            foreach ($pack->chunks as $i => $chunk) {
                $ids = [];
                foreach ($chunk as $ch){
                    $ids[] = $ch->id;
                }
                ProcessPricesCrawl::dispatch($ids)
                    ->onQueue('price-z')
                    ->delay(now()->addSeconds(30));

                unset($pack->chunks[$i]);
            }

            $this->getQuery()->update([
                'processing' => 1,
                'updated_at' => DB::raw('updated_at'),
            ]);
        }

        return true;
    }

}
