<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;


class Bank extends Model
{

    use UserActionsObserverableTrait;

    protected $table = 'api_banks';
    protected $fillable = ['name', 'owner', 'account_no', 'card_no', 'status'];


    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }
    
}
