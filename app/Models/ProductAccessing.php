<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class ProductAccessing
 * @package App\Models
 */
class ProductAccessing extends Model
{

    protected $connection = 'mysql_log';
    protected $table = 'product_accessing';
    protected $fillable = ['product_id', 'user_id', 'created_at'];
    public $timestamps = false;

}
