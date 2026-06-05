<?php

namespace App\Console\Commands;

use App\Models\MembershipService;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Console\Command;

/**
 * Class MembershipServicesStatus
 * @package App\Console\Commands
 */
class MembershipServicesStatus extends Command
{

    protected $signature = 'z-membership-services:status';
    protected $description = 'Check membership services and activate or deactivate it over time';
    private ?string $date_now = null;
    private ?string $date_end = null;


    /**
     * @return array
     */
    private function activateMembershipServices(): array
    {
        $result = [];
        $date_now = $this->date_now;
        $date_end = $this->date_end;

        $membershipServices = MembershipService::where('active', 0)
            ->where('start_at', '<=', $date_now)
            ->where('end_at', '>=', $date_end);

        foreach ($membershipServices->cursor() as $membershipService) {
            $membershipService->active = 1;
            $membershipService->save();
            $result[] = $membershipService->id;
        }

        return $result;
    }

    /**
     * @return array
     */
    private function deactivateMembershipServices(): array
    {
        $result = [];
        $date_now = $this->date_now;
        $date_end = $this->date_end;

        $membershipServices = MembershipService::where('active', 1)
            ->where(function ($query) use ($date_now, $date_end) {
                $query
                    ->where('start_at', '>', $date_now)
                    ->orWhere('end_at', '<', $date_end);
            });

        foreach ($membershipServices->cursor() as $membershipService) {
            $membershipService->active = 0;
            $membershipService->save();
            $result[] = $membershipService->id;
        }

        return $result;
    }

    /**
     * @return void
     */
    public function handle(): void
    {
        $now = Carbon::now();
        $end = clone $now;
        $end->subHours((int)Setting::get('time_overlap_for_bot_de_active', 24));
        $this->date_now = $now->format('Y-m-d H:i:s');
        $this->date_end = $end->format('Y-m-d H:i:s');

        // activate corresponding panels
        $ids = $this->activateMembershipServices();
        $this->line("Activate: ");
        $this->line(join(', ', $ids));

        // deactivate corresponding panels
        $ids = $this->deactivateMembershipServices();
        $this->line("Deactivate: ");
        $this->line(join(', ', $ids));
    }

}
