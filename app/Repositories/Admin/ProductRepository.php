<?php
namespace App\Repositories\Admin;

use App\Models\Crawler\CrawlerProduct;
use App\Models\Product;
use App\Repositories\Base\BaseRepository;

class ProductRepository extends BaseRepository
{
    public function __construct(CrawlerProduct $model)
    {
        parent::__construct($model);
    }

    public function getPaginate(int $n,array $relations = [])
    {
        return $this->model->filter()->sort()
//            ->where('status', '<>', 'a')
            ->with([
                'productDescription',
                'category' => function ($query) {
                    $query->select('id', 'name', 'parent_id', '_lft', '_rgt');
                },
                'brand' => function ($query) {
                    $query->select('id', 'name');
                },
                'creator' => function ($query) {
                    $query->select('id', 'name');
                },
                'updater' => function ($query) {
                    $query->select('id', 'name');
                },
                'image'
            ])
            ->withCount(['prices', 'nonzeroPrices', 'comments'])
            ->paginate($n);
    }

    public function getAllBySearch()
    {
        return $this->model->filter()
            ->sort()->get();
    }

    public function checkSeo($data)
    {
        return $this->model->checkSeo($data);
    }
}
