<?php

namespace App\Lib\Traits;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Trait DeepFindTrait
 * @package App\Lib\Traits
 */
trait DeepFindTrait
{

    public static function deepFind1(array $fields, array $matchFields, string $search): Collection|array
    {
        $matchFields = join(', ', $matchFields);

        return self::query()
            ->select($fields)
            ->selectRaw('MATCH(' . $matchFields . ') AGAINST (\'' . $search . '\') AS priority')
            ->whereRaw('MATCH(' . $matchFields . ') AGAINST (\'' . $search . '\' IN BOOLEAN MODE)')
            ->orderBy('priority', 'desc')
            ->take(5)
            ->get();
    }


    /**
     * @param array $fields
     * @param array $matchFields
     * @param string $search
     * @param int $count
     * @return LengthAwarePaginator|null
     */
    public static function deepFind(array $fields, array $matchFields, string $search, int $count = 5): ?LengthAwarePaginator
    {
        $result = null;

        $getQ = function ($source, $pat){
            $result = '';

            for ($i = 0; $i < strlen($pat); $i++) {
                if ($pat[$i]) {
                    $result = $result . '+' . $source[$i] . ' ';
                }
            }

            return trim($result);
        };

        $query = function () use ($fields) {
            return self::query()->select($fields);
        };

        // clean search ans explode as an array
        $temp = str_replace(['-'], [' '], $search);
        $temp = explode(' ', $temp);


        // make a list of all strings for search
        $search = [];
        foreach ($temp as $i => $q) {
            if (mb_strlen($q) > 1) {
                $search[] = $q;
            }
        }

        //dd($search);

        $cnt = pow(2, count($search)) - 1;

        $pattern = [];
        for ($i = $cnt; $i > 0; $i--) {
            $temp = sprintf("%0" . count($search) . "d", decbin($i));

            $len = 0;
            for ($j = 0; $j < strlen($temp); $j++) {
                $len = $len + $temp[$j];
            }

            $pattern[$len][] = $temp;
        }

        $matchFields = join(', ', $matchFields);
        foreach ($pattern as $n => $pats) {
            foreach ($pats as $i => $pat) {
                $q = $getQ($search, $pat);

                $items = $query()
                    ->whereRaw('MATCH(' . $matchFields . ') AGAINST (\'' . $q . '\' IN BOOLEAN MODE)')
                    ->take($count)
                    ->get();

                $result = new LengthAwarePaginator($items, $items->count(), 10);


                if ($result->total()) {
                    //dd($q);
                    break;
                }
            }

            if ($result && $result->total()) {
                break;
            }
        }


        return $result;
    }

}
