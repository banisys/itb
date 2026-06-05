<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class SbCategory
 * @package App
 */
class SbCategory extends Model
{


    protected $table = 'api_sb_categories';
    protected $fillable = ['user_id', 'external_category_id', 'name'];


    /**
     * @return BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }


}
