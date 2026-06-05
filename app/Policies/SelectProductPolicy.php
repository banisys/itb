<?php

namespace App\Policies;

use App\Lib\Traits\PolicyDeleteTrait;
use App\Lib\Traits\PolicyListTrait;
use App\Lib\Traits\PolicyStatusTrait;
use Illuminate\Auth\Access\HandlesAuthorization;

class SelectProductPolicy
{

    use HandlesAuthorization;
    use PolicyListTrait;
    use PolicyStatusTrait;
    use PolicyDeleteTrait;

    protected string $model_name = 'SelectProduct';
}
