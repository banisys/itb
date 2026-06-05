<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Stop_word extends Model
{
    protected $table = 'api_stop_words';
    protected $fillable = ['word', 'type',];
    public $timestamps = false;
}
