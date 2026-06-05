<?php

namespace App\Console\Commands;

use App\Models\Product;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ResetClicksPerDate extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'z-clicks:reset-clicks-per-date';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $count = Product::where('status', 'p')->count();
        $bar = $this->output->createProgressBar($count);
        $bar->setMaxSteps($count/1000);
        $bar->setFormat(' %current%/%max% [%bar%] %percent:3s%% %elapsed:s%');
        Product::where('status', 'p')
            ->chunk(1000, function ($products) use ($bar) {
                $bar->advance();
                foreach ($products as $product) {
                    $clickCount = $product->clicks()
                        ->where('updated_at', '>=', now()->subMonth())
                        ->count();
                    if ($clickCount) {
                        $product->update(['clicks_per_date' => $clickCount]);
                    }
                }
            });
        $bar->finish();
        echo "\n\n".'finished';
    }
}
