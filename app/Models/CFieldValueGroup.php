<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CFieldValueGroup extends Model
{
    protected $table = 'api_c_field_value_groups';
    protected $fillable = ['name'];
}
