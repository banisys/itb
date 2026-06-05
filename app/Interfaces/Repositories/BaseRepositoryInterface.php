<?php

namespace App\Interfaces\Repositories;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;


interface BaseRepositoryInterface
{
    /**
     * @param int $sort
     * @param array $params
     * @return Builder
     */
    public function list(int $sort = 24, array $params = []): Builder;

    /**
     * @param array $select
     * @param array $whereLikeQ
     * @param array $where
     * @param array $whereLike
     * @param array $whereIn
     * @param array $with
     * @param array $orderBy
     * @param int $limit
     * @return mixed
     */
    public function findAll(array $select = [], array $whereHasLike = [], array $where = [], array $whereLike = [], array $whereIn = [], array $with = [], array $orderBy = [], int $limit = 10);


    /**
     * @param array $params
     * @return Model
     */
    public function store(array $params): Model;

    /**
     * Update the specified resource.
     *
     * @param $input
     * @param $params
     * @return Model
     */
    public function update($input, $params): Model;

    /**
     * Delete a resource
     *
     * @param int $id
     * @return bool
     */
    public function delete(int $id): bool;

    public function updateOrStore($query, $params);
}
