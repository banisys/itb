<?php

namespace App\Models;

use App\Scopes\PublishedTagsScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

class Tag extends Model
{
    use UserActionsObserverableTrait;

    public $timestamps = false;
    protected $table = 'api_tags';
    protected $fillable = ['text', 'status'];

    /**
     * The "booting" method of the model.
     *
     * @return void
     */
    protected static function boot(): void
    {
        parent::boot();
        static::addGlobalScope(new PublishedTagsScope);
    }

    /**
     * @return MorphToMany
     */
    public function products(): MorphToMany
    {
        return $this->morphedByMany(Product::class, 'taggable', 'api_taggables');
    }

}
