<?php

namespace App\Models;

use App\Helpers\Helper;
use Carbon\Carbon;
use Carbon\Traits\Creator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Morilog\Jalali\Jalalian;


/**
 * Class ItTakhfifBanner
 * @package App
 */
class ItTakhfifBanner extends Model
{

    protected $table = 'api_it_takhfif_banners';
    protected $fillable = ['it_takhfif_service_id', 'start_at', 'end_at', 'active', 'title', 'price',
        'price_with_discount', 'link_owner', 'link_image', 'link_title', 'in_stock'];
    protected $appends = ['start_at_fa', 'end_at_fa', 'duration', 'remain'];

    public static function boot()
    {
        parent::boot();

        static::deleting(function ($banner) {
            DB::table('api_it_takhfif_banner_page')->where('banner_id', $banner->id)->delete();
            DB::table('api_category_it_takhfif_banner')->where('banner_id', $banner->id)->delete();
            $banner->image()->delete();
        });
    }

    /**
     * @return BelongsTo
     */
    public function service(): BelongsTo
    {
        return $this->belongsTo(ItTakhfifService::class, 'it_takhfif_service_id');
    }

    /**
     * @return BelongsToMany
     */
    public function pages(): BelongsToMany
    {
        return $this->belongsToMany(Page::class, 'api_it_takhfif_banner_page', 'banner_id', 'page_id');
    }

    /**
     * @return BelongsToMany
     */
    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'api_category_it_takhfif_banner', 'banner_id', 'category_id');
    }

    /**
     * @return MorphOne
     */
    public function image(): MorphOne
    {
        return $this->morphOne(File::class, 'fileable');
    }

    /**
     * @return Collection
     */
    public function loadAssignedCategories(): Collection
    {
        $categories = $this->categories()->get(['id', 'name', 'parent_id', '_lft', '_rgt']);

        $this->attributes['assigned_categories'] = new Collection();
        foreach ($categories as $i => $category) {
            $temp = new \stdClass();
            $temp->id = $category->id;
            $temp->name = Helper::traverseName($category);
            $temp->link = $category->link;
            $this->attributes['assigned_categories']->push($temp);
        }
        return $this->attributes['assigned_categories'];
    }

    /**
     * @return Collection
     */
    public function loadAssignedPages(): Collection
    {
        $pages = $this->pages()->get(['id', 'name', 'parent_id', '_lft', '_rgt']);

        $this->attributes['assigned_pages'] = new Collection();
        foreach ($pages as $i => $page) {
            $temp = new \stdClass();
            $temp->id = $page->id;
            $temp->name = Helper::traverseName($page);
            $temp->link = $page->link;
            $this->attributes['assigned_pages']->push($temp);
        }
        return $this->attributes['assigned_pages'];
    }

    /**
     * @return string|null
     */
    public function getStartAtFaAttribute(): ?string
    {
        if (isset($this->attributes['start_at'])) {
            $this->attributes['start_at_fa'] = Jalalian::forge($this->attributes['start_at'])
                ->format('Y/m/d H:i:s');

            return $this->attributes['start_at_fa'];
        }

        return null;
    }

    /**
     * @return string|null
     */
    public function getEndAtFaAttribute(): ?string
    {
        if (isset($this->attributes['end_at'])) {
            $this->attributes['end_at_fa'] = Jalalian::forge($this->attributes['end_at'])
                ->format('Y/m/d H:i:s');

            return $this->attributes['end_at_fa'];
        }

        return null;
    }

    /**
     * @return int
     */
    public function getDurationAttribute(): int
    {
        if (isset($this->attributes['start_at']) && isset($this->attributes['end_at']) &&
            $this->attributes['start_at'] && $this->attributes['end_at']) {
            $s = new Carbon($this->attributes['start_at']);
            $e = new Carbon($this->attributes['end_at']);

            return $e->diffInDays($s);
        }

        return 0;
    }

    /**
     * @return false|float|int|null
     */
    public function getRemainAttribute(): float|bool|int|null
    {
        if (isset($this->attributes['start_at']) && isset($this->attributes['end_at']) &&
            $this->attributes['start_at'] && $this->attributes['end_at']) {
            $now = Carbon::now();
            $s = new Carbon($this->attributes['start_at']);
            $e = new Carbon($this->attributes['end_at']);

            if ($now->timestamp < $s->timestamp) {
                return false;
            }

            $d = $now->diffInDays($e);
            return $now->timestamp > $e->timestamp ? -$d : $d;
        }

        return null;
    }

    /**
     * @param $categories
     */
    public function syncCategories($categories)
    {
        $val = [];
        foreach ($categories as $i => $category) {
            $val[] = $category['id'];
        }

        DB::table('api_category_it_takhfif_banner')
            ->where('banner_id', $this->attributes['id'])
            ->delete();

        $this->categories()->sync($val);
    }

    /**
     * @param $pages
     */
    public function syncPages($pages)
    {
        $val = [];
        foreach ($pages as $i => $page) {
            $val[] = $page['id'];
        }

        DB::table('api_it_takhfif_banner_page')
            ->where('banner_id', $this->attributes['id'])
            ->delete();

        $this->pages()->sync($val);
    }

    /**
     * @return float|int
     */
    public function durationSeconds(): float|int
    {
        if (isset($this->attributes['start_at']) && isset($this->attributes['end_at']) &&
            $this->attributes['start_at'] && $this->attributes['end_at']) {
            $s = new Carbon($this->attributes['start_at']);
            $e = new Carbon($this->attributes['end_at']);

            $this->attributes['duration_seconds'] = $e->diffInSeconds($s);
            return $this->attributes['duration_seconds'];
        }

        return 0;
    }

    /**
     * @return float|int|string
     */
    public function endAtSeconds(): float|int|string
    {
        if (isset($this->attributes['end_at']) && $this->attributes['end_at']) {
            $e = new Carbon($this->attributes['end_at']);

            $this->attributes['end_at_seconds'] = $e->timestamp;
            return $this->attributes['end_at_seconds'];
        }

        return 0;
    }

    /**
     * @return array|string[]|null
     */
    public function analytics(): ?array
    {
        if (isset($this->attributes['link_owner']) && isset($this->attributes['link_image']) && isset($this->attributes['link_title']) &&
            $this->attributes['link_owner'] && $this->attributes['link_image'] && $this->attributes['link_title']) {
            $this->attributes['analytics'] = [
                'Green' => parse_url($this->attributes['link_title'])['host'] . '-Green',
                'Orange' => parse_url($this->attributes['link_owner'])['host'] . '-Orange',
                'Image' => parse_url($this->attributes['link_image'])['host'] . '-Image',
            ];

            return $this->attributes['analytics'];
        }

        return null;
    }
}
