<?php
namespace App\Repositories\Admin;

use App\Models\PythonCrawlerLog;
use App\Repositories\Base\BaseRepository;

class CrawlerLogRepository extends BaseRepository
{
    public function __construct(PythonCrawlerLog $model)
    {
        parent::__construct($model);
    }

    public function getPaginate(int $n)
    {
        return $this->model->filter()
            ->sort()
            ->paginate($n);
    }
}
