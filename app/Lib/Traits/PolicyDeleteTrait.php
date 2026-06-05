<?php

namespace App\Lib\Traits;

use App\Models\User;

/**
 * Trait PolicyDeleteTrait
 * @package App\Lib\Traits
 */
trait PolicyDeleteTrait
{

    /**
     * @param User $user
     * @return bool
     */
    public function delete(User $user): bool
    {
        return isset($user->role->permissions[$this->model_name]['delete']);
    }

}
