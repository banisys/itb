<?php
namespace App\Repositories\Admin;

use App\Models\Category;
use App\Repositories\Base\BaseRepository;

class CategoryRepository extends BaseRepository
{

    /**
     * @param Category $model
     */
    public function __construct(Category $model)
    {
        parent::__construct($model);
        $this->model = $model;
    }

    public function getPaginate(int $n)
    {
        return $this->model
            ->filter()
            ->with(['parent'])
            ->withCount(['children','products'])
            ->paginate($n);
    }

    public function getMainCategories($id)
    {
        return $this->model->select('name','id','parent_id')
            ->where('id','<>',$id)
            ->whereNull('parent_id')
            ->with('children')
            ->get();
    }
}
