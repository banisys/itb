<?php

namespace App\Console\Commands;

use App\Jobs\ProcessPricesCrawl;
use App\Models\PackExt;
use App\Models\Price;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Class PricesCrawl
 * @package App\Console\Commands
 */
class PricesCrawl extends Command
{

    protected $signature = 'z-prices:crawl';
    protected $description = 'crawl seller prices';

    /**
     * PricesCrawl constructor.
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
        $date->subMinutes((integer) Setting::get('bot.period', 360));
        $date = $date->format('Y-m-d H:i:s');

        return Price::select('id', 'user_id', 'bot_url', 'updated_at', 'product_id')
            ->where('attempts', '<=', 2)
            ->where('status', 'p')
            ->where('bot_status', 'a')
            ->where('processing', 0)
            ->where('updated_at', '<=', $date)
            ->whereHas('user.bot', function ($query) {
                $query
                    ->where('status', 'a')
                    ->where('active', 1);
            })
            ->orderBy('updated_at', 'asc')
            ->take(500);
    }

    /**
     * @return void
     */
    public function handle(): void
    {
        if ('1' == Setting::get('bot.status', 0)) {
            $list = $this->getQuery()
                ->orderBy('attempts', 'asc')
                ->get();

            $pack = new PackExt($list, 'user_id', 200, 5);

            foreach ($pack->chunks as $i => $chunk) {
                $ids = [];
                foreach ($chunk as $ch){
                    $ids[] = $ch->id;
                }
                ProcessPricesCrawl::dispatch($ids)
                    ->onQueue('price-n')
                    ->delay(now()->addSeconds(30));

                unset($pack->chunks[$i]);
            }

            $this->getQuery()->update([
                'processing' => 1,
                'updated_at' => DB::raw('updated_at'),
            ]);
        }
    }

}

