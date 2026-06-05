<?php

namespace App\Lib\Traits;

use App\Models\User;

/**
 * Trait PolicyListTrait
 * @package App\Lib\Traits
 */
trait PolicyListTrait
{

    /**
     * @param User $user
     * @return bool
     */
    public function _list(User $user): bool
    {
        return isset($user->role->permissions[$this->model_name]['_list']);
    }

}
