<?php

namespace App\Console\Commands;


use App\Console\MyCommand;
use App\Helpers\Helper;
use Carbon\Carbon;
use App\Models\File;
use Exception;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;


/**
 * Class ProductImagesMakeWebp
 * @package App\Console\Commands
 */
class ProductImagesMakeWebp extends MyCommand
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'product-images:make-webp {id} {count}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Make webp from original images of products. argument: id = 0, count = 10';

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
     * @throws \Exception
     */
    private function getNewPath($file, $category): string
    {
        $info = pathinfo(storage_path($file->path));

        $date = new Carbon(Helper::toGregorian($file->fileable->created_at));
        return $category->slug . '/' .
            $date->format('Y') . '/' .
            $date->format('m') . '/' . $info['filename'];
    }

    /**
     * @param $new_path
     */
    private function makeDirectory($new_path)
    {
        $info = pathinfo($new_path);

        if (!Storage::disk('cdn')->exists($info['dirname'])) {
            Storage::disk('cdn')->makeDirectory($info['dirname']);
        }
    }


    /**
     * @return void
     * @throws Exception
     */
    public function handle(): void
    {
        $files = $this->getFiles();


        $notfound = 0;
        $success = 0;
        $error = 0;
        $error_ids = [];
        $notfound_ids = [];
        $nofileable_ids = [];
        foreach ($files as $i => $file) {
            if ($file->fileable) {

                $category = Helper::getTopParentCategory($file);

                if ($category) {
                    if ($category->slug) {
                        $new_path = $this->getNewPath($file, $category);

                        $this->makeDirectory($new_path);

                        if (Storage::disk('public')->exists($file->path)) {
                            try {

                                // .jpg -m.jpg -s.jpg -t.jpg -i.jpg
                                // .webp -m.webp -s.webp -t.webp -i.webp
                                $extensions = ['.jpg', '.webp'];
                                $prefixes = ['', '-m', '-s', '-t', '-i'];


                                // make webp
                                $im = Image::make(Storage::disk('public')->path($file->path));
                                $im->save(Storage::disk('public')->path(str_replace('.jpg', '.webp',
                                    $file->path)));


                                // make thumbnails
                                Helper::makeThumbnails('app/public/' . $file->path, File::$sizes['product']);


                                foreach ($prefixes as $prefix) {
                                    foreach ($extensions as $extension) {
                                        Helper::copyFileFromPublicToCDN($file->path, $new_path, $extension, $prefix);
                                    }
                                }

                                echo 'id = ' . $file->id . ' Success!';
                                echo "\n";
                                $success++;
                            } catch (\Exception $e) {
                                $error_ids[] = $file->id;
                                echo 'id = ' . $file->id . ' Error! (can not make image)';
                                echo "\n";
                                $error++;
                            }

                        } else {
                            $notfound_ids[] = $file->id;
                            echo 'id = ' . $file->id . ' Not Found! (source file not exists)';
                            echo "\n";
                            $notfound++;
                        }
                    } else {
                        $error_ids[] = $file->id;
                        echo "\n";
                        echo 'id = ' . $file->id . ' Error! (no category slug)';
                    }
                } else {
                    $error_ids[] = $file->id;
                    echo "\n";
                    echo 'id = ' . $file->id . ' Error! (no category)';
                }
            } else {
                $nofileable_ids[] = $file->id;
                echo "\n";
                echo 'id = ' . $file->id . ' Error! (no fileable)';
            }

        }


        $this->logResult([
            'count-all' => $files->count(),
            'count-success' => $success,
            'count-error' => $error,
            'count-not-found' => $notfound,
            'last-id' => $file ? $file->id : 0,
            'error-ids' => '[' . join(', ', $error_ids) . ']',
            'not-found_ids' => '[' . join(', ', $notfound_ids) . ']',
            'no-fileable_ids' => '[' . join(', ', $nofileable_ids) . ']',
        ]);
    }

}
