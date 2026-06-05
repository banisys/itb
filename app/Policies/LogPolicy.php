<?php

namespace App\Policies;

use Illuminate\Auth\Access\HandlesAuthorization;
use App\Lib\Traits\PolicyCreateTrait;
use App\Lib\Traits\PolicyDeleteTrait;
use App\Lib\Traits\PolicyListTrait;
use App\Lib\Traits\PolicyStatusTrait;
use App\Lib\Traits\PolicyUpdateTrait;
use App\Lib\Traits\PolicyViewTrait;


class LogPolicy
{
    use HandlesAuthorization;
    use PolicyListTrait;
    use PolicyViewTrait;
    use PolicyDeleteTrait;
    protected $model_name = 'Log';
}
