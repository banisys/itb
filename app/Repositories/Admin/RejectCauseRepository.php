<?php
namespace App\Repositories\Admin;

use App\Models\PythonBotRejectCause;
use App\Repositories\Base\BaseRepository;

class RejectCauseRepository extends BaseRepository
{
    public function __construct(PythonBotRejectCause $model)
    {
        parent::__construct($model);
    }

    public function getPaginate(int $n)
    {
        return $this->model->filter()->sort()->paginate($n);
    }
}
