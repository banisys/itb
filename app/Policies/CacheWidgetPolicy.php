<?php

namespace App\Policies;

use App\Models\CacheKey;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class CacheWidgetPolicy
{

    use HandlesAuthorization;
    protected string $model_name = 'CacheWidget';

    /**
     * Determine whether the user can delete the model.
     *
     * @param User $user
     * @param CacheKey|null $model
     * @return bool
     */
    public function delete(User $user, CacheKey $model = null): bool
    {
        $isset = isset($user->role->permissions[$this->model_name]['delete']);

        if ($model)
            return $isset && $model->type === 'widget';

        return $isset;
    }

}
