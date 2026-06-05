<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FooterItem extends Model
{
    protected $table = 'api_footer_items';
    protected $fillable = ['position', 'title', 'link', 'count_based_on'];
}
