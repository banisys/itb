<?php
namespace App\Repositories\Admin;

use App\Models\PythonBotSelector;
use App\Repositories\Base\BaseRepository;

class BotSelectorRepository extends BaseRepository
{
    public function __construct(PythonBotSelector $model)
    {
        parent::__construct($model);
    }

    public function getPaginate(int $n)
    {
        return $this->model->filter()->sort()
            ->paginate($n);
    }
}
