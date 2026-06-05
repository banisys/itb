<?php

namespace App\Repositories\Admin;

use App\Models\Price;
use App\Repositories\Base\BaseRepository;

class PriceRepository extends BaseRepository
{
    public function __construct(Price $model)
    {
        parent::__construct($model);
    }

    public function getPaginate(int $n, array $relations = [], $productId)
    {
        return $this->model
            ->filter()
            // ->sort()
            ->with($relations)
            ->where('product_id', $productId)
            ->paginate($n);
    }
}
