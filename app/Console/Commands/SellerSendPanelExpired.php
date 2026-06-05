<?php

namespace App\Console\Commands;

use App\Helpers\Helper;
use App\Models\User;
use Illuminate\Console\Command;

/**
 * Class SellerSendPanelExpired
 * @package App\Console\Commands
 */
class SellerSendPanelExpired extends Command
{

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'z-seller:send-panel-expired';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send SMS to active sellers to renew membership service.';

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
        $start = microtime(true);

        $headers = ['row', 'user_id', 'seller_id', 'mobile', 'time', 'service_ids'];

        $this->line('Expired between 0 - 3 days');
        $rows = $this->notify(0, 3, 2);
        $this->table($headers, $rows);

        $this->line("\nExpired between 3 - 10 days");
        $rows = $this->notify(3, 10, 1);
        $this->table($headers, $rows);

        $end = microtime(true);
        $this->line(round($end - $start, 3) . ' seconds');
    }

    /**
     * @param $min
     * @param $max
     * @param $time
     * @return array
     * November 25, 2023
     */
    private function notify($min, $max, $time): array
    {
        $users = User::select(['id', 'mobile'])
            ->activeMobile()
            ->normal()
            ->whereHas('membershipServices', function ($query) use ($min, $max) {
                $query->daysRemain($min, $max)->notNotified();
            })
            ->whereDoesntHave('membershipServices', function ($query) use ($max) {
                $query->daysRemain($max, 9999);
            })
            ->with([
                'seller' => function ($query) {
                    $query->select(['id', 'user_id', 'store_name']);
                },
                'membershipServices' => function ($query) use ($min, $max) {
                    $query->daysRemain($min, $max)->notNotified();
                }
            ])
            ->get();

        $rows = [];
        $i = 1;
        foreach ($users as $user) {

            $service_ids = [];
            foreach ($user->membershipServices as $service) {
                $service_ids[] = $service->id;
            }
            $service_ids = join(', ', $service_ids);

            $ret = Helper::sendOTPByTemplate('ITBPanelExpired', $user->mobile, $user->id, ['token' => $max], $time);
            if (true === $ret) {
                foreach ($user->membershipServices as $service) {
                    $service->timestamps = false;
                    $service->notified = 1;
                    $service->save();
                }
            }

            $rows[] = [
                $i, $user->id, $user->seller->id, $user->mobile, $time, $service_ids
            ];

            $i++;
        }

        return $rows;
    }

}
