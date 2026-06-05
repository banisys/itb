<?php

namespace App\Console\Commands;


use App\Console\MyCommand;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

/**
 * Class ProductImagesReorder
 * @package App\Console\Commands
 */
class ProductImagesReorder extends MyCommand
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'product-images:reorder {id} {count}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Reorder images of products.';

    protected $disabled = true;

    /**
     * @return void
     */
    public function handle(): void
    {
        $id = (int)$this->argument('id');
        $count = (int)$this->argument('count');

        $products = Product::orderBy('id', 'asc')
            ->where('id', '>=', $id)
            ->take($count)
            ->get();

        $product_ids = [];
        foreach ($products as $i => $product) {
            $temp = DB::table('api_files')
                ->select(DB::raw('(select SUM(ordering)) AS sum'))
                ->where('fileable_type', 'product')
                ->where('fileable_id', $product->id)
                ->first();


            if (!$temp->sum) {
                $images = $product->images()->orderBy('id', 'asc')->get();

                foreach ($images as $j => $image) {
                    $image->ordering = $j;
                    $image->timestamps = false;
                    $image->save();
                }

                echo 'product_ids = ' . $product->id . ' success!';
                echo "\n";
                $product_ids[] = $product->id;
            }
        }

        echo "\n";
        echo 'product_ids = [' . join(',', $product_ids) . ']';
        echo "\n";
    }


}
