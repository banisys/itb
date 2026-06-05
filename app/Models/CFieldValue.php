<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class CFieldValue extends Model
{
    protected $table = 'api_c_field_values';
    protected $fillable = ['value', 'rtl'];

    /**
     * @return BelongsToMany
     */
    public function groups(): BelongsToMany
    {
        return $this->belongsToMany(CFieldValueGroup::class, 'api_c_field_value_group_c_field_value', 'c_field_value_id', 'c_field_value_group_id');
    }
}
