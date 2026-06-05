<?php

namespace App\Lib\Traits;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

/**
 * Trait GetUserTrait
 * @package App\Lib\Traits
 */
trait GetUserTrait
{

    /**
     * @return mixed
     */
    public function getCurrentUser(): mixed
    {
        $user = Auth::user();

        return User::select(['id', 'role_id', 'name'])
            ->with([
                'role' => function ($query) {
                    $query->select(['id', 'name', 'permissions']);
                },
            ])
            ->where('id', $user->id)
            ->first();
    }


    /**
     * @param $id
     * @return mixed
     */
    public function getUser($id): mixed
    {
        return User::select(['id', 'role_id'])
            ->with([
                'role' => function ($query) {
                    $query->select(['id', 'name', 'permissions']);
                },
            ])
            ->where('id', (int)$id)
            ->first();
    }

}
