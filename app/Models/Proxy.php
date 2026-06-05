<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Proxy extends Model
{

    protected $table = 'api_proxies';
    protected $fillable = ['type', 'ip', 'port', 'anonymity', 'country', 'city', 'region',
        'latency', 'uptime', 'enable', 'check_date'];
}
