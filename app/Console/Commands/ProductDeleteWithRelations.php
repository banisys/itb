<?php

namespace App\Console\Commands;

use App\Models\Product;
use Illuminate\Console\Command;

class ProductDeleteWithRelations extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'z-product:delete-with-relations';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Delete a product with all database relations';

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
     * @return void
     */
    public function handle(): void
    {
        $product_id = (int)$this->ask('Enter product id?');
        $product = Product::find($product_id);

        if ($product) {
            $this->line('product id: ' . $product->id);
            $this->line('product name: ' . $product->name);
            $this->line('product title: ' . $product->title);

            if ('DELETE' === $this->ask('Enter DELETE to remove this product with all relations.')) {
                Product::deleteWithRelations($product_id);
                $this->line('<fg=green>Successfully deleted.</>');
            } else {
                $this->line('<fg=red>Not deleted!</>');
            }
        } else {
            $this->line('<fg=red>Product not found!</>');
        }
    }

}
