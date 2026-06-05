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
 * Class SbProductPolicy
 * @package App\Policies
 */
class SbProductPolicy
{

    use HandlesAuthorization;
    use PolicyListTrait;
    use PolicyStatusTrait;
    use PolicyViewTrait;
    use PolicyCreateTrait;
    use PolicyUpdateTrait;
    use PolicyDeleteTrait;

    protected string $model_name = 'SbProduct';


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

}
