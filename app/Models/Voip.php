<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Voip
 * @package App
 */
class Voip extends Model
{

    protected $table = 'api_voip';
    protected $fillable = [
        'from', 'to', 'type', 'start_date_time', 'answer_date_time',
        'end_date_time', 'wait_time', 'call_time', 'status', 'filename',
        'unique_id', 'call_status'
    ];

}
