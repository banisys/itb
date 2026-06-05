<?php

namespace App\Lib\Traits;

use App\Models\User;

/**
 * Trait PolicyUpdateTrait
 * @package App\Lib\Traits
 */
trait PolicyUpdateTrait
{

    /**
     * @param User $user
     * @return bool
     */
    public function update(User $user): bool
    {
        return isset($user->role->permissions[$this->model_name]['update']);
    }

}
