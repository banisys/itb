<?php

namespace App\Console\Commands;

use App\Models\Price;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\App;

class UpdatePrices extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'update:prices';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Updating the prices based on the latest price update';
    protected int $updated_count = 0;


    public function handle()
    {
        if (App::isLocal()) {
            $prices = Price::where('status', 'p')->
            where('amount', '>', 0);
            //<===========================
            $count = $prices->count();
            $bar = $this->output->createProgressBar($count);
            $bar->setMaxSteps($count);
            $bar->setFormat(' %current%/%max% [%bar%] %percent:3s%% %elapsed:s%');
            $bar->start();
            //<===========================
            $last_price_updated_at = Price::latest()->first()->updated_at;
            $now = Carbon::now();
            $interval = $now->diff($last_price_updated_at);
            $prices->
            chunk(10000, function ($prices) use ($bar, $interval, $now) {
                $days = $interval->days;
                foreach ($prices as $price) {
                    $price->updated_at = $price->updated_at->addDays($days);
                    $price->timestamps = false;
                    $price->save();
                    $this->updated_count += 1;
                    $bar->advance();
                }
            });
            $bar->finish();
            echo "\n\n" . 'updated count:' . $this->updated_count;
        }
    }
}
