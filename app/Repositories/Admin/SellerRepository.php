<?php
namespace App\Repositories\Admin;

use App\Models\Seller;
use App\Repositories\Base\BaseRepository;

class SellerRepository extends BaseRepository
{
    public function __construct(Seller $model)
    {
        parent::__construct($model);
    }

    public function getPaginate(int $n)
    {
        return $this->model->filter()
            ->with([
                'user.city.state',
                'user.bot',
                'user.membershipService',
                'user.activeMembershipService',
                'enamad'
            ])
            ->sort()
            ->paginate($n);
    }

    public function getAllBySearch()
    {
        return $this->model->filter()->get();
    }
}
