<?php

namespace App\Policies;

use App\Lib\Traits\PolicyCreateTrait;
use App\Lib\Traits\PolicyDeleteTrait;
use App\Lib\Traits\PolicyListTrait;
use App\Lib\Traits\PolicyOnlyownTrait;
use App\Lib\Traits\PolicyUpdateTrait;
use App\Lib\Traits\PolicyViewTrait;
use Illuminate\Auth\Access\HandlesAuthorization;

class TaskPolicy
{
    use HandlesAuthorization;
    use PolicyListTrait;
    use PolicyOnlyownTrait;
    use PolicyViewTrait;
    use PolicyCreateTrait;
    use PolicyUpdateTrait;
    use PolicyDeleteTrait;

    protected string $model_name = 'Task';
}
