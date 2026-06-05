<?php

namespace App\Policies;

use App\Lib\Traits\PolicyDeleteTrait;
use App\Lib\Traits\PolicyListTrait;
use App\Lib\Traits\PolicyStatusTrait;
use App\Lib\Traits\PolicyViewTrait;
use App\Models\Price;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

/**
 * Class PricePolicy
 * @package App\Policies
 */
class PricePolicy
{

    use HandlesAuthorization;
    use PolicyListTrait;
    use PolicyStatusTrait;
    use PolicyViewTrait;
    use PolicyDeleteTrait;

    protected string $model_name = 'Price';

    /**
     * @param User $user
     * @return bool
     */
    public function create(User $user): bool
    {
        if ($user->role_id === 2) {
            if ($this->update($user) === true) {

                $prices_count = Price::where('user_id', $user->id)->count();
                //$prices_count = User::withCount('prices')->find($user->id)->prices_count;

                if ($prices_count < $user->activeMembershipService->prices_count)
                    return true;
                else
                    return false;
            }
            else
                return false;
        }

        return isset($user->role->permissions[$this->model_name]['create']);
    }

    /**
     * @param User $user
     * @return bool
     */
    public function update(User $user): bool
    {
        // Seller check
        if ($user->role_id === 2) {
            if ($user->seller && $user->activeMembershipService && $user->seller && $user->seller->status === 'a')
                return true;
            else
                return false;
        }

        return isset($user->role->permissions[$this->model_name]['update']);
    }

    /**
     * @param User $user
     * @param Price $model
     * @return bool
     */
    public function own(User $user, Price $model): bool
    {
        return $model->user_id === $user->id;
    }

    /**
     * @param User $user
     * @return bool
     */
    public function statusBot(User $user): bool
    {
        return isset($user->role->permissions[$this->model_name]['status-bot']);
    }

    /**
     * @param User $user
     * @return bool
     */
    public function updateByBot(User $user): bool
    {
        return isset($user->role->permissions[$this->model_name]['update-by-bot']);
    }

}
