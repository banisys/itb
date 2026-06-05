<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GoogleSuggestion extends Model
{
    protected $table = 'api_google_suggestions';
    protected $fillable = ['word'];
}
