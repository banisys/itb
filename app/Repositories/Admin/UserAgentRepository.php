<?php
namespace App\Repositories\Admin;

use App\Models\PythonBotUserAgent;
use App\Repositories\Base\BaseRepository;

class UserAgentRepository extends BaseRepository
{
    public function __construct(PythonBotUserAgent $model)
    {
        parent::__construct($model);
    }

    public function getPaginate(int $n)
    {
        return $this->model->filter()->sort()
            ->paginate($n);
    }
}
