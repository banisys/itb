<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;
use App\Lib\Traits\PolicyCreateTrait;
use App\Lib\Traits\PolicyDeleteTrait;
use App\Lib\Traits\PolicyListTrait;
use App\Lib\Traits\PolicyStatusTrait;
use App\Lib\Traits\PolicyUpdateTrait;
use App\Lib\Traits\PolicyViewTrait;


class WorkTablePolicy
{
    use HandlesAuthorization;
    use PolicyListTrait;
    protected $model_name = 'WorkTable';

    /**
     * @param User $user
     * @return bool
     */
    public function getNewProduct(User $user): bool
    {
        return isset($user->role->permissions[$this->model_name]['get-new-product']);
    }

    /**
     * @param User $user
     * @return bool
     */
    public function approvedProducts(User $user): bool
    {
        return isset($user->role->permissions[$this->model_name]['approved-products']);
    }

    /**
     * @param User $user
     * @return bool
     */
    public function pendingLinkedProducts(User $user): bool
    {
        return isset($user->role->permissions[$this->model_name]['pending-linked-products']);
    }
    /**
     * @param User $user
     * @return bool
     */
    public function temporaryRejectedProducts(User $user): bool
    {
        return isset($user->role->permissions[$this->model_name]['temporary-rejected-products']);
    }
    /**
     * @param User $user
     * @return bool
     */
    public function permanentRejectedProducts(User $user): bool
    {
        return isset($user->role->permissions[$this->model_name]['permanent-rejected-products']);
    }

    /**
     * @param User $user
     * @return bool
     */
    public function pendingProducts(User $user): bool
    {
        return isset($user->role->permissions[$this->model_name]['pending-products']);
    }

    /**
     * @param User $user
     * @return bool
     */
    public function sellerSelectedProducts(User $user): bool
    {
        return isset($user->role->permissions[$this->model_name]['seller-selected-products']);
    }

    /**
     * @param User $user
     * @return bool
     */
    public function linked(User $user): bool
    {
        return isset($user->role->permissions[$this->model_name]['linked']);
    }
}
