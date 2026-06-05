<?php

namespace App\Models;

use App\Lib\Traits\BelongsToOneTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * Class WPost
 * @package App\Models
 */
class WPost extends Model
{

    use BelongsToOneTrait;


    protected $table = 'posts';
    protected $connection = 'mysql_mag';
    protected $appends = ['image', 'link'];
    protected $fillable = ['post_content'];
    public $timestamps = false;

    /**
     * @return BelongsToMany
     */
    public function terms(): BelongsToMany
    {
        return $this->belongsToMany(WTag::class, 'term_relationships',
            'object_id', 'term_taxonomy_id', 'ID', 'term_id')
            ->join('term_taxonomy', 'term_taxonomy.term_taxonomy_id', '=', 'term_relationships.term_taxonomy_id');
    }

    /**
     * @return BelongsToMany
     */
    public function tags(): BelongsToMany
    {
        return $this->terms()->where('term_taxonomy.taxonomy', 'post_tag');
    }

    /**
     * @return BelongsToMany
     */
    public function categories(): BelongsToMany
    {
        return $this->terms()->where('term_taxonomy.taxonomy', 'category');
    }

    /**
     * @return BelongsTo
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(WUser::class, 'post_author', 'ID');
    }


    /**
     * @return BelongsToMany
     */
    public function featureImages(): BelongsToMany
    {
        return $this->BelongsToMany(WPost::class, 'postmeta', 'post_id', 'meta_value', 'ID')
            ->where('meta_key', '_thumbnail_id');
    }

    /**
     * @return string
     */
    public function getImageAttribute(): string
    {
        $this->attributes['image'] = '';
        if (function_exists('get_the_post_thumbnail_url')) {
            $this->attributes['image'] = get_the_post_thumbnail_url($this->ID, 'thumbnail');
        }

        return $this->attributes['image'];
    }

    /**
     * @return string
     */
    public function getLinkAttribute(): string
    {
        $this->attributes['link'] = '';
        if (function_exists('get_the_permalink')) {
            $this->attributes['link'] = get_the_permalink($this->ID);
        }

        return $this->attributes['link'];
    }

}
