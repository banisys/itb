<?php

namespace App\Console\Commands;

use App\Models\Stop_word;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;

class ImportStopWords extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'import:stop-words';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import defaults stop words. from directory: db/defaults';


    /**
     * @return void
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public function handle(): void
    {
        $words = json_decode(file_get_contents(dirname(__File__) . '/../../../db/defaults/stop_words.json'));
        $count_words = count($words);
        $bar = $this->output->createProgressBar($count_words);
        $bar->start();
        Stop_word::truncate();
        foreach ($words as $word) {
            Stop_word::create([
                'word'=>$word,
                'type'=>"stopword"
            ]);
        }
        $bar->finish();
        echo "\n\n";
    }
}
