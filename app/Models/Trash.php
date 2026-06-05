<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Trash extends Model
{

    protected $table = 'api_trash';
    protected $fillable = ['user_id', 'object', 'trashable_type'];

}
