<?php

namespace App\Console\Commands;

use App\Helpers\Helper;
use App\Models\SalesExpert;
use Illuminate\Console\Command;

class SalesExpertsCalculateTurnover extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sales-experts:calculate-turnover';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Calculate sales experts turnover';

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
        self::calculateSalesExpertsTurnover();
    }

    public static function calculateSalesExpertsTurnover()
    {
        $sales_experts = SalesExpert::select('id')
            ->whereHas('role', function ($query) {
                $query->where('is_sales_expert', 1);
            })
            ->get();

        Helper::print_console($sales_experts);
    }

}
