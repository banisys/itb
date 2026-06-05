<?php

namespace App\Console\Commands;

use App\Models\SbProduct;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\Process\Process;

/**
 * Class SbCrawlProductsFixThumbnailsPath
 * @package App\Console\Commands
 */
class SbCrawlProductsFixThumbnailsPath extends Command
{

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'z-sb-crawl-products:fix-thumbnails-path';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fix thumbnails path of sb-products';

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
    private function prepare()
    {
        $commands = [
            'SBPATH="'. storage_path('app/public/temp') .'"',
            'cd $SBPATH',
            'mv sb-products sb-products.old',
            'mkdir -p sb-products',
        ];

        $commands = join(' && ', $commands);
        $process = Process::fromShellCommandline($commands, null, null, null, 300);
        $process->run();

        echo $process->getOutput();
    }

    /**
     * @return void
     */
    private function doit(): void
    {
        $dirs = Storage::disk('public')->directories('temp/sb-products.old');

        foreach ($dirs as $dir) {
            $id = basename($dir);
            $sbProduct = SbProduct::find($id);
            if ($sbProduct) {
                Storage::disk('public')->makeDirectory('temp/sb-products/' . $sbProduct->user_id);
                $files = Storage::disk('public')->files('temp/sb-products.old/' . $sbProduct->id);

                foreach ($files as $file) {
                    $filename = basename($file);
                    if (!Storage::disk('public')->exists('temp/sb-products/' . $sbProduct->user_id . '/' . $filename)) {
                        Storage::disk('public')->move($file, 'temp/sb-products/' . $sbProduct->user_id . '/' . $filename);
                    }
                }

                Storage::disk('public')->deleteDirectory('temp/sb-products.old/' . $sbProduct->id);
            }
        }
    }

    /**
     * @return void
     */
    public function handle(): void
    {

    }


}
