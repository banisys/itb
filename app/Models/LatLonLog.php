<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LatLonLog extends Model
{
    protected $table = 'api_lat_lon_logs';
    protected $fillable = ['lat', 'lon', 'zoom', 'seller_id', 'status', 'description', 'checked_at', 'created_at'];

    /**
     * @return BelongsTo
     */
    public function seller(): BelongsTo
    {
        return $this->belongsTo(Seller::class);
    }
}
