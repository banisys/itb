<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CGCFieldUnitGroup extends Model
{
    protected $table = 'api_cgcfield_unit_group';

    protected $fillable =
        [
            'unit_group_id',
            'cfield_g_cfield_id',
            'indicator_unit_id',
            'unit_show_type',
            'unit_zero_equal',
            'unit_with_space',
        ];

    protected $appends = ['name'];

    /**
     * @return BelongsToMany
     */
    public function units(): BelongsToMany
    {
        return $this->belongsToMany(Unit::class, 'api_cgcfield_unit_group_unit', 'cgcfield_unit_group_id', 'unit_id');
    }

    /**
     * @return HasMany
     */
    public function ranges(): HasMany
    {
        return $this->hasMany(CGCFieldUnitGroupRange::class, 'cgcfield_unit_group_id', 'id');
    }

    /**
     * @return string
     */
    public function getNameAttribute(): string
    {
        $unit_group = UnitGroup::find($this->unit_group_id);
        if ($unit_group) {
            return $unit_group->name;
        } else {
            return '';
        }
    }
}
