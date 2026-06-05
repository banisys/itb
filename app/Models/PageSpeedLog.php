<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class PageSpeedLog
 * @package App\Models
 * November 06, 2023
 */
class PageSpeedLog extends Model
{

    protected $connection = 'mysql_log';
    protected $table = 'page_speed_logs';
    protected $fillable = [
        'url',
        'time',
        'user_id',
        'page',
        'created_at',
        'ip',
        'referer',
        'referer_google',
        'user_agent',
        'request_header'
    ];
    public $timestamps = false;
    protected $casts = ['request_header' => 'array'];

}
