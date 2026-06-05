<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;
use App\Lib\Traits\PolicyCreateTrait;
use App\Lib\Traits\PolicyDeleteTrait;
use App\Lib\Traits\PolicyListTrait;
use App\Lib\Traits\PolicyStatusTrait;
use App\Lib\Traits\PolicyUpdateTrait;
use App\Lib\Traits\PolicyViewTrait;


class PythonBotPolicy
{
    use HandlesAuthorization;
    use PolicyListTrait;
    use PolicyStatusTrait;
    use PolicyViewTrait;
    use PolicyCreateTrait;
    use PolicyUpdateTrait;
    use PolicyDeleteTrait;
    protected $model_name = 'PythonBot';

    /**
     * @param User $user
     * @return bool
     */
    public function recrawl(User $user): bool
    {
        return isset($user->role->permissions[$this->model_name]['recrawl']);
    }
}
