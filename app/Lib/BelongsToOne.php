<?php

namespace App\Lib;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * Class BelongsToOne
 * @package App\Lib
 */
class BelongsToOne extends BelongsToMany
{

    /**
     * @param array $models
     * @param $relation
     * @return array
     */
    public function initRelation(array $models, $relation)
    {
        foreach ($models as $model) {
            $model->setRelation($relation, null);
        }

        return $models;
    }

    /**
     * @param array $models
     * @param Collection $results
     * @param $relation
     * @return array
     */
    public function match(array $models, Collection $results, $relation)
    {
        $dictionary = $this->buildDictionary($results);

        // Once we have an array dictionary of child objects we can easily match the
        // children back to their parent using the dictionary and the keys on the
        // the parent models. Then we will return the hydrated models back out.
        foreach ($models as $model) {
            if (isset($dictionary[$key = $model->getKey()])) {
                $model->setRelation($relation, reset($dictionary[$key]) ?: null);
            }
        }

        return $models;
    }

    /**
     * @return Builder|Model|object|null
     */
    public function getResults()
    {
        if (is_null($this->getParentKey())) {
        return $this->getDefaultFor($this->parent);
        }

        return $this->query->first() ?: null;
    }

}