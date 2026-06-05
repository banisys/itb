<?php

namespace App\Console\Commands;


use App\Console\MyCommand;
use App\Models\File;
use App\Helpers\Helper;
use Illuminate\Support\Facades\Storage;

class ProductImagesMakeX extends MyCommand
{

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'product-images:make-x {first_id} {last_id}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Recreate 2.0x and 1.5x images of products. Ex.: product-images:make-x 1 10';


    /**
     * @return mixed
     */
    private function getFiles(): mixed
    {
        $first_id = (int)$this->argument('first_id');
        $last_id = (int)$this->argument('last_id');


        return File::where('fileable_type', 'product')
            ->where('id', '>=', $first_id)
            ->where('id', '<=', $last_id)
            ->orderBy('id', 'asc')
            ->get();
    }

    /**
     * @return void
     */
    public function handle(): void
    {
        $files = $this->getFiles();

        $count_all = $files->count();
        $count_success = $count_error_thumbnails = $count_error_notfound = $count_error_cdn = $last_id = 0;
        $error_thumbnails_ids = $error_notfound_ids = $error_cdn_ids = [];


        foreach ($files as $i => $file) {
            $last_id = $file->id;

            if (Storage::disk('cdn')->exists($file->path) || Storage::disk('public')->exists($file->path)) {

                if (!Storage::disk('public')->exists($file->path)) {
                    // read file from cdn
                    $image_contents = Storage::disk('cdn')->get($file->path);

                    // write file to local
                    Storage::disk('public')->put($file->path, $image_contents);
                }

                if (Helper::makeThumbnails('app/public/' . $file->path, File::$sizes['product']) === true) {
                    // copy files to cdn
                    if (Helper::copyFileFromPublicToCDN($file, true) === true) {
                        echo "\n\r" . 'id = ' . $file->id . ' Success!';
                        $count_success++;
                    } else {
                        echo "\n\r" . 'id = ' . $file->id . ' error-cdn!';
                        $error_cdn_ids[] =  $file->id;
                        $count_error_cdn++;
                    }
                } else {
                    echo "\n\r" . 'id = ' . $file->id . ' error-thumbnails!';
                    $error_thumbnails_ids[] =  $file->id;
                    $count_error_thumbnails++;
                }
            } else {
                echo "\n\r" . 'id = ' . $file->id . ' error-notfound!';
                $error_notfound_ids[] =  $file->id;
                $count_error_notfound++;
            }
        }

        $this->logResult([
            'count-all' => $count_all,
            'count-success' => $count_success,
            'count-error-thumbnails' => $count_error_thumbnails,
            'count-error-notfound' => $count_error_notfound,
            'count-error-cdn' => $count_error_cdn,
            'error-thumbnails-ids' => '[' . join(', ', $error_thumbnails_ids) . ']',
            'error-notfound-ids' => '[' . join(', ', $error_notfound_ids) . ']',
            'error-cdn-ids' => '[' . join(', ', $error_cdn_ids) . ']',
            'last-id' => $last_id,
        ]);
    }

}
