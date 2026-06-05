<?php

namespace App\Policies;

use App\Lib\Traits\PolicyCreateTrait;
use App\Lib\Traits\PolicyDeleteTrait;
use App\Lib\Traits\PolicyListTrait;
use App\Lib\Traits\PolicyStatusTrait;
use App\Lib\Traits\PolicyUpdateTrait;
use App\Lib\Traits\PolicyViewTrait;
use App\Models\User;
use App\Models\Role;
use Illuminate\Auth\Access\HandlesAuthorization;

class UserPolicy
{
    use HandlesAuthorization;
    use PolicyListTrait;
    use PolicyStatusTrait;
    use PolicyViewTrait;
    use PolicyCreateTrait;
    use PolicyUpdateTrait;
    use PolicyDeleteTrait;

    protected string $model_name = 'User';

    /**
     * @param User $user
     * @param User $model
     * @return bool
     */
    public function own(User $user, User $model): bool
    {
        return $model->id === $user->id;
    }

    /**
     * @param User $user
     * @param User $model
     * @param Role $role
     * @return bool
     */
    public function role(User $user, User $model, Role $role): bool
    {
        if ($user->id !== 1)
            return false;

        if ($user->id === $model->id && $role->id !== 1)
            return false;

        return true;
    }

    /**
     * @param User $user
     * @return bool
     */
    public function loginas(User $user): bool
    {
        return isset($user->role->permissions[$this->model_name]['loginas']);
    }

    /**
     * @param User $user
     * @return bool
     */
    public function clearmobileverify(User $user): bool
    {
        return isset($user->role->permissions[$this->model_name]['clearmobileverify']);
    }

}
