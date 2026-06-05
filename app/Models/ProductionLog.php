<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Action
 * @package App\Models
 */
class ProductionLog extends Model
{

    protected $table = 'api_production_logs';

    protected $fillable = [
        'stage',
        'last_now',
        'start_at',
        'end_at',
        'duration',
        'attempts',
        'version',
        'processing',
    ];

}
