<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MembershipDescription extends Model
{

    protected $table = 'api_membership_descriptions';
    protected $fillable = [
        'text','type','icon','membership_id'
    ];

    /**
     * @return BelongsTo
     */
    public function membership(): BelongsTo
    {
        return $this->belongsTo(Membership::class);
    }
}
