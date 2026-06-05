<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Violation_cause extends Model
{
    protected $table = 'api_violations_causes';

    protected $fillable = [
        'name',
        'value',
    ];

}
