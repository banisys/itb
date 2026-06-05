<?php

namespace App\Models\Crawler;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CrawlerRejectProduct extends Model
{
    use HasFactory;

    protected $table = 'crawler_reject_product';
    protected $connection = 'mysql';
    protected $fillable = [
        'crawler_product_id',
        'status',
        'comment',
    ];
}
