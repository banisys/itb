<?php

namespace App\Policies;

use Illuminate\Auth\Access\HandlesAuthorization;
use App\Lib\Traits\PolicyCreateTrait;
use App\Lib\Traits\PolicyDeleteTrait;
use App\Lib\Traits\PolicyListTrait;
use App\Lib\Traits\PolicyStatusTrait;
use App\Lib\Traits\PolicyUpdateTrait;
use App\Lib\Traits\PolicyViewTrait;

/**
 * Class PythonBotSiteLinkPolicy
 * @package App\Policies
 * October 30, 2023
 */
class PythonBotSiteLinkPolicy
{

    use HandlesAuthorization;
    use PolicyListTrait;
    use PolicyStatusTrait;
    use PolicyViewTrait;
    use PolicyCreateTrait;
    use PolicyUpdateTrait;
    use PolicyDeleteTrait;
    protected $model_name = 'PythonBotSiteLink';

}
