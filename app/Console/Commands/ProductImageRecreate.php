<?php

namespace App\Console\Commands;

use App\Helpers\Helper;
use App\Models\File;
use App\Models\Product;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

/**
 * Class TestDo
 * @package App\Console\Commands
 */
class ProductImageRecreate extends Command
{

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'z-product-image:recreate {start} {end}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Recreate product image';


    /**
     * @return void
     *
     * hadi
     * May 05, 2024
     * 10:53
     */
    public function handle()
    {
        $start = (int)$this->argument('start');
        $end = (int)$this->argument('end');
        if ($start && $end) {
            ini_set('memory_limit', '1024M');
            $this->line("Starting product image recreate from {$start} to {$end} ...");
            $success = [];
            $error = [];
            $products = Product::select(['id', 'category_id', 'brand_id', 'name', 'title', 'status', 'created_at',
                'updated_at'])
                ->whereBetween('id', [$start, $end])
                //->orderBy('id', 'desc')
                ->get();
            foreach ($products as $product) {
                if ($files = $product->images) {
                    foreach ($files as $file) {
                        $fileName = $file->path;

                        if (Storage::exists('public/' . $fileName)) {
                            Helper::makeThumbnails('app/public/' . $fileName, File::$sizes['product']);
                            Helper::copyFileFromPublicToCDN($file, false);

                            $this->line('Success: ' . $product->id);

                            if (isset($success[$product->id])) {
                                $success[$product->id]++;
                            } else {
                                $success[$product->id] = 1;
                            }
                        } else {
                            $this->line('Error: file-error ' . $product->id);

                            if (isset($error[$product->id])) {
                                $error[$product->id] = $error[$product->id] . '|file-error';
                            } else {
                                $error[$product->id] = 'file-error';
                            }
                        }
                    }
                } else {
                    $this->line('Error: no-files ' . $product->id);

                    if (isset($error[$product->id])) {
                        $error[$product->id] = $error[$product->id] . '|no-files';
                    } else {
                        $error[$product->id] = 'no-files';
                    }
                }
            }

            $this->line("Success:");
            print_r($success);

            $this->line("Error:");
            print_r($error);
        }
    }

}
