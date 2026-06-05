<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class ProAndCon
 * @package App
 */
class ProAndCon extends Model
{

    protected $table = 'api_pros_and_cons';
    protected $fillable = ['reason', 'type', 'product_id'];

}
