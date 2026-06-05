<?php

namespace App\Console\Commands;

use App\Notifications\AdminMessage;
use App\Models\Pack;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;

class ViolationsNotify extends Command
{

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'violations:notify';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send messages and sms to all sellers about violations at pricing';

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
     * Execute the console command.
     *
     */
    public function handle()
    {
        $violationsNotifyMessage = (integer) Setting::get('violations.notify.message', 0);
        $violationsNotifySms = (integer) Setting::get('violations.notify.sms', 0);

        if (!$violationsNotifyMessage && !$violationsNotifySms) {
            return;
        }

        for ($num = 1; $num <= 4; $num++) {
            $users = User::whereHas('prices.violations', function ($query) use ($num) {
                $query
                    ->where('num', $num)
                    ->where('notify', 0);
            })->get();

            if ($users->count() > 0) {
                // set notify to 1 for all violations that has been created until now
                DB::table('api_violations')
                    ->where('num', $num)
                    ->where('notify', 0)
                    ->update(['notify' => 1]);

                // send message to seller
                if ($violationsNotifyMessage) {
                    $text = Setting::get('prices.violation.' . $num);
                    $pack = new Pack($users, 'message');
                    Notification::send($pack, new AdminMessage($text));
                }

                // send sms to seller
                if ($violationsNotifySms) {
                    $text = Setting::get('prices.violation.sms');
                    $pack = new Pack($users, 'sms');
                    Notification::send($pack, new AdminMessage($text));
                }
            }
        }
    }

}
