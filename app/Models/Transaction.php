<?php

namespace App\Models;

use App\Helpers\Helper;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Vinkla\Hashids\Facades\Hashids;

class Transaction extends Model
{
	protected $guarded = [];
	protected $table = 'api_transactions';
	const CREATED_AT = 'requested_at';
	const UPDATED_AT = 'paid_at';

    /**
     * @return BelongsTo
     */
	public function ad(): BelongsTo
    {
		return $this->belongsTo(Ad::class);
	}

    /**
     * @return BelongsTo
     */
	public function user(): BelongsTo
    {
		return $this->belongsTo(User::class);
	}

    /**
     * @param $id
     * @return mixed
     */
    public function getHashidAttribute($id): mixed
    {
        return Hashids::connection('transactions')->encode($this->attributes['id']);
	}

    /**
     * @return mixed
     */
	public function getPaidAtAttribute(): mixed
    {
        return Helper::toJalali($this->attributes['paid_at']);
    }
}
