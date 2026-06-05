<?php
namespace App\Repositories\Admin;

use App\Models\PythonBotRejectHistory;
use App\Repositories\Base\BaseRepository;

class RejectHistoryRepository extends BaseRepository
{
    public function __construct(PythonBotRejectHistory $model)
    {
        parent::__construct($model);
    }

    public function getPaginate(int $n)
    {
        return $this->model->filter()->sort()
            ->with([
                'user' => function($query){
                    $query->select('id','name','role_id');
                },
                'user.role' => function($query){
                    $query->select('id','name');
                },
                'pythonProduct' => function($query){
                    $query->select('id','product_id','site_link_id');
                },
                'pythonProduct.product' => function($query){
                    $query->select('id','name','title');
                },
                'rejectCause' => function($query){
                    $query->select('id','title','status','type');
                }
            ])
            ->paginate($n);
    }
}
