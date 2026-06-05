<?php
namespace App\Repositories\Admin;

use App\Models\PythonBotForceSeller;
use App\Repositories\Base\BaseRepository;

class ForceSellerRepository extends BaseRepository
{
    public function __construct(PythonBotForceSeller $model)
    {
        parent::__construct($model);
    }

    public function getPaginate(int $n,array $relations = [])
    {
        return $this->model->filter()->sort()->with([
            'seller' => function($query){
                $query->select('website','store_name','id','user_id');
            },
            'seller.user' => function($query){
                $query->select('name','id','role_id');
            }
        ])->paginate($n);
    }

    public function getAllBySearch()
    {
        return $this->model->filter()->sort()->get();
    }
}
