<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class ApiSetting extends Model
{
    protected $table = 'api_api_settings';

    protected $fillable = ['content', 'name'];

    /**
     * @return array|mixed
     */
    public function getContentAttribute(): mixed
    {
        if (!$this->attributes['content']) {
            return [];
        } else {
            return json_decode($this->attributes['content'], true);
        }
    }

    /**
     * @return MorphMany
     */
    public function shortcuts(): MorphMany
    {
        return $this->morphMany(File::class, 'fileable')->
            where('ordering', 1);
    }
}
