<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustomLog extends Model
{
    protected $table = 'api_custom_logs';

    protected $fillable = ['loggable_id', 'loggable_type', 'user_id','old_data','new_data','event'];

    /**
     * @return BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

}
