<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


/**
 * Class SbMapAttribute
 * @package App
 */
class SbMapAttribute extends Model
{


    protected $table = 'api_sb_map_attributes';
    protected $fillable = ['sb_bot_id', 'attribute_id', 'attribute_name', 'attribute_type', 'cfield_id'];
    public $timestamps = false;


    /**
     * @return BelongsTo
     */
    public function sbBot(): BelongsTo
    {
        return $this->belongsTo(SbBot::class);
    }

}
