<?php
namespace App\Repositories\Admin;

use App\Models\Faq;
use App\Repositories\Base\BaseRepository;

class FaqRepository extends BaseRepository
{
    public function __construct(Faq $model)
    {
        parent::__construct($model);
    }

    public function getPaginate(int $n)
    {
        return $this->model->filter()
            ->sort()
            ->paginate($n);
    }
    public function getProductFaqs($productId)
    {
        return $this->model->where('product_id', $productId)->get();
    }
}
