<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;

class ImportViolationsCauses extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'import:violations-causes';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import defaults causes causes. from directory: db/defaults';


    /**
     * @return void
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public function handle(): void
    {
        $prefix = config()->get('database.connections.mysql.prefix');
        $input = null;;
        while (!in_array($input, ['R', 'A'])) {
            $input = $this->ask('Select options: (A: Append, R: Refresh)');
        }
        $words = json_decode(file_get_contents(dirname(__File__) . '/../../../db/defaults/violations_causes.json'));
        $count_words = count($words);
        $bar = $this->output->createProgressBar($count_words);
        $bar->start();
        if ($input === 'R') {
            DB::unprepared("TRUNCATE TABLE  " . $prefix . "api_violations_causes;");
        }
        foreach ($words as $word) {
            DB::unprepared("INSERT INTO " . $prefix . "api_violations_causes
            (name, value) VALUES (" . '"' . $word->name . '"' . "," . '"' . $word->value . '"' . ") ON DUPLICATE KEY UPDATE name = " . '"' . $word->name . '"' . ", value = " . '"' . $word->value . '"' . ";");
        }
        $bar->finish();
        echo "\n\n";
    }
}
