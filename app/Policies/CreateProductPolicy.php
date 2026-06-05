<?php

namespace App\Policies;

use App\Lib\Traits\PolicyCreateTrait;
use App\Lib\Traits\PolicyListTrait;
use App\Lib\Traits\PolicyStatusTrait;
use App\Lib\Traits\PolicyUpdateTrait;
use Illuminate\Auth\Access\HandlesAuthorization;

class CreateProductPolicy
{

    use HandlesAuthorization;
    use PolicyListTrait;
    use PolicyStatusTrait;
    use PolicyCreateTrait;
    use PolicyUpdateTrait;

    protected string $model_name = 'CreateProduct';
}
