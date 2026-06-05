<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Enamad extends Model
{
    protected $fillable = [
        'domain', 'enamad', 'owner', 'approvedate', 'approvedate_gregorian',
        'expdate', 'expdate_gregorian', 'address',
        'telephone', 'geo_point', 'email',
        'answer_time', 'extra', 'more_extra',
        'api_data', 'status',
    ];

    protected $table = 'api_enamads';

    public function seller()
    {
        return $this->belongsTo(Seller::class, 'id', 'enamad_id');
    }
}
