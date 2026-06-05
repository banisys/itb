<?php

namespace App\Policies;

use App\Models\CachePage;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class CachePagePolicy
{

    use HandlesAuthorization;
    protected string $model_name = 'CachePage';

    public function delete(User $user, CachePage $model = null): bool
    {
        $isset = isset($user->role->permissions[$this->model_name]['delete']);

        if ($model)
            return $isset && $model->type === 'page';

        return $isset;
    }

}
