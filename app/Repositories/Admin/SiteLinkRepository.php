<?php
namespace App\Repositories\Admin;

use App\Models\PythonBotSiteLink;
use App\Repositories\Base\BaseRepository;

class SiteLinkRepository extends BaseRepository
{
    public function __construct(PythonBotSiteLink $model)
    {
        parent::__construct($model);
    }

    public function getPaginate(int $n)
    {
        return $this->model->filter()->sort()
            ->with([
                'pythonBot' => function($query){
                    $query->select('user_id','id','is_ssr');
                },
                'pythonBot.user' => function($query){
                    $query->select('name','id');
                },
                'pythonBot.user.seller' => function($query){
                    $query->select('store_name','id','user_id','website');
                }
            ])
            ->paginate($n);
    }
}
