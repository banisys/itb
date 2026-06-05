<?php

namespace App\Console\Commands;

use App\Console\MyCommand;
use App\Helpers\Helper;
use Carbon\Carbon;
use App\Models\File;
use Exception;


/**
 * Class ProductImagesUpdatePath
 * @package App\Console\Commands
 */
class ProductImagesUpdatePath extends MyCommand
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'product-images:update-path {id} {count}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update path of product images to new path: category-slug/year/month/image. argument: id = 0, count = 10';

    protected $disabled = true;

    /**
     * @return mixed
     */
    private function getFiles(): mixed
    {
        $id = (int)$this->argument('id');
        $count = (int)$this->argument('count');

        return File::where('fileable_type', 'product')
            ->where('id', '>=', $id)
            ->orderBy('id', 'asc')
            ->take($count)
            ->get();
    }

    /**
     * @param $file
     * @param $category
     * @return string
     * @throws Exception
     */
    private function getNewPath($file, $category): string
    {
        $info = pathinfo(storage_path($file->path));

        $date = new Carbon(Helper::toGregorian($file->fileable->created_at));
        $path = $category->slug . '/' .
            $date->format('Y') . '/' .
            $date->format('m') . '/' . $info['filename'];

        return $path . '.jpg';
    }


    /**
     * @return void
     * @throws Exception
     */
    public function handle(): void
    {
        /**
         *  product-images:make-webp?
         *  ui changed?
         *  new products changed?
         */

        $files = $this->getFiles();

        foreach ($files as $i => $file) {
            if ($file->fileable) {

                $category = Helper::getTopParentCategory($file);

                if ($category) {
                    $file->path = 'https://images.itbazar.com/' . $this->getNewPath($file, $category);
                    $file->save();

                    echo "\n";
                    echo 'id = ' . $file->id . ' Success!';
                } else {
                    echo "\n";
                    echo 'id = ' . $file->id . ' Error! (no category)';
                }
            } else {
                echo "\n";
                echo 'id = ' . $file->id . ' Error! (no fileable)';
            }
        }
    }


}
