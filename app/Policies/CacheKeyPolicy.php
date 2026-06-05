<?php

namespace App\Policies;

use App\Lib\Traits\PolicyCreateTrait;
use App\Lib\Traits\PolicyDeleteTrait;
use App\Lib\Traits\PolicyListTrait;
use Illuminate\Auth\Access\HandlesAuthorization;

class CacheKeyPolicy
{

    use HandlesAuthorization;
    use PolicyListTrait;
    use PolicyCreateTrait;
    use PolicyDeleteTrait;

    protected string $model_name = 'CacheKey';

}
