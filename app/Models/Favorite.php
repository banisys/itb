<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Favorite
 * @package App
 */
class Favorite extends Model
{

    protected $table = 'api_favorites';
    protected $fillable = ['user_id', 'product_id'];

}
