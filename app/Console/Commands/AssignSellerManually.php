<?php

namespace App\Console\Commands;

use App\Lib\Traits\ControllerAdminCrmTrait;
use App\Models\Seller;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Class AssignSellerManually
 * @package App\Console\Commands
 */
class AssignSellerManually extends Command
{
    use ControllerAdminCrmTrait;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'z-assign-seller:manually {--count=} {--basket=} {--id=}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = "Assign stores to an expert user manually\n\t\t\t\t\t   <fg=red>count</>: number of stores\n\t\t\t\t\t   <fg=red>basket</>: f(free), r(registered)\n\t\t\t\t\t   <fg=red>id</>: sales expert id\n\t\t\t\t\t   <fg=green>Ex.: z-assign-seller:manually --count=10 --basket=f --id=29069</>";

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
        $count = (int)$this->option('count');
        $basket = $this->option('basket');
        $id = (int)$this->option('id');
        $sales_expert = $this->getSalesExpert($id);

        if ($count && $sales_expert && (in_array($basket, ['f', 'r']))) {
            for ($i = 1; $i <= $count; $i++) {
                $seller = $this->getSeller($basket);
                self::doAssignStore($seller, $sales_expert->id);
            }
        } else {
            $this->line('<fg=red>Error!</>');
        }
    }

    /**
     * @param $basket
     * @return Builder|Model|null
     */
    private function getSeller($basket): Model|Builder|null
    {
        $query = Seller::query()->where('basket', $basket);
        $count = $query->count();
        $rnd = rand(1, $count);
        return $query->offset($rnd)->first();
    }

    /**
     * @param int $id
     * @return mixed
     */
    private function getSalesExpert(int $id): mixed
    {
        return User::whereHas('role', function ($query) {
            $query->where('is_sales_expert', 1);
        })
            ->where('id', $id)
            ->where('active', 1)
            ->first();
    }

}
