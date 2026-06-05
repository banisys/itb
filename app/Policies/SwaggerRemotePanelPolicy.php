<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

/**
 * Class SwaggerRemotePanelPolicy
 * @package App\Policies
 * February 26, 2024
 */
class SwaggerRemotePanelPolicy
{
    use HandlesAuthorization;

    protected string $model_name = 'SwaggerRemotePanel';

    public function access(User $user): bool
    {
        return isset($user->role->permissions[$this->model_name]['access']);
    }

}
