<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TicketingGroup extends Model
{
    protected $table = 'api_ticketing_groups';
    protected $fillable = [
        'name',
        'status'
    ];

    /**
     * @return BelongsToMany
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'api_ticketing_group_user', 'ticketing_group_id', 'user_id');
    }

    /**
     * @return HasMany
     */
    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class, 'ticketing_group_id', 'id');
    }
}
