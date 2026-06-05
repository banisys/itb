<?php

namespace App\Policies;

use App\Lib\Traits\PolicyCreateTrait;
use App\Lib\Traits\PolicyDeleteTrait;
use App\Lib\Traits\PolicyListTrait;
use App\Lib\Traits\PolicyStatusTrait;
use App\Lib\Traits\PolicyUpdateTrait;
use App\Lib\Traits\PolicyViewTrait;
use Illuminate\Auth\Access\HandlesAuthorization;

class SiteFaqPolicy
{
    use HandlesAuthorization;
    use PolicyListTrait;
    use PolicyViewTrait;
    use PolicyCreateTrait;
    use PolicyStatusTrait;
    use PolicyUpdateTrait;
    use PolicyDeleteTrait;

    protected string $model_name = 'SiteFaq';
}
