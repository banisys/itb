<?php

namespace App\Console\Commands;

use App\Packages\SystemHelper\Lib\ZSystem;
use Illuminate\Console\Command;

class DatabaseSyncLocal extends Command
{

    /**
     * @var string
     */
    protected $signature = 'app:database-sync-local';

    /**
     * @var string
     */
    protected $description = 'Sync local database with production';

    public function handle(): void
    {
        $system = new ZSystem($this);
        $system->databaseSyncLocal();
    }

}



