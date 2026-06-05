<?php

namespace App\Repositories;

use App\Interfaces\Repositories\BaseRepositoryInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;

class BaseRepository implements BaseRepositoryInterface
{
    public $model;

    public function __construct(string $model)
    {
        $this->model = resolve($model);
    }

    /**
     * @param int $sort
     * @param array $params
     * @return Builder
     */
    public function list(int $sort = 24, array $params = []): Builder
    {
        $query = $this->model::sortBy($sort);
        return $query;
    }

    /**
     * @param array $select
     * @param array $whereHasLike
     * @param array $where
     * @param array $whereLike
     * @param array $whereIn
     * @param array $with
     * @param array $orderBy
     * @param int|null $limit
     * @return mixed
     */
    public function findAll(array $select = [], array $whereHasLike = [], array $where = [], array $whereLike = [], array $whereIn = [], array $with = [], array $orderBy = [], int $limit = null,): mixed
    {
        /**  //  example
         * $orderBy=[
         * 'first_name'=> 'desc',
         * 'last_name'=> 'desc',
         * 'email'=> 'asc',
         * ];
         * $whereIn=[
         * 'first_name'=>['fateme','zahra'],
         * 'last_name'=>['sadeghi','saberi']
         * ];
         * $whereLike=[
         * ['first_name' => 'fatem..'],
         * ['last_name'=>'sadeg..],
         * ];
         * $whereHasLike=[
         * ['seller.user' => ['fatem..']],
         * ['seller.price'=>'sadeg..],
         * ];
         */

        /**
         * $whereLike = [
         * ['first_name' => 'fatem..', 'gender' => 'fema..'],
         * ['last_name' => 'sadeg..', 'phone' => '0936..'],
         * ];
         * $whereHasLike = [
         * [
         * 'seller.user' => [
         * ['first_name' => 'fatem..', 'gender' => 'fema..'],
         * ['last_name' => 'sadeg..', 'phone' => '0936..'],
         * ],
         * ],
         * [
         * 'seller.price' => [
         * ['first_name' => 'fatem..', 'gender' => 'fema..'],
         * ['last_name' => 'sadeg..', 'phone' => '0936..'],
         * ]
         * ],
         * ];
         * $whereHas = [
         * [
         * 'seller.user' => [
         * ['first_name' => 'fatem..'],
         * ['last_name' => 'sadeg..'],
         * ],
         * ],
         * [
         * 'seller.price' => [
         * ['first_name' => 'fatem..'],
         * ['last_name' => 'sadeg..'],
         * ]
         * ],
         * ];
         */
        
        $limit = $limit ?? (request('per_page') ?? 10);
        $where = Arr::except($where, ['page', 'per_page']);
        $query = $this->model->with($with)
            ->where($where)
            ->when(!empty($select), function ($query) use ($select) {
                $query->select($select);
            })
            ->when(!empty($whereLike), function ($query) use ($whereLike) {
                foreach ($whereLike as $arr) {
                    $query->where(function ($query) use ($arr) {
                        $num = -1;
                        foreach ($arr as $col => $value) {
                            $num++;
                            if (!$num) {
                                $query->where($col, 'LIKE', "%$value%");
                            } else {
                                $query->orWhere($col, 'LIKE', "%$value%");
                            }
                        }
                    });
                }
            })
            ->when(!empty($whereHasLike), function ($query) use ($whereHasLike) {
                foreach ($whereHasLike as $arr0) {
                    $query->where(function ($query) use ($arr0) {
                        $num = -1;
                        foreach ($arr0 as $relation => $arr1) {
                            $num++;
                            if (!$num) {
                                $query->whereHas($relation, function ($query) use ($arr1) {
                                    foreach ($arr1 as $arr2) {
                                        $query->where(function ($query) use ($arr2) {
                                            $num = -1;
                                            foreach ($arr2 as $col => $value) {
                                                $num++;
                                                if (!$num) {
                                                    $query->where($col, 'LIKE', "%$value%");
                                                } else {
                                                    $query->orWhere($col, 'LIKE', "%$value%");
                                                }
                                            }
                                        });
                                    }
                                });
                            } else {
                                $query->orWhereHas($relation, function ($query) use ($arr1) {
                                    foreach ($arr1 as $arr2) {
                                        $query->where(function ($query) use ($arr2) {
                                            $num = -1;
                                            foreach ($arr2 as $col => $value) {
                                                $num++;
                                                if (!$num) {
                                                    $query->where($col, 'LIKE', "%$value%");
                                                } else {
                                                    $query->orWhere($col, 'LIKE', "%$value%");
                                                }
                                            }
                                        });
                                    }
                                });
                            }
                        }
                    });
                }
            })
            ->when(!empty($whereIn), function ($query) use ($whereIn) {
                foreach ($whereIn as $colName => $arrayValues) {
                    $query->whereIn($colName, $arrayValues);
                }
            })
            ->when(!empty($orderBy), function ($query) use ($orderBy) {
                foreach ($orderBy as $colName => $direction) {
                    $query->orderBy($colName, $direction);
                }
            });

        if ($limit !== 0) {
            $dataSet = $query->paginate($limit);
        } else {
            $dataSet = $query->get();
        }

        return $dataSet;
    }

    /**
     * @param array $params
     * @return Model
     */
    public function store(array $params): Model
    {
        return $this->model->create($params);
    }

    /**
     * Update the specified resource.
     *
     * @param $input
     * @param $params
     * @return Model
     */
    public function update($input, $params): Model
    {
        if ($input instanceof $this->model)
            $object = $input;
        else
            $object = $this->model->findOrFail($input);

        $object->fill($params);
        $object->save();

        return $object;
    }

    /**
     * Delete a resource
     *
     * @param int $id
     * @return bool
     */
    public function delete(int $id): bool
    {
        $model = $this->model::findOrFail($id);

        return $model->delete();
    }

    /**
     * @param array $params
     * @return Model
     */
    public function updateOrStore($query, $params)
    {
        return $this->model->updateOrCreate($query, $params);
    }
}
