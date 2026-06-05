<?php

namespace App\Models\Crawler;

use App\Lib\Traits\CrowlerBotTrait;
use App\Lib\Traits\ModelDateTrait;
use App\Models\Seller;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CrawlerBot extends Model
{
    use HasFactory;
    use SoftDeletes;
    use ModelDateTrait;
    use CrowlerBotTrait;

    protected $table = 'api_crawler_bots';
    protected $connection = 'mysql';
    protected $fillable = [
        'seller_id',
        'params',
        'stage',
        'status',
    ];

    protected $casts = [
        'params' => 'json',

    ];



}


