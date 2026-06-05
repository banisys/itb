<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class PricesSnapshot
 * @package App\Models
 */
class PricesSnapshot extends Model
{

    protected $connection = 'mysql_log';
    protected $table = 'prices_snapshots';
    protected $fillable = ['product_id', 'max', 'min', 'date', 'avg', 'created_at', 'updated_at'];

}
