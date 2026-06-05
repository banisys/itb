<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class SbBotLog
 * @package App
 */
class SbBotLog extends Model
{
    protected $table = 'api_sb_bot_logs';
    protected $fillable = ['admin_id', 'sb_bot_id', 'text'];

    /**
     * @return BelongsTo
     */
    public function admin(): BelongsTo
    {
    	return $this->belongsTo(User::class, 'admin_id');
    }
}
