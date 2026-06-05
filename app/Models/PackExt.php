<?php

namespace App\Models;


class PackExt
{

    public $chunks = [];

    /**
     * Pack constructor.
     * @param $list
     * @param $group
     * @param $chunk
     * @param $per_group
     */
    public function __construct($list, $group, $chunk, $per_group)
    {
        $groupList = [];
        foreach ($list as $i => $item) {
            $groupList[$item->{$group}][] = $item;
        }

        $collections = [];
        $n = 0;
        $c = 0;
        $next = false;
        while (count($groupList)) {
            foreach ($groupList as $user_id => $list) {
                $k = 0;
                foreach ($list as $i => $id) {
                    if ($k === $per_group) {
                        break;
                    }

                    if ($next === true) {
                        $n++;
                        $next = false;
                    }

                    if ($c > $chunk) {
                        $n++;
                        $c = 0;
                    }

                    $collections[$n][] = $id;
                    unset($groupList[$user_id][$i]);
                    if (!count($groupList[$user_id])) {
                        unset($groupList[$user_id]);
                    }
                    $k++;
                    $c++;
                }
            }
            $next = true;
        }

        $this->chunks = $collections;
    }

}
