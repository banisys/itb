<?php
namespace App\Repositories\Admin;

use App\Models\Product;
use App\Repositories\Base\BaseRepository;

class EnamadRepository extends BaseRepository
{
    public function __construct(Product $model)
    {
        parent::__construct($model);
    }

    public function getPaginate(int $n)
    {
        return $this->model->filter()->paginate($n);
    }

    public function getAllBySearch()
    {
        return $this->model->filter()->get();
    }
}
