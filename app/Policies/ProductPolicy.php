<?php

namespace App\Policies;

use App\Helpers\Helper;
use App\Lib\Traits\PolicyCreateTrait;
use App\Lib\Traits\PolicyDeleteTrait;
use App\Lib\Traits\PolicyListTrait;
use App\Lib\Traits\PolicyStatusTrait;
use App\Lib\Traits\PolicyUpdateTrait;
use App\Lib\Traits\PolicyViewTrait;
use App\Models\ProductAccessing;
use App\Models\Setting;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Database\Eloquent\Model;

class ProductPolicy
{

    use HandlesAuthorization;
    use PolicyListTrait;
    use PolicyStatusTrait;
    use PolicyViewTrait;
    use PolicyCreateTrait;
    use PolicyDeleteTrait;
    use PolicyUpdateTrait;

    protected string $model_name = 'Product';

    /**
     * @param User $user
     * @return bool
     */
    public function sellerChange(User $user): bool
    {
        return isset($user->role->permissions[$this->model_name]['seller-change']);
    }

    /**
     * @param User $user
     * @param Model $model
     * @return bool
     */
    public function onlyown(User $user, Model $model): bool
    {
        if (isset($user->role->permissions[$this->model_name]['onlyown'])) {
            $user_ids = array_map(function ($p) {
                return $p['user_id'];
            }, ProductAccessing::where('product_id', $model->id)->get()->toArray());

            return in_array($user->id, $user_ids);
        } else {
            return true;
        }
    }

    /**
     * @param User $user
     * @return bool
     */
    public function hasOnlyown(User $user): bool
    {
        return isset($user->role->permissions[$this->model_name]['onlyown']);
    }

    /**
     * @param User $user
     * @return bool
     */
    public function changeAccessing(User $user): bool
    {
        return isset($user->role->permissions[$this->model_name]['change-accessing']);
    }

    /**
     * @param User $user
     * @return bool
     */
    public function duplicateJoining(User $user): bool
    {
        return isset($user->role->permissions[$this->model_name]['duplicate-joining']);
    }
}
