<?php

namespace App\Models;

use App\Lib\Traits\ModelDateTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class TicketingLog extends Model
{
    use ModelDateTrait;

    protected $table = 'api_ticketing_logs';
    protected $fillable =
        [
            'explain',
            'user_id',
            'ticketing_group_id',
            'ticket_id',
            'status',
            'type'
        ];

    /**
     * @return BelongsTo
     */
    public function changer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * @return HasOne
     */
    public function department(): HasOne
    {
        return $this->hasOne(TicketingGroup::class, 'id', 'ticketing_group_id');
    }
}
