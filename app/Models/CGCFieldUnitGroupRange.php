<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CGCFieldUnitGroupRange extends Model
{
    protected $table = 'api_cgcfield_unit_group_ranges';
    protected $fillable =
        [
            'unit_id',
            'ordering',
            'min',
            'max',
            'cgcfield_unit_group_id'
        ];
}
