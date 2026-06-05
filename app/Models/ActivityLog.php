<?php

namespace App\Models;

use App\Lib\Traits\ModelDateTrait;
use Illuminate\Database\Eloquent\Model;

/**
 * Class ActivityLog
 * @package App\Models
 * January 08, 2024
 */
class ActivityLog extends Model
{

    use ModelDateTrait;

    protected $connection = 'mysql_log';
    protected $table = 'activity_logs';
    protected $fillable = [
        'log_name',
        'description',
        'subject_type',
        'event',
        'subject_id',
        'causer_type',
        'causer_id',
        'properties',
        'batch_uuid'
    ];
    protected $casts = ['properties' => 'array'];

}
