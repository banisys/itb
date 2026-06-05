<?php

namespace App\Lib\Traits;

use App\Models\User;

/**
 * Trait PolicyViewTrait
 * @package App\Lib\Traits
 */
trait PolicyViewTrait
{

    /**
     * @param User $user
     * @return bool
     */
    public function view(User $user): bool
    {
        return isset($user->role->permissions[$this->model_name]['view']);
    }

}
