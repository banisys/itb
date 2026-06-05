<?php
namespace App\Repositories\Admin;

use App\Models\PythonBotSelectorType;
use App\Repositories\Base\BaseRepository;

class SelectorTypeRepository extends BaseRepository
{
    public function __construct(PythonBotSelectorType $model)
    {
        parent::__construct($model);
    }

    public function getPaginate(int $n)
    {
        return $this->model->filter()->sort()
            ->paginate($n);
    }
}
