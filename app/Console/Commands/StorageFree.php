<?php

namespace App\Console\Commands;

use App\Mail\VerifyEmail;
use App\Models\File;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class StorageFree extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'z-storage:free';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = "Delete thumbnails images on public disk (laravel directory)";

    public function handle()
    {
        $s = microtime(true);
        $sizes = array_merge(File::$sizes['product'], ['o' => [0, 0]]);
        $extensions = ['jpg', 'webp', 'jpeg'];

        //$headers = ['name', 'prefix', 'public_exist', 'public_size', 'cdn_exist', 'cdn_size'];
        $headers = ['file_id', 'product_id'];

        File::where('fileable_type', 'product')
            ->where('id', '>', 95383)
            ->orderBy('id', 'asc')
            ->chunk(100, function ($chunk)
        use ($sizes, $extensions, $headers, $s) {
            $rows = [];
            foreach ($chunk as $file) {
                $path = $file->path;
                $info = pathinfo($path);
                foreach ($sizes as $prefix => $size) {
                    foreach ($extensions as $extension) {
                        $p = $info['dirname'] . '/' . $info['filename'] . ($prefix === 'o' ? '' : '-' . $prefix) .
                            '.' . $extension;

                        try {
                            $public_exist = (int)Storage::disk('public')->exists($p);
                            $cdn_exist = (int)Storage::disk('cdn')->exists($p);
                            $public_size = $public_exist ? Storage::disk('public')->size($p) : 0;
                            $cdn_size = $cdn_exist ? Storage::disk('cdn')->size($p) : 0;
                        } catch (\Exception $e) {
                            $public_exist = 0;
                            $cdn_exist = 0;
                            $public_size = 0;
                            $cdn_size = 0;
                        }

                        /*$rows[] = [
                            'name' => $p,
                            'prefix' => $prefix,
                            'public_exist' => $public_exist,
                            'public_size' => number_format($public_size),
                            'cdn_exist' => $cdn_exist,
                            'cdn_size' => number_format($cdn_size),
                        ];*/

                        if ($public_exist && $cdn_exist && $cdn_size) {
                            if ('o' === $prefix) {
                                if ('webp' === $extension) {
                                    Storage::disk('public')->delete($p);
                                }
                            } else {
                                Storage::disk('public')->delete($p);
                            }
                        }
                    }
                }

                $rows[] = [
                    'file_id' => $file->id,
                    'fileable_id' => $file->fileable_id,
                ];
            }
            $this->table($headers, $rows);
            $e = microtime(true);
            $this->line($e - $s);
        });
    }

}
