<?php

namespace App\Console\Commands;

use App\Lib\Traits\ControllerAdminCrmTrait;
use App\Models\Setting;
use Illuminate\Console\Command;

class SalesExpertsCheckStores extends Command
{
    use ControllerAdminCrmTrait;
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sales-experts:check-stores {run}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check stores of sales experts and cycle in baskets. argument: run = 0 or 1';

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
        $run = (boolean)$this->argument('run');

        $cnt = 1000;
        $logs = [
            'MustContact' => [],
            'MustContactForExtend' => [],
            'MustContract' => [],
            'MustExtend' => [],
            'MustFollowup' => [],
            'MustCreateProduct' => [],
            'MustUpdatePrice' => [],
        ];

        $contactDay = now();
        $contactDay->subDays((int)Setting::get('contact.day', 30));

        $start = microtime(true);


        // CONDITION - 1
        $offset = now();
        $offset->subDays((int)Setting::get('contact.day', 30));

        $sellers = self::AdminCrmControllerMustContact(7)
            // assigned to expert more than $offset days ago
            ->whereHas('user.salesExperts', function ($query) use ($offset) {
                $query
                    ->whereNotNull('api_sales_expert_store.sales_expert_id')
                    ->where('api_sales_expert_store.active', 1)
                    ->where('api_sales_expert_store.created_at', '<', $offset->format('Y-m-d H:i:s'));
            })
            ->take($cnt)
            ->get();

        foreach ($sellers as $i => $seller) {
            $logs['MustContact'][] = $seller->id;

            if ($run === true) {
                self::doAssignStore($seller);
            }
        }


        // CONDITION - 2
        $offset = now();
        $offset->subDays((int)Setting::get('contract.day', 1) + (int)Setting::get('contact.day', 30));

        $sellers = self::AdminCrmControllerMustContactForExtend(7)
            // assigned to expert more than $offset days ago
            ->whereHas('user.salesExperts', function ($query) use ($offset) {
                $query
                    ->whereNotNull('api_sales_expert_store.sales_expert_id')
                    ->where('api_sales_expert_store.active', 1)
                    ->where('api_sales_expert_store.created_at', '<', $offset->format('Y-m-d H:i:s'));
            })
            ->take($cnt)
            ->get();


        foreach ($sellers as $i => $seller) {
            $logs['MustContactForExtend'][] = $seller->id;

            if ($run === true) {
                self::doAssignStore($seller);
            }
        }


        // CONDITION - 3
        $offset = now();
        $offset->subDays((int)Setting::get('contract.day', 1) + (int)Setting::get('contact.day', 30));

        $sellers = self::AdminCrmControllerMustContract()
            // assigned to expert more than $offset days ago
            ->whereHas('user.salesExperts', function ($query) use ($offset) {
                $query
                    ->whereNotNull('api_sales_expert_store.sales_expert_id')
                    ->where('api_sales_expert_store.active', 1)
                    ->where('api_sales_expert_store.created_at', '<', $offset->format('Y-m-d H:i:s'));
            })
            ->take($cnt)
            ->get();


        foreach ($sellers as $i => $seller) {
            $logs['MustContract'][] = $seller->id;

            if ($run === true) {
                self::doAssignStore($seller);
            }
        }


        // CONDITION - 4
        $offset = now();
        $offset->subDays((int)Setting::get('contract.day', 1) + (int)Setting::get('contact.day', 30));

        $sellers = self::AdminCrmControllerMustExtend(7)
            // assigned to expert more than $offset days ago
            ->whereHas('user.salesExperts', function ($query) use ($offset) {
                $query
                    ->whereNotNull('api_sales_expert_store.sales_expert_id')
                    ->where('api_sales_expert_store.active', 1)
                    ->where('api_sales_expert_store.created_at', '<', $offset->format('Y-m-d H:i:s'));
            })
            ->take($cnt)
            ->get();

        foreach ($sellers as $i => $seller) {
            $logs['MustExtend'][] = $seller->id;

            if ($run === true) {
                self::doAssignStore($seller);
            }
        }


        // CONDITION - 5
        $offset = now();
        $offset->subDays((int)Setting::get('contact.day', 30));

        $sellers = self::AdminCrmControllerMustFollowup(7)
            // assigned to expert more than $offset days ago
            ->whereHas('user.salesExperts', function ($query) use ($offset) {
                $query
                    ->whereNotNull('api_sales_expert_store.sales_expert_id')
                    ->where('api_sales_expert_store.active', 1)
                    ->where('api_sales_expert_store.created_at', '<', $offset->format('Y-m-d H:i:s'));
            })
            ->take($cnt)
            ->get();

        foreach ($sellers as $i => $seller) {
            $logs['MustFollowup'][] = $seller->id;

            if ($run === true) {
                self::doAssignStore($seller);
            }
        }

        $end = microtime(true);

        if (!$run) {
            echo "\n";
            echo 'time: ' . ($end - $start);
            echo "\n";
            echo 'max count: ' . $cnt;
            echo "\n";
            dd($logs);
        }
    }

}
