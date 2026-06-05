<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Class CfieldGCfield
 * @package App
 */
class CfieldGCfield extends Pivot
{

    protected $table = 'api_cfield_g_cfield';
    protected $fillable = [
        'id',
        'cfield_id',
        'g_cfield_id',
        //'parent_id',
        'filter_status',
        'type',
        'unit_zero_equal',
        'unit_group_id',
        'ordering',
        'icon',
        'shortname',
        'value_rtl',
        'shortvalue_rtl',
        'unit_show_type',
        'unit_with_space',
        'indicator_unit_id',
        'boolean_zero_equal',
        'boolean_one_equal',
        'string_values_type',
        'string_value_rtl',
        'attr_logs',
        'string_multiple'
    ];
    public $timestamps = false;

    /**
     * @return HasOne
     */
    public function gCField(): HasOne
    {
        return $this->hasOne(GCfield::class, 'id','g_cfield_id');
    }

    /**
     * @return BelongsTo
     */
    public function cfield(): BelongsTo
    {
        return $this->belongsTo(CField::class, 'cfield_id');
    }

    /**
     * @return BelongsTo
     */
    public function indicatorUnit(): BelongsTo
    {
        return $this->belongsTo(Unit::class, 'indicator_unit_id');
    }


    /**
     * @return HasMany
     */
    public function unitGroups(): HasMany
    {
        return $this->hasMany(CGCFieldUnitGroup::class, 'cfield_g_cfield_id', 'id');
    }

    /**
     * @return BelongsToMany
     */
    public function values(): BelongsToMany
    {
        return $this->belongsToMany(CFieldValue::class, 'api_cfield_g_cfield_cfiled_value', 'cfield_g_cfield_id', 'c_field_value_id');
    }
}
