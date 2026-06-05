<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DigikalaProduct extends Model
{
    protected $table = 'api_digikala_products';
    protected $fillable = ['digi_id', 'title_fa', 'title_en', 'url', 'json_data'];
}
