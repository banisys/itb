<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Config;

class ConfigAll extends Command
{

    /**
     * @var string
     */
    protected $signature = 'app:config-all';

    /**
     * @var string
     */
    protected $description = 'Get all configuration params';

    public function handle(): void
    {
        $result = Config::all();
        echo json_encode($result);
    }

}



