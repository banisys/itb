<?php

namespace App\Models;

use App\Lib\Traits\ModelDateTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ticket extends Model
{
    use ModelDateTrait;

    protected $table = 'api_tickets';
    protected $fillable =
        [
            'user_id',
            'ticketing_group_id',
            'ticket_id',
            'subject',
            'status',
            'score',
            'seen',
            'code'
        ];

    public function department(): HasOne
    {
        return $this->hasOne(TicketingGroup::class, 'id', 'ticketing_group_id');
    }

    /**
     * @return BelongsTo
     */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * @param $data
     * @return void
     */
    public function setMessages($data): void
    {
        $this->messages()->create([
            'text' => $data['text'],
            'ticketing_group_id' => $this->ticketing_group_id,
            'sender_id' => $data['sender_id'] ?? null,
        ]);
    }

    /**
     * @return HasMany
     */
    public function messages(): HasMany
    {
        return $this->hasMany(TicketingMessage::class, 'ticket_id');
    }

    /**
     * @return HasOne
     */
    public function latestMessage(): HasOne
    {
        return $this->hasOne(TicketingMessage::class, 'ticket_id')->whereNull('ticketing_log_id')->latest('id');
    }
    //here
    public function logs(): HasMany
    {
        return $this->hasMany(TicketingLog::class, 'ticket_id', 'id');
    }
}
