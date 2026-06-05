<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

/**
 * Class SwaggerAppPolicy
 * @package App\Policies
 * February 26, 2024
 */
class SwaggerAppPolicy
{
    use HandlesAuthorization;

    protected string $model_name = 'SwaggerApp';

    public function access(User $user): bool
    {
        return isset($user->role->permissions[$this->model_name]['access']);
    }

}
