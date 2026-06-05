<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Unit extends Model
{
    protected $table = 'api_units';
    protected $fillable = ['name', 'symbol', 'indicator', 'factor', 'unit_group_id'];

    /**
     * @return BelongsTo
     */
    public function unitGroup(): BelongsTo
    {
        return $this->belongsTo(UnitGroup::class, 'unit_group_id');
    }
}
