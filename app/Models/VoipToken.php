<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class VoipToken
 * @package App
 */
class VoipToken extends Model
{

    protected $table = 'api_voip_tokens';
    protected $fillable = ['from', 'to', 'token'];

}
