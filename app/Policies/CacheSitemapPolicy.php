<?php

namespace App\Policies;

use App\Models\CacheSitemap;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class CacheSitemapPolicy
{

    use HandlesAuthorization;
    protected string $model_name = 'CacheSitemap';

    /**
     * Determine whether the user can delete the model.
     *
     * @param User $user
     * @param CacheSitemap|null $model
     * @return bool
     */
    public function delete(User $user, CacheSitemap $model = null): bool
    {
        $isset = isset($user->role->permissions[$this->model_name]['delete']);

        if ($model)
            return $isset && $model->type === 'sitemap';

        return $isset;
    }

}
