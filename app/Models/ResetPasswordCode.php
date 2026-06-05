<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResetPasswordCode extends Model
{
    protected $fillable = ['user_id', 'code','used','type'];
    protected $table = 'api_reset_password_codes';
}
