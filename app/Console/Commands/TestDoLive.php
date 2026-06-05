<?php

namespace App\Console\Commands;

use App\Packages\SystemHelper\Lib\ZSystem;
use Illuminate\Console\Command;

class TestDoLive extends Command
{

    protected $signature = 'app:test-do-live';
    protected $description = 'Do a live test!';

    public function handle(): void
    {
        $files = [
            'app/Console/Commands/TestDoLive.php',
            'app/Lib/Traits/FileTrait.php', 
        ];

        $system = new ZSystem($this);
        $system->testDoLive($files, function () {
            // todo your code here
            $this->alert('OK');
        }, true);
    }

}
