<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * Class CFieldProduct
 * @package App
 */
class CFieldProduct extends Pivot
{

    protected $table = 'api_cfield_product';
    protected $fillable =
        [
            'value',
            'cfield_id',
            'g_cfield_id',
            'product_id',
            'unit_id',
            'unit_value',
            'boolean_status',
            'string_value_rtl',
            'string_value',
        ];


    public function product(): HasOne
    {
        return $this->hasOne(Product::class, 'id','product_id');
    }

    /**
     * @return BelongsToMany
     */
    public function cFieldValues(): BelongsToMany
    {
        return $this->belongsToMany(CFieldValue::class, 'api_c_field_value_c_field_product', 'c_field_product_id', 'c_field_value_id');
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
    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class, 'unit_id');
    }
}
