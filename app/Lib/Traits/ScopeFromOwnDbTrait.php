<?php

namespace App\Lib\Traits;

use Illuminate\Support\Facades\Config;

/**
 * Trait ScopeFromOwnDbTrait
 * @package App\Lib\Traits
 */
trait ScopeFromOwnDbTrait
{

    /**
     * @param $query
     */
    public function scopeFromOwnDb($query)
    {
        $connection = $this->connection;
        $table_name = $this->table;
        $db_name = Config::get('database.connections.' . $connection . '.database');
        $prefix = Config::get('database.connections.' . $connection . '.prefix');

        $pre = 'wp_' === $prefix ? '' : 'wp_';

        $query->fromRaw('`' . $db_name . '`.`' . $prefix . $table_name . '` as ' . $pre . $table_name);
    }

}
