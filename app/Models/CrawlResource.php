<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CrawlResource extends Model
{
    protected $table = 'api_crawl_resources';
    protected $fillable = ['website', 'params'];

    public function categories()
    {
        return $this->belongsToMany(Category::class, 'api_category_crawl_resource');
    }
}
