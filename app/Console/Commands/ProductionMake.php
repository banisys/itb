<?php

namespace App\Console\Commands;

use App\Packages\SystemHelper\Lib\ZSystem;
use Illuminate\Console\Command;

class ProductionMake extends Command
{

    /**
     * @var string
     */
    protected $signature = 'app:production-make';

    /**
     * @var string
     */
    protected $description = 'Create a backup and update production server with the latest version.';

    public function handle(): void
    {
        $system = new ZSystem($this);
        $system->initProduction();
        $system->productionMake();
    }

}