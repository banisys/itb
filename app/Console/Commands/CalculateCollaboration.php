<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use App\Models\Collaboration;
use Carbon\CarbonPeriod;

/**
 * Class CalculateCollaboration
 * @package App\Console\Commands
 * November 11, 2023
 */
class CalculateCollaboration extends Command
{

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'z-calculate:collaboration';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Calculate the duration of collaboration';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $start = microtime(true);

        $users = User::select(['id'])
            ->with([
                'membershipServices' => function ($query) {
                    $query->select(['user_id', 'start_at', 'end_at']);
                },
                'bannerServices' => function ($query) {
                    $query->select(['user_id', 'start_at', 'end_at']);
                },
                'itTakhfifServices' => function ($query) {
                    $query->select(['user_id', 'start_at', 'end_at']);
                },
                'sliderServices' => function ($query) {
                    $query->select(['user_id', 'start_at', 'end_at']);
                }
            ])
            ->whereHas('seller')
            ->where(function ($query) {
                $query
                    ->whereHas('membershipServices')
                    ->orWhereHas('bannerServices')
                    ->orWhereHas('itTakhfifServices')
                    ->orWhereHas('sliderServices');
            })
            ->get();

        foreach ($users as $user) {
            $membershipServiceDays = $this->fetchDaysBetweenTwoDate($user->membershipServices);
            $bannerServiceDays = $this->fetchDaysBetweenTwoDate($user->bannerServices);
            $itTakhfifServiceDays = $this->fetchDaysBetweenTwoDate($user->itTakhfifServices);
            $sliderServiceDays = $this->fetchDaysBetweenTwoDate($user->sliderServices);
            $total_services = array_merge(
                $membershipServiceDays,
                $bannerServiceDays,
                $itTakhfifServiceDays,
                $sliderServiceDays,
            );

            Collaboration::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'membership' => count($membershipServiceDays),
                    'banner' => count($bannerServiceDays),
                    'it_takhfif' => count($itTakhfifServiceDays),
                    'slider' => count($sliderServiceDays),
                    'total_service' => count($total_services)
                ]
            );
        }

        $end = microtime(true);

        $this->line('Completed in ' . ($end - $start) . ' seconds!');
    }

    /**
     * @param $services
     * @return array
     * November 11, 2023
     */
    private function fetchDaysBetweenTwoDate($services): array
    {
        $result = [];
        foreach ($services as $service) {
            $service->append(['start_at_en', 'end_at_en']);
            $period = CarbonPeriod::create($service->start_at_en, $service->end_at_en);

            foreach ($period as $date) {
                $result[$date->format('Y-m-d')] = 1;
            }
        }

        return $result;
    }
}
