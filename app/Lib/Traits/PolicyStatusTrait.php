<?php

namespace App\Lib\Traits;

use App\Models\User;

/**
 * Trait PolicyStatusTrait
 * @package App\Lib\Traits
 */
trait PolicyStatusTrait
{

    /**
     * @param User $user
     * @return bool
     */
    public function status(User $user): bool
    {
        return isset($user->role->permissions[$this->model_name]['status']);
    }

}
