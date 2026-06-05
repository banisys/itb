<?php

namespace App\Console\Commands;

use App\Helpers\Helper;
use App\Models\Price;
use App\Models\Seller;
use App\Models\User;
use App\Models\Vacation;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Morilog\Jalali\Jalalian;

/**
 * Class SellerSendPleaseUpdatePrices
 * @package App\Console\Commands
 */
class SellerSendPleaseUpdatePrices extends Command
{

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'z-seller:send-please-update-prices';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send SMS to active no-robot sellers about updating their prices.';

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
        if (!Helper::isVacation()) {
            $start = microtime(true);

            $date1 = now()->subDays(15)->format('Y-m-d H:i:s');
            $date2 = now()->subDays(7)->format('Y-m-d H:i:s');
            $users = User::select(['id', 'mobile'])->where('active_mobile', 1)
                ->where('auth_status', 'n')
                ->whereHas('activeMembershipServices')
                ->whereDoesntHave('bot', function ($query) {
                    $query
                        ->where('active', 1)
                        ->where('status', 'a');
                })
                ->whereDoesntHave('prices', function ($query) use ($date1) {
                    $query
                        ->where('status', 'p')
                        ->where('updated_at', '>=', $date1);
                })
                ->whereDoesntHave('smsLogs', function ($query) use ($date2) {
                    $query
                        ->fromOwnDb()
                        ->where('template', 'ITBPleaseUpdatePrices')
                        ->where('created_at', '>=', $date2);
                })
                ->with('seller', function ($query) {
                    $query->select(['id', 'user_id', 'store_name']);
                })
                ->get();

            foreach ($users as $user) {
                Helper::sendOTPByTemplate('ITBPleaseUpdatePrices', $user->mobile, $user->id, ['token' => '15']);

                $this->line($user->id . ': ' . $user->mobile);
            }

            $end = microtime(true);
            $this->line(round($end - $start, 3) . ' seconds');
        } else {
            $this->line('<fg=red>Today ' . now()->format('f, d Y') . ' is not a working day. It is HOLIDAY!</>');
        }
    }
}
