<?php

namespace App\Console\Commands;

use App\Helpers\Helper;
use App\Models\Product;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Class ProductsCommentsScores
 * @package App\Console\Commands
 */
class ProductsCommentsScores extends Command
{

    protected $signature = 'products:comments-scores';
    protected $description = 'Calculate and index products comments scores';

    public function handle()
    {
        // Set commentable_type as product for empty values
        DB::table('api_comments')
            ->whereNull('commentable_type')
            ->orWhere('commentable_type', '')
            ->update(['commentable_type' => 'product']);

        // Change zero scores to 3
        DB::table('api_comments')
            ->where('commentable_type', 'product')
            ->whereNull('parent_id')
            ->where('score', 0)
            ->update(['score' => 3]);

        // Change child comments scores to null
        DB::table('api_comments')
            ->where('commentable_type', 'product')
            ->whereNotNull('parent_id')
            ->update(['score' => null]);

        $products = Product::whereHas('comments')->get();

        $bar = $this->output->createProgressBar($products->count());

        echo "\n";
        $bar->start();

        foreach ($products as $product) {
            Helper::updateProductScores($product);
            $bar->advance();
        }

        $bar->finish();
        echo "\n\n";
    }

}
