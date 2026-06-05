<?php

namespace App\Console\Commands;

use App\Helpers\Helper;
use App\Models\SalesExpertStore;
use App\Models\Setting;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Console\Command;

/**
 * Class AutoAssignFreeStores
 * @package App\Console\Commands
 * January 08, 2024
 */
class AutoAssignFreeStores extends Command
{

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'z-auto-assign:free-stores';
    protected int $pause_days;
    protected int $max_assign_per_day;
    protected ?array $sales_expert_ids = null;

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Auto assign free stores';

    /**
     * @return void
     */
    public function handle(): void
    {
        if (!Helper::isVacation()) {
            $start = microtime(true);

            // initialize
            $this->init();

            $sales_expert_ids = $this->getSalesExpertIds();
            $remain = $this->getRemain();

            $i = 0;
            $continue = $remain > $i;
            $rows = [];
            $j = 1;
            while ($continue) {
                foreach ($sales_expert_ids as $sales_expert_id => $can) {
                    if (true === $can) {
                        if (!$this->canAssign($sales_expert_id)) {
                            $sales_expert_ids[$sales_expert_id] = false;
                        } else {
                            $store = $this->getRandomFreeStore($sales_expert_id);
                            //dd($store);
                            $basket = $store->seller->basket;
                            Helper::doAssignStore($store->seller, $sales_expert_id);
                            //$this->line($sales_expert_id . ': ' . $store->id . ' (' . $basket . ')');
                            echo '.';
                            $rows[] = [$j, $sales_expert_id, $store->seller->id, $basket];
                            $j++;
                        }

                        $i++;
                        if (!$continue = $remain > $i) {
                            break;
                        }
                    }
                }
            }

            $this->line('');
            $header = ['Row', 'Expert ID', 'Seller ID', 'Basket'];
            $this->table($header, $rows);

            $end = microtime(true);
            $this->line('Successfully done in ' . round($end - $start, 3) . ' second(s)');
            $this->line('');
        } else {
            $this->line('<fg=red>Today ' . now()->format('F, d Y') . ' is not a working day. It is HOLIDAY!</>');
        }
    }

    /**
     * January 08, 2024
     */
    private function init()
    {
        $this->pause_days = (int)Setting::get('sub_days_for_assign_free_stores', 6);
        $this->max_assign_per_day = (int)Setting::get('max.assign.per.day', 5);
    }

    /**
     * @return array
     */
    private function getSalesExpertIds(): array
    {
        if (!$this->sales_expert_ids) {
            $experts = User::active()
                ->whereHas('role', function ($query) {
                    $query->salesExpert();
                })
                ->get();

            $this->sales_expert_ids = [];
            foreach ($experts as $expert) {
                $this->sales_expert_ids[$expert->id] = true;
            }
        }

        return $this->sales_expert_ids;
    }

    /**
     * @param int $sales_expert_id
     * @return object|null
     * January 06, 2024
     */
    private function getRandomFreeStore(int $sales_expert_id): ?object
    {
        $pause_days = $this->pause_days;

        $query = function ($basket) use ($pause_days, $sales_expert_id) {
            return
                User::query()
                    ->with(['seller', 'seller.user'])
                    ->where('role_id', 2)
                    ->whereHas('seller', function ($query) use ($basket) {
                        // f: free, r: registered
                        $query->where('basket', $basket);
                    })
                    ->whereDoesntHave('storeSalesExpertStores', function ($query) use ($pause_days) {
                        $query->where('created_at', '>=', Carbon::now()->subDays($pause_days));
                    })
                    ->whereDoesntHave('storeSalesExpertStores', function ($query) use ($sales_expert_id) {
                        $query->where('sales_expert_id', $sales_expert_id);
                    });
        };

        $basket = 'f';
        $total_sellers = $query($basket)->count();

        $row_index = rand(1, $total_sellers);
        return $query($basket)->offset($row_index - 1)->limit(1)->first();
    }

    /**
     * @param int $expert_id
     * @return bool
     */
    private function canAssign(int $expert_id): bool
    {
        return $this->getRemain($expert_id) > 0;
    }

    /**
     * @param int|null $expert_id
     * @return int
     */
    private function getRemain(int $expert_id = null): int
    {
        $s = now();
        $e = clone $s;

        $s = $s->format('Y-m-d 00:00:00');
        $e = $e->format('Y-m-d 23:59:59');

        $max = $this->max_assign_per_day;
        if (!$expert_id) {
            $max = $max * count($this->getSalesExpertIds());
        }

        return $max - SalesExpertStore::query()
                // today
                ->whereBetween('created_at', [$s, $e])

                // filter by expert_id
                ->when($expert_id, function ($query) use ($expert_id) {
                    $query->where('sales_expert_id', $expert_id);
                })

                // only assigned
                ->where('active', 1)

                // created by system
                ->whereNull('created_by')
                ->count();
    }

}
