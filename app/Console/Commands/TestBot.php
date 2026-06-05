<?php

namespace App\Console\Commands;

use App\Lib\CrawlerSinglePrice;
use App\Models\Bot;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

/**
 * Class TestBot
 * @package App\Console\Commands
 */
class TestBot extends Command
{

    protected $signature = 'z-test:bot';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Do a bot test!';

    /**
     * @return void
     */
    public function handle(): void
    {
        $bots = Bot::where('status', 'a')->get();

        $headers = ['id', 'selector', 'cms', 'currency', 'selector type', 'price', 'old', 'new', 'price 0', 'old 0', 'new 0'];
        $rows = [];
        foreach ($bots as $bot) {
            $ret = $this->read($bot);
            $price = $ret['price'];
            $old = $ret['old'];
            $new = $ret['new'];

            $ret = $this->read($bot, true);
            $price_0 = $ret['price'];
            $old_0 = $ret['old'];
            $new_0 = $ret['new'];

            $rows[] = [$bot->id, $bot->selector, $bot->cms, $bot->currency, $bot->selector_type, $price, $old, $new, $price_0, $old_0, $new_0];
            $this->table($headers, $rows);
        }
    }

    /**
     * @param $bot
     * @param bool $zero
     * @return array
     */
    private function read($bot, bool $zero = false)
    {
        $query = $bot->user->prices()
            ->whereNotNull('bot_url')
            ->where('bot_status', '=', 'a');

        if ($zero) {
            $query->where('amount', '=', 0);
        } else {
            $query->where('amount', '>', 0);
        }

        $new = null;
        $error = null;
        if ($price = $query->first()) {
            $data = [
                'id' => 0,
                'url' => $price->bot_url,
                'selector' => $bot->selector,
                'stock_selector' => $bot->stock_selector,
                'clean_up' => $bot->clean_up,
                'selector_type' => $bot->selector_type,
                'attr' => $bot->attr,
                'stock_selector_type' => $bot->stock_selector_type,
                'stock_attr' => $bot->stock_attr
            ];

            $crawler = new CrawlerSinglePrice();
            $ret = $crawler->run($data, true);
            if (!isset($ret['return'][0])) {
                if (isset($ret['errors'][0])) {
                    Log::error('z-test:bot: id = ' . $bot->id . ', error = ' . $ret['errors'][0]);
                }

                $error = 1;
            } else {
                $new = $ret['return'][0]['price'];
            }
        }

        return [
            'price' => $price ? $price->id : 'N/A',
            'old' => $price ? number_format($price->amount) : 'N/A',
            'new' => $price ? ($new !== null ? number_format($new) : 'N/A') : 'N/A',
            'error' => $error,
        ];
    }

}
