<?php

namespace App\Policies;

use App\Lib\Traits\PolicyListTrait;
use App\Lib\Traits\PolicyUpdateTrait;

use Illuminate\Auth\Access\HandlesAuthorization;

class FooterItemPolicy
{
    use HandlesAuthorization;
    use PolicyListTrait;
    use PolicyUpdateTrait;

    protected string $model_name = 'FooterItem';
}
