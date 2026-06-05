<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DigikalaCategory extends Model
{
    protected $table = 'api_digikala_categories';
    protected $fillable = ['url', 'category', 'page'];
}
