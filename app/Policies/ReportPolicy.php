<?php

namespace App\Policies;

use App\Lib\Traits\PolicyOnlyownTrait;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ReportPolicy
{

    use HandlesAuthorization;
    use PolicyOnlyownTrait;

    protected string $model_name = 'Report';

    /**
     * @param User $user
     * @return bool
     */
    public function techWorkers(User $user): bool
    {
        return isset($user->role->permissions[$this->model_name]['tech-workers']);
    }

    /**
     * @param User $user
     * @return bool
     */
    public function techWorkersChart(User $user): bool
    {
        return isset($user->role->permissions[$this->model_name]['tech-workers-chart']);
    }

    /**
     * @param User $user
     * @return bool
     */
    public function saleWorkers(User $user): bool
    {
        return isset($user->role->permissions[$this->model_name]['sale-workers']);
    }

    /**
     * @param User $user
     * @return bool
     */
    public function salesChart(User $user): bool
    {
        return isset($user->role->permissions[$this->model_name]['sales-chart']);
    }

}
