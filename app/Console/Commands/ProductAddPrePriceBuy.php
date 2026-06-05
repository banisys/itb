<?php

namespace App\Console\Commands;

use App\Models\Product;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Class ProductAddPrePriceBuy
 * @package App\Console\Commands
 */
class ProductAddPrePriceBuy extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'z-product:add-pre-price-buy';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Add pre price buy to products page title';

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
     * Execute the console command.
     *
     * @return void
     */
    public function handle(): void
    {
        $query = DB::table('api_products')
            ->select(['id', 'name', 'title', 'page_title']);
        $list = $query->cursor();
        $bar1 = $this->output->createProgressBar($query->count());
        $bar1->start();
        $count = 0;
        foreach ($list as $row) {
            if ($row->page_title === $row->name || $row->page_title === 'قیمت ' . $row->name || $row->page_title === 'خرید ' . $row->name) {
                $count++;
                try {
                    Product::whereId($row->id)->update(['page_title' => 'قیمت و خرید ' . $row->name]);
                } catch (\Exception $e) {
                    echo 'updated until id: ' . $row->id;
                }
            }
            $bar1->advance();
        }
        $bar1->finish();
        echo "\r\n";
        echo "count row updated: " . $count;
    }

}
