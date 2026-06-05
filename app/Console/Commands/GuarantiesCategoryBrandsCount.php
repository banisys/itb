<?php

namespace App\Console\Commands;

use App\Models\Guaranty;
use App\Lib\Traits\CacheClearTrait;
use App\Lib\Traits\GetGuarantyCategoryBrandsTrait;
use Illuminate\Console\Command;

/**
 * Class GuarantiesCategoryBrandsCount
 * @package App\Console\Commands
 */
class GuarantiesCategoryBrandsCount extends Command
{

    use GetGuarantyCategoryBrandsTrait;
    use CacheClearTrait;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'guaranties:category-brands-count';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Get count of category-brands of all guaranties.';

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
     *
     */
    public function handle()
    {
        $guaranties = Guaranty::select('id')->get();

        $total = 0;
        foreach ($guaranties as $guaranty) {
            $total += $this->getGuarantyCategoryBrands($guaranty->id)->Count();
        }

        echo $total;
    }

}
