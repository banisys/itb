<?php

namespace App\Policies;

use App\Lib\Traits\PolicyCreateTrait;
use App\Lib\Traits\PolicyDeleteTrait;
use App\Lib\Traits\PolicyListTrait;
use App\Lib\Traits\PolicyStatusTrait;
use App\Lib\Traits\PolicyUpdateTrait;
use App\Lib\Traits\PolicyViewTrait;
use App\Models\User;
use App\Models\Seller;
use Illuminate\Auth\Access\HandlesAuthorization;

class SellerPolicy
{

    use HandlesAuthorization;
    use PolicyListTrait;
    use PolicyStatusTrait;
    use PolicyViewTrait;
    use PolicyCreateTrait;
    use PolicyUpdateTrait;

    protected string $model_name = 'Seller';

    /**
     * Determine whether the user can delete the model.
     *
     * @param User $user
     * @param Seller $model
     * @return bool
     */
    public function delete(User $user, Seller $model): bool
    {
        if (isset($user->role->permissions[$this->model_name]['delete'])) {
            if ($model->user->id !== 1) {
                if ($user->id !== $model->user->id) {
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * @param User $user
     * @param Seller $model
     * @return bool
     */
    public function own(User $user, Seller $model): bool
    {
        return $model->user_id === $user->id;
    }

    /**
     * @param User $user
     * @return bool
     */
    public function assign(User $user): bool
    {
        return isset($user->role->permissions[$this->model_name]['assign']);
    }

    /**
     * @param User $user
     * @return bool
     */
    public function loginas(User $user): bool
    {
        return isset($user->role->permissions[$this->model_name]['loginas']);
    }

    /**
     * @param User $user
     * @return bool
     */
    public function mail(User $user): bool
    {
        return isset($user->role->permissions[$this->model_name]['mail']);
    }

    /**
     * @param User $user
     * @return bool
     */
    public function message(User $user): bool
    {
        return isset($user->role->permissions[$this->model_name]['message']);
    }

    /**
     * @param User $user
     * @return bool
     */
    public function sms(User $user): bool
    {
        return isset($user->role->permissions[$this->model_name]['sms']);
    }

    /**
     * @param User $user
     * @return bool
     */
    public function black(User $user): bool
    {
        return isset($user->role->permissions[$this->model_name]['black']);
    }

    /**
     * @param User $user
     * @return bool
     */
    public function unblack(User $user): bool
    {
        return isset($user->role->permissions[$this->model_name]['unblack']);
    }

}
