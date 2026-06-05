<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactSubject extends Model
{
    protected $table = 'api_contact_subjects';
    protected $fillable = ['title','status'];
}
