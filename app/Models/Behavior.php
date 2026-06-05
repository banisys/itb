<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * Class Behavior
 * @package App\Models
 */
class Behavior extends Model
{

    protected $table = 'behaviors';
    protected $connection = 'mysql_log';
    protected $fillable = [
        'product_id', 'name', 'title', 'page_title', 'meta_keywords', 'meta_description'
    ];

    /**
     * @return BelongsToMany
     */
    public function searches(): BelongsToMany
    {
        return $this->belongsToMany(Search::class, 'behavior_search', 'behavior_id', 'search_id');
    }

}
