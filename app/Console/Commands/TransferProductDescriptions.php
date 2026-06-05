<?php

namespace App\Console\Commands;

use App\Console\MyCommand;
use App\Models\Product;
use App\Models\ProductDescription;

/**
 * Class TransferProductDescriptions
 * @package App\Console\Commands
 */
class TransferProductDescriptions extends MyCommand
{
    protected $signature = 'transfer:product-descriptions';
    protected $description = 'Transfer product-descriptions to new table';

    /**
     * ImportAmdCPUs constructor.
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * @return void
     */
    public function handle(): void
    {
        $s = microtime(true);

        $total = Product::where('id', '>', 96000)->
            count();

        $bar = $this->output->createProgressBar($total);
        $bar->start();

        $perPage = 100;
        $page = 0;

        $continue = true;
        while ($continue == true) {

            $products = Product::select(['id', 'description', 'pics_description'])
                ->where('id', '>', 96000)
                ->offset($page * $perPage)
                ->take($perPage)
                ->get();

            foreach ($products as $product) {
                $productDescription = ProductDescription::where('product_id', $product->id)->first();
                if (!$productDescription) {
                    ProductDescription::create([
                        'product_id' => $product->id,
                        'description' => $product->description,
                        'pics_description' => $product->pics_description,
                    ]);
                }

                $bar->advance();
            }

            if ($page * $perPage > $total)
                $continue = false;

            $page++;
        }
        $bar->finish();

        $e = microtime(true);
        echo "\n " . (int) ($e - $s) . " Seconds\n";
        echo $product->id;
    }

}
