<?php

namespace App\Policies;

use App\Lib\Traits\PolicyCreateTrait;
use App\Lib\Traits\PolicyDeleteTrait;
use App\Lib\Traits\PolicyListTrait;
use App\Lib\Traits\PolicyUpdateTrait;
use App\Lib\Traits\PolicyViewTrait;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

/**
 * Class KeywordResearchPolicy
 * @package App\Policies
 */
class KeywordResearchPolicy
{

    use HandlesAuthorization;
    use PolicyListTrait;
    use PolicyViewTrait;
    use PolicyCreateTrait;
    use PolicyUpdateTrait;
    use PolicyDeleteTrait;

    protected string $model_name = 'KeywordResearch';

    /**
     * @param User $user
     * @return bool
     */
    public function search(User $user): bool
    {
        return isset($user->role->permissions[$this->model_name]['search']);
    }
}
