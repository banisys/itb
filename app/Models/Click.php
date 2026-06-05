<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Click extends Model
{
    protected $table = 'api_clicks';
    protected $fillable = ['product_id', 'ip', 'count'];
}
