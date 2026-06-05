<?php

namespace App\Policies;

use App\Models\Role;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class RolePolicy
{

    use HandlesAuthorization;

    protected string $model_name = 'Role';


    /**
     * @param User $user
     * @return bool
     */
    public function _list(User $user): bool
    {
        return isset($user->role->permissions[$this->model_name]['_list']) && in_array($user->id, [1, 5759, 9349, 46765]);
    }

    /**
     * @param User $user
     * @return bool
     */
    public function view(User $user): bool
    {
        return in_array($user->id, [1, 5759, 9349, 46765]);
    }

    /**
     * @param User $user
     * @return bool
     */
    public function create(User $user): bool
    {
        return in_array($user->id, [1, 5759, 9349, 46765]);
    }

    /**
     * @param User $user
     * @return bool
     */
    public function update(User $user): bool
    {
        return in_array($user->id, [1, 5759, 9349, 46765]);
    }

    /**
     * @param User $user
     * @param Role $model
     * @return bool
     */
    public function delete(User $user, Role $model): bool
    {
        return in_array($user->id, [1, 5759, 9349, 46765]);
    }

}
