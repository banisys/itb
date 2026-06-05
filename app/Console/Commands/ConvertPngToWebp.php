<?php

namespace App\Console\Commands;


use App\Console\MyCommand;
use Intervention\Image\Facades\Image;


/**
 * Class ProductImagesCheckErrors
 * @package App\Console\Commands
 */
class ConvertPngToWebp extends MyCommand
{

    protected $signature = 'z-convert:png2webp {src} {dst}';

    protected $description = 'Convert png images from source directory to webp images into destination directory.';

    protected $disabled = false;


    /**
     * @return void
     */
    public function handle(): void
    {
        $src = $this->argument('src');
        $dst = $this->argument('dst');

        $count = $count_success = $count_error = 0;
        $errors = [];

        $files = scandir($src);

        foreach ($files as $file) {
            $info = pathinfo($file);

            if (isset($info['extension']) && $info['extension'] === 'png') {
                $count++;
                try {
                    $im = Image::make($src . '/' . $file);
                    $im->save($dst . '/' . $info['filename'] . '.webp');
                    $count_success++;
                } catch (\Exception $e) {
                    $count_error++;
                    $errors[] = $file;
                }

            }
        }

        $this->logResult([
            'count-all' => $count,
            'count-success' => $count_success,
            'count-error' => $count_error,
            'errors' => '[' . join(', ', $errors) . ']',
        ]);
    }


}
