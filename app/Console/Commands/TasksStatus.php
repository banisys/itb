<?php

namespace App\Console\Commands;

use App\Helpers\Helper;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class TasksStatus extends Command
{

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tasks:status';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'check tasks statuses and set past for tasks older then today';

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
        $now = now();
        $now = Helper::toJalali($now->format('Y-m-d')) . ' 00:00:00';
        $now = str_replace('/', '-', $now);

        DB::table('api_tasks')
            ->where('dodate', '<', $now)
            ->where('status', 'c')
            ->update(['status' => 'p']);

        DB::table('api_tasks')
            ->where('dodate', '>', $now)
            ->where('status', 'p')
            ->update(['status' => 'c']);

        /*DB::table('api_tasks')
            ->where('dodate', '>=', $now)
            //->where('status', 'c')
            ->update(['status' => 'p']);*/
    }

}
