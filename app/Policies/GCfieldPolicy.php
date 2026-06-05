<?php

namespace App\Policies;

use App\Lib\Traits\PolicyCreateTrait;
use App\Lib\Traits\PolicyDeleteTrait;
use App\Lib\Traits\PolicyListTrait;
use App\Lib\Traits\PolicyUpdateTrait;
use App\Lib\Traits\PolicyViewTrait;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

/**
 * Class GCfieldPolicy
 * @package App\Policies
 */
class GCfieldPolicy
{

    use HandlesAuthorization;
    use PolicyListTrait;
    use PolicyViewTrait;
    use PolicyCreateTrait;
    use PolicyUpdateTrait;
    use PolicyDeleteTrait;

    protected string $model_name = 'GCfield';

    /**
     * @param User $user
     * @return bool
     */
    public function moveCField(User $user): bool
    {
        return isset($user->role->permissions[$this->model_name]['move-cfield']);
    }

    /**
     * @param User $user
     * @return bool
     */
    public function attachCField(User $user): bool
    {
        return isset($user->role->permissions[$this->model_name]['attach-cfield']);
    }

    /**
     * @param User $user
     * @return bool
     */
    public function detachCField(User $user): bool
    {
        return isset($user->role->permissions[$this->model_name]['detach-cfield']);
    }

    /**
     * @param User $user
     * @return bool
     */
    public function mergeCField(User $user): bool
    {
        return isset($user->role->permissions[$this->model_name]['merge-cfield']);
    }


}
