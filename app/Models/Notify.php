<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Notify extends Model
{

    protected $table = 'api_notifies';
    protected $fillable = ['user_id', 'notifiable_type', 'notifiable_id'];

    /**
     * @return MorphTo
     */
    public function notifiable(): MorphTo
    {
        return $this->morphTo();
    }

}
