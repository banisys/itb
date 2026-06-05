<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class DatabaseTables extends Command
{

    /**
     * @var string
     */
    protected $signature = 'app:database-tables {connection}';

    /**
     * @var string
     */
    protected $description = 'Get all tables of a connection';

    public function handle(): void
    {
        $connection = $this->argument('connection');

        try {
            $result = DB::connection($connection)->select('SHOW TABLES;');
            echo json_encode($result);
        } catch (\Exception $e) {
            $this->error($e->getMessage());
        }
    }

}


