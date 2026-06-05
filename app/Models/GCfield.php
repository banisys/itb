<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * Class GCfield
 * @package App
 */
class GCfield extends Model
{

    protected $table = 'api_g_cfields';
    protected $fillable = ['ordering', 'label', 'name', 'category_id', 'nickname'];

    /**
     * @return BelongsTo
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * @return BelongsToMany
     */
    public function cfields(): BelongsToMany
    {
        return $this->belongsToMany(CField::class, 'api_cfield_g_cfield', 'g_cfield_id',
            'cfield_id')->withPivot('ordering');
    }

}
