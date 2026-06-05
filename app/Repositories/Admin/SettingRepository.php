<?php
namespace App\Repositories\Admin;

use App\Models\PythonBotSetting;
use App\Repositories\Base\BaseRepository;

class SettingRepository extends BaseRepository
{
    public function __construct(PythonBotSetting $model)
    {
        parent::__construct($model);
    }

    public function getPaginate(int $n)
    {
        return $this->model->filter()->sort()
            ->paginate($n);
    }
    public function getByKey($name,$default)
    {
        return $this->model::get($name,$default);
    }
}
