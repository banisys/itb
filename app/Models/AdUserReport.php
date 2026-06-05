<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AdUserReport extends Model
{
    protected $guarded = [];

	const STATUS = [
		'p' => 'منتشر شده',
		'u' => 'منتشر نشده',
	];

	protected $table = 'api_ad_user_reports';

    /**
     * @return BelongsTo
     */
    public function message(): BelongsTo
    {
        return $this->belongsTo(Message::class);
    }

    /**
     * @return BelongsTo
     */
    public function ad(): BelongsTo
    {
        return $this->belongsTo(Message::class);
    }
}
