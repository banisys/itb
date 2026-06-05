<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TopBanner extends Model
{
    protected $table = 'api_top_banners';
    protected $fillable = [
        'desktop_jpg_url', 'link','alt',
        'title','status','mobile_jpg_url',
        'desktop_webp_url','mobile_webp_url',
        'back_color'
    ];
}
