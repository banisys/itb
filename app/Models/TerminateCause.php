<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TerminateCause extends Model
{
    protected $table = 'api_terminate_causes';
    protected $fillable = ['title', 'status'];
}
