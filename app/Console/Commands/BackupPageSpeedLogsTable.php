<?php

namespace App\Console\Commands;

use App\Lib\Traits\ControllerAdminCrmTrait;
use App\Models\PageSpeedLog;
use App\Models\Seller;
use App\Models\User;
use App\Packages\SystemHelper\app\Helpers\ZSystemHelper;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Config;

/**
 * Class BackupPageSpeedLogsTable
 * @package App\Console\Commands
 * November 06, 2023
 */
class BackupPageSpeedLogsTable extends Command
{

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'z-backup:page-speed-logs-table';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = "Create daily backup of page_speed_logs table with csv format";


    /**
     * @return void
     */
    public function handle(): void
    {
        /*$start = microtime(true);

        $page_speed_log = new PageSpeedLog();
        $connection_config = $page_speed_log->getConnection()->getConfig();

        $db = $connection_config['database'];
        $username = $connection_config['username'];
        $password = $connection_config['password'];
        $prefix = $connection_config['prefix'];
        $table = $prefix . $page_speed_log->getTable();

        $system = new ZSystemHelper();
        $filename = $system->toCsv($db, $username, $password, $table);

        $path = base_path() . '/../public_html';

        $commands = [
            "rsync -avPz $filename $path/"
        ];

        //dd($commands);
        $process = $system->process($commands);


        $end = microtime(true);
        $this->line('Completed in ' . round($end - $start, 3) . ' Second(s)');*/
    }

}
