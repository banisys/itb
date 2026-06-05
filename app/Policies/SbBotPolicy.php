<?php

namespace App\Policies;

use App\Lib\Traits\PolicyCreateTrait;
use App\Lib\Traits\PolicyDeleteTrait;
use App\Lib\Traits\PolicyListTrait;
use App\Lib\Traits\PolicyStatusTrait;
use App\Lib\Traits\PolicyUpdateTrait;
use App\Lib\Traits\PolicyViewTrait;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

/**
 * Class SbBotPolicy
 * @package App\Policies
 */
class SbBotPolicy
{
    use HandlesAuthorization;
    use PolicyListTrait;
    use PolicyStatusTrait;
    use PolicyViewTrait;
    use PolicyCreateTrait;
    use PolicyUpdateTrait;
    use PolicyDeleteTrait;

    protected string $model_name = 'SbBot';

    /**
     * @param User $user
     * @return bool
     */
    public function state(User $user): bool
    {
        return isset($user->role->permissions[$this->model_name]['state']);
    }

    /**
     * @param User $user
     * @return bool
     */
    public function bulk(User $user): bool
    {
        return isset($user->role->permissions[$this->model_name]['bulk']);
    }

    /**
     * @param User $user
     * @return bool
     */
    public function recrawl(User $user): bool
    {
        return isset($user->role->permissions[$this->model_name]['recrawl']);
    }

    /**
     * @param User $user
     * @return bool
     */
    public function listLog(User $user): bool
    {
        return isset($user->role->permissions[$this->model_name]['list-log']);
    }

    /**
     * @param User $user
     * @return bool
     */
    public function createLog(User $user): bool
    {
        return isset($user->role->permissions[$this->model_name]['create-log']);
    }
}
