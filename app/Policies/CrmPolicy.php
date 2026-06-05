<?php

namespace App\Policies;

use App\Lib\Traits\PolicyCreateTrait;
use App\Lib\Traits\PolicyDeleteTrait;
use App\Lib\Traits\PolicyListTrait;
use App\Lib\Traits\PolicyOnlyownTrait;
use App\Lib\Traits\PolicyStatusTrait;
use App\Lib\Traits\PolicyUpdateTrait;
use App\Lib\Traits\PolicyViewTrait;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class CrmPolicy
{

    use HandlesAuthorization;
    use PolicyListTrait;
    use PolicyStatusTrait;
    use PolicyViewTrait;
    use PolicyCreateTrait;
    use PolicyUpdateTrait;
    use PolicyDeleteTrait;
    use PolicyOnlyownTrait;

    protected string $model_name = 'Crm';

    /**
     * @param User $user
     * @return bool
     */
    public function dashboard(User $user): bool
    {
        return isset($user->role->permissions[$this->model_name]['dashboard']);
    }

    /**
     * @param User $user
     * @return bool
     */
    public function manage(User $user): bool
    {
        return isset($user->role->permissions[$this->model_name]['manage']);
    }

}
