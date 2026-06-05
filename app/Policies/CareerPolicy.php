<?php

namespace App\Policies;

use App\Lib\Traits\PolicyDeleteTrait;
use App\Lib\Traits\PolicyListTrait;
use App\Lib\Traits\PolicyStatusTrait;
use App\Lib\Traits\PolicyUpdateTrait;
use App\Lib\Traits\PolicyViewTrait;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

/**
 * Class CareerPolicy
 * @package App\Policies
 */
class CareerPolicy
{

    use HandlesAuthorization;
    use PolicyListTrait;
    use PolicyStatusTrait;
    use PolicyUpdateTrait;
    use PolicyDeleteTrait;
    use PolicyViewTrait;

    protected string $model_name = 'Career';
    /**
     * @param User $user
     * @return bool
     */
    public function archive(User $user): bool
    {
        return isset($user->role->permissions['Career']['archive']);
    }
}
