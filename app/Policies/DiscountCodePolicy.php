<?php

namespace App\Policies;

use App\Lib\Traits\PolicyCreateTrait;
use App\Lib\Traits\PolicyDeleteTrait;
use App\Lib\Traits\PolicyListTrait;
use App\Lib\Traits\PolicyStatusTrait;
use App\Lib\Traits\PolicyUpdateTrait;
use Illuminate\Auth\Access\HandlesAuthorization;

class DiscountCodePolicy
{

    use HandlesAuthorization;
    use PolicyListTrait;
    use PolicyCreateTrait;
    use PolicyUpdateTrait;
    use PolicyDeleteTrait;
    use PolicyStatusTrait;

    protected string $model_name = 'DiscountCode';

}
