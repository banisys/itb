<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class TempDirEmpty extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'z-tempdir:empty';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check files older than 24h in temp directory and remove them';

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
        // Empty sb-products temp files
        $path = 'public/temp/sb-products';
        $dirs = Storage::disk('local')->directories($path);

        foreach ($dirs as $dir) {
            $files = Storage::disk('local')->files($dir);

            if (count($files) > 1) {
                $id = basename($dir);
                $record = DB::table('api_sb_products')
                    ->select(['id', 'thumbnail_filename'])
                    ->where('id', $id)
                    ->first();

                if ($record) {
                    foreach ($files as $file) {
                        $filename = basename($file);
                        if ($filename !== $record->thumbnail_filename) {
                            Storage::delete($file);
                        }
                    }
                } else {
                    Storage::deleteDirectory($dir);
                }
            }
        }
    }

}
