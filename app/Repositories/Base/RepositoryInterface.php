<?php

namespace App\Repositories\Base;

interface RepositoryInterface
{
    /**
     * @param string $key
     * @param $value
     * @param bool $withTrashed
     * @return mixed
     */
    public function exists(string $key, $value, bool $withTrashed = false) : bool;

    /**
     * @param string $attr_name
     * @param mixed $attr_value
     * @param array $relations
     * @param bool $withTrashed
     * @param array $selects
     * @return mixed
     */
    public function getByAttribute(
        string $attr_name,
               $attr_value,
        array $relations = [],
        bool $withTrashed = false,
        array $selects = []
    ): mixed;

    /**
     * @param array $inputs
     * @return mixed
     */
    public function store(Array $inputs): mixed;

    /**
     * @param $id
     * @param array $relations
     * @param bool $withTrashed
     * @param array $selects
     * @return mixed
     */
    public function getById($id, array $relations = [], bool $withTrashed = false, array $selects = []): mixed;

    /**
     * @param $key
     * @param $value
     * @param array $relations
     * @param bool $withTrashed
     * @param array $selects
     * @return mixed
     */
    public function search($key, $value, array $relations = [], bool $withTrashed = false, array $selects = []): mixed;

    /**
     * @param array $relations
     * @param bool $withTrashed
     * @param array $selects
     * @return mixed
     */
    public function getAll(array $relations = [], bool $withTrashed = false, array $selects = []): mixed;

    /**
     * @param bool $withTrashed
     * @return mixed
     */
    public function countAll(bool $withTrashed = false): mixed;

    /**
     * @param $key
     * @return mixed
     */
    public function getAllSelectable($key): mixed;

    /**
     * @param $id
     * @param array $inputs
     * @return mixed
     */
    public function update($id, Array $inputs): mixed;

    /**
     * @param $id
     * @return bool
     */
    public function destroy($id): bool;

    /**
     * @return bool
     */
    public function destroyAll(): bool;

    /**
     * @param $id
     * @return bool
     */
    public function forceDelete($id): bool;

    /**
     * @param $id
     * @return bool
     */
    public function restore($id): bool;

    /**
     * @param array $ids
     * @return mixed
     */
    public function destroyByIds(array $ids): mixed;

    /**
     * @param array $ids
     * @param $status
     * @return mixed
     */
    public function updateAllStatus(array $ids, $status): mixed;

    /**
     * @param array $ids
     * @return mixed
     */
    public function destroyAllSelected(array $ids): mixed;
}
