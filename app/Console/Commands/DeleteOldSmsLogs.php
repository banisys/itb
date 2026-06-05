<?php

namespace App\Console\Commands;

use App\Models\SmsLog;
use Carbon\Carbon;
use Illuminate\Console\Command;

/**
 * Class DeleteOldSmsLogs
 * @package App\Console\Commands
 */
class DeleteOldSmsLogs extends Command
{

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'z-delete:old-sms-logs';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Purge SMS logs older than 1 year ago.';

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
     * @return void
     */
    public function handle(): void
    {
        $date = Carbon::now()->subYears(5)->format('Y-m-d H:i:s');
        SmsLog::where('created_at','<',$date)->delete();
    }
}
