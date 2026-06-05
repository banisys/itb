<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

    class UserProductBookmark extends Model

{
    protected $table = 'api_user_product_bookmark';
    protected $fillable = ['product_id', 'user_id'];


}
