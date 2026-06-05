<?php

namespace App\Console\Commands;

use App\Helpers\Helper;
use App\Models\BannerService;
use App\Models\MembershipService;
use App\Models\SalesExpertStore;
use App\Models\StoreRelation;
use App\Models\Task;
use App\Models\Turnover;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Morilog\Jalali\Jalalian;

class SalesExpertsCalculatePerformance extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sales-experts:calculate-performance';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Calculate sales experts performance';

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
        self::calculateSalesExpertsPerformance();
    }


    /**
     * @return void
     */
    public static function calculateSalesExpertsPerformance(): void
    {

        $N = [];

        $now = Carbon::now();
        $start = Carbon::now();
        $start->subDays(30);

        $temp = Helper::toJalali($now->format('Y-m-d H:i:s'));
        $temp = explode(' ', $temp);
        $temp = explode('/', $temp[0]);
        $month = $temp[1] - 1;
        $year = $temp[0];
        if ($month === 0) {
            $month = 12;
            $year = $year - 1;
        }

        $sums = ['A' => 0, 'B' => 0, 'C' => 0, 'D' => 0, 'E' => 0, 'F' => 0, 'G' => 0, 'H' => 0];
        $factors = ['A' => 9, 'B' => 8, 'C' => 15, 'D' => 11, 'E' => 4, 'F' => 3, 'G' => 20, 'H' => 30];
        $totalRates = [];

        $calculateA = function ($userId, &$N) use ($start) {
            $result = MembershipService::leftJoin('api_sales_expert_store AS ses', 'ses.store_id', '=',
                'api_membership_services.user_id')
                ->where('ses.active', 1)
                ->where('api_membership_services.type', 'new')
                ->where('ses.sales_expert_id', $userId)
                ->where('api_membership_services.start_at', '>', $start->format('Y-m-d H:i:s'))
                ->count();

            $N[$userId]['A'] = $result;

            return $result;
        };

        $calculateB = function ($userId, &$N) use ($start) {
            $result = MembershipService::leftJoin('api_sales_expert_store AS ses', 'ses.store_id', '=', 'api_membership_services.user_id')
                ->where('ses.active', 1)
                ->where('api_membership_services.type', 'renew')
                ->where('ses.sales_expert_id', $userId)
                ->where('api_membership_services.start_at', '>', $start->format('Y-m-d H:i:s'))
                ->count();

            $N[$userId]['B'] = $result;

            return $result;
        };

        $calculateC = function ($userId, &$N) use ($start) {
            $result = BannerService::leftJoin('api_sales_expert_store AS ses', 'ses.store_id', '=', 'api_banner_services.user_id')
                ->where('ses.active', 1)
                ->where('api_banner_services.type', 'new')
                ->where('ses.sales_expert_id', $userId)
                ->where('api_banner_services.start_at', '>', $start->format('Y-m-d H:i:s'))
                ->count();

            $N[$userId]['C'] = $result;

            return $result;
        };

        $calculateD = function ($userId, &$N) use ($start) {
            $result = BannerService::leftJoin('api_sales_expert_store AS ses', 'ses.store_id', '=', 'api_banner_services.user_id')
                ->where('ses.active', 1)
                ->where('api_banner_services.type', 'renew')
                ->where('ses.sales_expert_id', $userId)
                ->where('api_banner_services.start_at', '>', $start->format('Y-m-d H:i:s'))
                ->count();

            $N[$userId]['D'] = $result;

            return $result;
        };

        $calculateE = function ($userId, &$N) use ($start) {
            return StoreRelation::where('admin_id', $userId)
                ->where('created_at', '>', $start)
                ->count();
        };

        $calculateF = function ($userId, &$N) use ($start) {
            //return 1;
            return Task::leftJoin('api_store_relations AS sr', 'sr.task_id', '=', 'api_tasks.id')
                ->where('api_tasks.created_at', '>', $start)
                ->where('sr.admin_id', $userId)
                ->count();
        };

        $calculateG = function ($userId, &$N) use ($year, $month) {
            $turnover = Turnover::where('expert_id', $userId)
                ->where('year', $year)
                ->where('month', $month)
                ->first();

            if (!$turnover) {
                return 0;
            }

            $Js = new Jalalian($year, $month, 1);
            $monthLength = $Js->getMonthDays();
            $s = Helper::toGregorian($Js->format('Y-m-d H:i:s'));
            $Je = $Js->addDays($monthLength);
            $e = Helper::toGregorian($Je->format('Y-m-d H:i:s'));


            $membershipServices = MembershipService::leftJoin('api_sales_expert_store AS ses', 'ses.store_id', '=', 'api_membership_services.user_id')
                ->where('ses.active', 1)
                ->where('ses.sales_expert_id', $userId)
                ->whereBetween('api_membership_services.start_at', [$s, $e])
                ->get();


            $x = 0;
            foreach ($membershipServices as $i => $membershipService) {
                $x = $x + $membershipService->amount;
            }

            $bannerServices = BannerService::leftJoin('api_sales_expert_store AS ses', 'ses.store_id', '=', 'api_banner_services.user_id')
                ->where('ses.active', 1)
                ->where('ses.sales_expert_id', $userId)
                ->whereBetween('api_banner_services.start_at', [$s, $e])
                ->get();

            foreach ($bannerServices as $i => $bannerService) {
                $x = $x + $bannerService->amount;
            }

            return $x / $turnover->target;
        };

        $calculateH = function ($userId, &$N) use ($start) {
            $x = 0;
            foreach ($N[$userId] as $index => $val) {
                $x = $x + $val;
            }

            $y = SalesExpertStore::where('sales_expert_id', $userId)
                ->where('active', 1)
                ->where('created_at', '>', $start->format('Y-m-d H:i:s'))
                ->count();

            if ($y === 0) {
                return 0;
            }

            return $x / $y;
        };

        $salesExperts = User::whereHas('role', function ($query) {
            $query->where('is_sales_expert', 1);
        })
            ->where('active', 1)
            ->get();

        foreach ($salesExperts as $i => $salesExpert) {
            foreach ($sums as $index => $sum) {
                $f = 'calculate' . $index;
                $totalRates[$salesExpert->id][$index] = $$f($salesExpert->id, $N);
                $sums[$index] += $totalRates[$salesExpert->id][$index];
            }
        }


        foreach ($totalRates as $userId => $rates) {
            foreach ($rates as $index => $rate) {
                if ($sums[$index] !== 0) {
                    $totalRates[$userId][$index] = ($totalRates[$userId][$index] / $sums[$index]) * 100;
                }
            }
        }


        $allRates = 0;
        foreach ($totalRates as $userId => $rates) {
            foreach ($rates as $index => $rate) {
                $allRates = $allRates + $totalRates[$userId][$index];
            }
        }
        foreach ($totalRates as $userId => $rates) {
            $subRates = 0;
            foreach ($rates as $index => $rate) {
                $subRates = $subRates + $totalRates[$userId][$index];
            }
            $totalRates[$userId]['R'] = round(($subRates / $allRates) * 100);
        }

        // save salses experts performances
        foreach ($totalRates as $userId => $rates) {
            $user = $salesExperts->where('id', $userId)->first();
            $user->rate = $totalRates[$userId]['R'];
            $user->save();
        }

        /*
        ?>
        <table cellpadding="2" style="border-collapse: collapse;">
            <tr>
                <th>Id</th>
                <th>Name</th>
                <th>A (9)</th>
                <th>B (8)</th>
                <th>C (15)</th>
                <th>D (11)</th>
                <th>E (4)</th>
                <th>F (3)</th>
                <th>G (20)</th>
                <th>H (30)</th>
                <th>R</th>
            </tr>
            <?php foreach ($totalRates as $userId => $rates) { ?>
                <tr>
                    <td style="border: 1px solid;"><?php echo $userId; ?></td>
                    <td style="border: 1px solid;"><?php echo User::find($userId)->name; ?></td>
                    <?php foreach ($rates as $index => $rate) { ?>
                        <td style="border: 1px solid;"><?php echo $totalRates[$userId][$index]; ?></td>
                    <?php } ?>
                </tr>
            <?php } ?>
        </table>
        <?php
        */
    }

}
