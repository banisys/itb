<?php

namespace App\Policies;

use Illuminate\Auth\Access\HandlesAuthorization;
use App\Lib\Traits\PolicyDeleteTrait;
use App\Lib\Traits\PolicyListTrait;


class RejectHistoryPolicy
{
    use HandlesAuthorization;
    use PolicyListTrait;
    use PolicyDeleteTrait;
    protected $model_name = 'RejectHistory';
}
