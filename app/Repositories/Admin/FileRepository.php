<?php
namespace App\Repositories\Admin;

use App\Models\File;
use App\Repositories\Base\BaseRepository;

class FileRepository extends BaseRepository
{
    public function __construct(File $model)
    {
        parent::__construct($model);
    }

    public function getPaginate(int $n)
    {
        return $this->model->filter()->sort()
            ->whereIn('fileable_type',['product','content'])
            ->paginate($n);
    }
    public function sizes($model): array
    {
        return File::$sizes[$model];
    }
}
