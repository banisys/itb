<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;

class Widgettype extends Module
{

    protected $table = 'api_widgettypes';
    protected $fillable = ['name', 'label'];
    public $timestamps = false;

    /**
     * @return HasMany
     */
    public function widgets(): HasMany
    {
        return $this->hasMany(Widget::class);
    }

    /**
     * @return mixed
     */
    public function getParamsAttribute(): mixed
    {
        return json_decode($this->attributes['params']);
    }

}
