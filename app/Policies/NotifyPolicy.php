<?php

namespace App\Policies;

use App\Lib\Traits\PolicyDeleteTrait;
use App\Lib\Traits\PolicyListTrait;
use App\Lib\Traits\PolicyViewTrait;
use Illuminate\Auth\Access\HandlesAuthorization;

class NotifyPolicy
{

    use HandlesAuthorization;
    use PolicyListTrait;
    use PolicyViewTrait;
    use PolicyDeleteTrait;

    protected string $model_name = 'Notify';

}
