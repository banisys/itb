<?php

namespace App\Policies;

use App\Lib\Traits\PolicyViewTrait;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

/**
 * Class MetasPolicy
 * @package App\Policies
 */
class FindReplacePolicy
{

    use HandlesAuthorization;
    use PolicyViewTrait;
    protected string $model_name = 'FindReplace';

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
    public function run(User $user): bool
    {
        return isset($user->role->permissions[$this->model_name]['run']);
    }

    /**
     * @param User $user
     * @return bool
     */
    public function test(User $user): bool
    {
        return isset($user->role->permissions[$this->model_name]['test']);
    }

}
