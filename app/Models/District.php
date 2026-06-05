<?php

namespace App\Models;

use App\Scopes\PublishedDistrictsScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class District extends Model
{
	protected $table = 'api_districts';
	/**
	 * The "booting" method of the model.
	 *
	 * @return void
	 */
	protected static function boot(): void
    {
	    parent::boot();
	    static::addGlobalScope(new PublishedDistrictsScope);
	}

    /**
     * @return BelongsTo
     */
    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class)->where('status', 'p');
    }
}
