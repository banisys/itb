<?php

namespace App\Models;

use App\Models\WPost;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class WCategory extends Model
{

    protected $table = 'terms';
    protected $connection = 'mysql_mag';

    /**
     * @return BelongsToMany
     */
    public function posts(): BelongsToMany
    {
        return $this->belongsToMany(WPost::class, 'term_relationships',
            'term_taxonomy_id', 'object_id', 'term_id', 'ID')
            ->where('post_type', 'post')
            ->where('post_status', 'publish');
    }

}
