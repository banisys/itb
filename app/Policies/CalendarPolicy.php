<?php

namespace App\Policies;

use App\Lib\Traits\PolicyUpdateTrait;
use App\Lib\Traits\PolicyViewTrait;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class CalendarPolicy
{

    use HandlesAuthorization;
    use PolicyViewTrait;
    use PolicyUpdateTrait;

    protected string $model_name = 'Calendar';

    /**
     * @param User $user
     * @return bool
     */
    public function view(User $user): bool
    {
        return isset($user->role->permissions[$this->model_name]['view']);
    }

    /**
     * @param User $user
     * @return bool
     */
    public function update(User $user): bool
    {
        return isset($user->role->permissions[$this->model_name]['update']);
    }

}
