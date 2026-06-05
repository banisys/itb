<?php

namespace App\Policies;

use App\Lib\Traits\PolicyListTrait;
use App\Lib\Traits\PolicyStatusTrait;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class PossibilityProductPolicy
{
    use HandlesAuthorization;
    use PolicyListTrait;
    use PolicyStatusTrait;

    protected string $model_name = 'PossibilityProduct';
}
