<?php

namespace App\Repositories\Admin;

use App\Models\Comment;
use App\Repositories\Base\BaseRepository;

class CommentRepository extends BaseRepository
{
    public function __construct(Comment $model)
    {
        parent::__construct($model);
    }

    public function getPaginate(int $n)
    {
        return $this->model->filter()
            ->with([
                'user.role' => function ($query) {
                    $query->select(['id', 'name']);
                }
            ])
            ->withCount(['children'])->paginate($n);
    }
}
