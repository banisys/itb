<?php

namespace App\Models;

use App\Lib\Traits\ModelDateTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class TicketingMessage extends Model
{
    use ModelDateTrait;

    protected $table = 'api_ticketing_messages';
    protected $fillable = [
        'text',
        'ticket_id',
        'sender_id',
        'ticketing_group_id',
        'ticketing_log_id',
    ];

    /**
     * @return BelongsTo
     */
    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    /**
     * @return BelongsTo
     */
    public function ticketingLog(): BelongsTo
    {
        return $this->belongsTo(TicketingLog::class, 'ticketing_log_id');
    }

    /**
     * @return BelongsTo
     */
    public function ticketingGroup(): BelongsTo
    {
        return $this->belongsTo(TicketingGroup::class, 'ticketing_group_id');
    }
}
