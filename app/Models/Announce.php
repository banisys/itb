<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Announce
 * @package App
 */
class Announce extends Model
{

    protected $table = 'api_announces';
    protected $fillable = ['user_id', 'product_id'];

}
