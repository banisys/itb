<?php

namespace App\Policies;

use App\Lib\Traits\PolicyListTrait;
use Illuminate\Auth\Access\HandlesAuthorization;

class SalesExpertPolicy
{

    use HandlesAuthorization;
    use PolicyListTrait;

    protected string $model_name = 'SalesExpert';
}
