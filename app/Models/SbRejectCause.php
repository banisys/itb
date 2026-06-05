<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


/**
 * Class SbRejectCause
 * @package App
 */
class SbRejectCause extends Model
{


    protected $table = 'api_sb_reject_causes';
    protected $fillable = ['text', 'type', 'sb_product_id'];


    /**
     * @return BelongsTo
     */
    public function sbProduct(): BelongsTo
    {
        return $this->belongsTo(SbProduct::class, 'sb_product_id');
    }


}
