<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

class CategoryCField extends Pivot
{

    protected $table = 'api_category_cfield';

    /**
     * @return BelongsTo
     */
    public function cField(): BelongsTo
    {
        return $this->belongsTo(CField::class, 'cfield_id');
    }

}
