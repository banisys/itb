<?php

namespace App\Console\Commands;

use App\Models\Product;
use App\Models\ProductAccessing;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Class ProductCheckAccessing
 * @package App\Console\Commands
 */
class ProductCheckAccessing extends Command
{

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'z-product:check-accessing';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check product accessing';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $days = (int) Setting::get('product_updated_delay_days', 10);
        $date = Carbon::now()->subDays($days)->format('Y-m-d H:i:s');
        ProductAccessing::where('created_at', '<', $date)->delete();
    }

}
