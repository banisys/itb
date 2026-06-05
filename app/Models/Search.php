<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Search extends Model
{

    protected $table = 'searches';
    protected $connection = 'mysql_log';
    protected $fillable = [
        'available_columns','searched_string', 'accuracy', 'word_type', 'repetitions_count', 'multiple_repetitions_count', 'characters_count', 'parent_id',
    ];

    /**
     * @return BelongsTo
     */
    public function similarity(): BelongsTo
    {
        return $this->belongsTo(Search::class, "parent_id");
    }

    /**
     * @return BelongsToMany
     */
    public function suggestions(): BelongsToMany
    {
        return $this->belongsToMany(Search::class, 'suggestion_mistake', 'mistake_id', 'suggestion_id');
    }

    /**
     * @return BelongsToMany
     */
    public function mistakes(): BelongsToMany
    {
        return $this->belongsToMany(Search::class, 'suggestion_mistake', 'suggestion_id', 'mistake_id');
    }

    /**
     * @return BelongsTo
     */
    /*public function behavior(): BelongsTo
    {
        //return $this->belongsToMany(Search::class, 'behavior_search', 'behavior_id', 'search_id');
        return $this->belongsTo(Behavior::class);
    }*/

}
