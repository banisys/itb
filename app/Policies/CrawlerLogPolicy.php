<?php

namespace App\Policies;

use Illuminate\Auth\Access\HandlesAuthorization;
use App\Lib\Traits\PolicyDeleteTrait;
use App\Lib\Traits\PolicyListTrait;
use App\Lib\Traits\PolicyViewTrait;


class CrawlerLogPolicy
{
    use HandlesAuthorization;
    use PolicyListTrait;
    use PolicyViewTrait;
    use PolicyDeleteTrait;
    protected $model_name = 'CrawlerLog';
}
