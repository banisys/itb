<?php

namespace App\Lib\Traits;

use App\Models\User;

/**
 * Trait PolicyOnlyownTrait
 * @package App\Lib\Traits
 */
trait PolicyOnlyownTrait
{

    /**
     * @param User $user
     * @return bool
     */
    public function onlyown(User $user): bool
    {
        return isset($user->role->permissions[$this->model_name]['onlyown']);
    }

}
