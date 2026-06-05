<?php

namespace App\Models;

use App\Lib\Traits\ModelDateTrait;
use Illuminate\Database\Eloquent\Model;

class TempUser extends Model
{
    use ModelDateTrait;
    protected $table = 'api_temp_users';
    protected $fillable =
        [
            'mobile',
            'email',
            'mobile_activation_code',
            'email_activation_code',
            'mobile_activation_sent_at',
            'email_activation_sent_at'
        ];
}
