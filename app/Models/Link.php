<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\URL;

class Link extends Model
{

    use UserActionsObserverableTrait;

    protected $table = 'api_links';
    protected $fillable = ['link_category_id', 'title', 'url', 'ordering', 'status'];

    /**
     * @return BelongsTo
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(LinkCategory::class, 'link_category_id');
    }

    /**
     * @return string
     */
    public function getUrlAttribute(): string
    {
        $this->attributes['url'] = URL::to($this->attributes['url']);
        return $this->attributes['url'];
    }

    /**
     * @param $value
     * @return void
     */
    public function setUrlAttribute($value): void
    {
        $this->attributes['url'] = str_replace(URL::to('/') . '/', '', $value);
    }

}
