<?php

namespace App\Repositories\Admin;

use App\Models\SalesExpertStore;
use App\Repositories\Base\BaseRepository;

class SalesExpertStoreRepository extends BaseRepository
{
    public function __construct(SalesExpertStore $model)
    {
        parent::__construct($model);
    }

    public function getPaginate(int $n, $storeId)
    {
        return $this->model
            ->with(['salesExpert'])
            ->where('store_id', $storeId)
            ->orderBy('id', 'desc')
            ->paginate($n);
    }

    public function getAllBySearch()
    {
        return $this->model->filter()->get();
    }
}
