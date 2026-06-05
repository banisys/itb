<?php

namespace App\Lib\Traits;

use App\Models\User;

/**
 * Trait PolicyCreateTrait
 * @package App\Lib\Traits
 */
trait PolicyCreateTrait
{

    /**
     * @param User $user
     * @return bool
     */
    public function create(User $user): bool
    {
        return isset($user->role->permissions[$this->model_name]['create']);
    }

}
