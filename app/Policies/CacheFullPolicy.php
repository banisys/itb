<?php

namespace App\Policies;

use App\Lib\Traits\PolicyDeleteTrait;
use Illuminate\Auth\Access\HandlesAuthorization;

class CacheFullPolicy
{
    use HandlesAuthorization;
    use PolicyDeleteTrait;

    protected string $model_name = 'CacheFull';
}
