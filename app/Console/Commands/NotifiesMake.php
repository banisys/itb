<?php

namespace App\Console\Commands;

use App\Helpers\Helper;
use App\Models\Notify;
use App\Models\Task;
use Carbon\Carbon;
use Illuminate\Console\Command;
class NotifiesMake extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'notifies:make';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'check all notifiable tables and make notifies if needed';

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
        $now = Carbon::now();
        $now->addSeconds(30);

        $now = Helper::toJalali($now->format('Y-m-d H:i:s'), '-');

        //echo $now; exit;

        $tasks = Task::where('dodate', '<=', $now)
            ->where('notify', 0)
            ->where('status', 'c')
            ->take(100)
            ->get();

        foreach ($tasks as $i => $task) {
            $user_id = $task->storeRelation->admin_id;

            Notify::create([
                'user_id' => $user_id,
                'notifiable_type' => 'task',
                'notifiable_id' => $task->id,
            ]);

            $task->notify = true;
            $task->save();
        }
    }

}
