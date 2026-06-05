<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CacheKey extends Model
{

    protected $table = 'api_cache_keys';
    protected $fillable = ['key', 'type', 'page_id'];
    public $timestamps = false;

    /**
     * @param $data
     * @deprecated
     *
     * 1397-07-20 - This method is usefull but can decrease performance.
     *
     */
    public static function createIfNotExists($data)
    {
        if (!self::where('key', $data['key'])->first())
            self::create($data);
    }

    /**
     * @return BelongsTo
     */
    public function page(): BelongsTo
    {
        return $this->belongsTo(Page::class);
    }

}
