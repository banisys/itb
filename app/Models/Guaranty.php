<?php

namespace App\Models;

use App\Lib\Traits\DeepFindTrait;
use App\Lib\Traits\ModelScopePublishedTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Support\Facades\DB;

/**
 * Class Guaranty
 * @package App\Models
 * December 11, 2023
 */
class Guaranty extends Model
{

    use UserActionsObserverableTrait;
    use DeepFindTrait;
    use ModelScopePublishedTrait;

    protected $table = 'api_guaranties';
    protected $fillable = ['name', 'company_name', 'website', 'tel', 'fax', 'address', 'alias',
        'email', 'score', 'description', 'page_title', 'meta_keywords', 'meta_description', 'users_score_count', 'score',
        'status', 'score_1_count', 'score_2_count', 'score_3_count', 'score_4_count', 'score_5_count', 'users_score_average','ip'];
    protected $appends = ['link', 'amp_link'];

    public static array $statuses = [
        ['label' => 'منتشر شده', 'value' => 'p'],
        ['label' => 'عدم انتشار', 'value' => 'u'],
        ['label' => 'آرشیو', 'value' => 'a'],
    ];

    /**
     * @return MorphMany
     */
    public function images(): MorphMany
    {
        return $this->morphMany(File::class, 'fileable');
    }

    /**
     * @return MorphOne
     */
    public function image(): MorphOne
    {
        return $this->morphOne(File::class, 'fileable');
    }

    /**
     * @return BelongsToMany
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'api_guaranty_user', 'guaranty_id', 'user_id');
    }

    /**
     * @return string|null
     */
    public function getLinkAttribute(): ?string
    {
        //return '1';
        if (!isset($this->attributes['alias']) || (isset($this->attributes['alias']) && !$this->attributes['alias'])) {
            return null;
        }

        return route('site.guaranty', ['guaranty_alias' => $this->attributes['alias']]);
    }

    /**
     * @return array|string|string[]|null
     */
    public function getHostNameAttribute(): array|string|null
    {
        if (!isset($this->attributes['website']) || (isset($this->attributes['website']) && !$this->attributes['website'])) {
            return null;
        }

        $urlinfo = parse_url($this->attributes['website']);

        return isset($urlinfo['host']) ? str_replace('www.', '', $urlinfo['host']) : '';
    }

    /**
     * @return string|null
     */
    public function getAmpLinkAttribute(): ?string
    {
        //return '2';
        if (!isset($this->attributes['alias']) || (isset($this->attributes['alias']) && !$this->attributes['alias'])) {
            return null;
        }

        return route('site.guaranty.amp', ['guaranty_alias' => $this->attributes['alias']]);
    }

    /**
     * @return HasMany
     */
    public function prices(): HasMany
    {
        return $this->hasMany(Price::class);
    }


    /**
     * @return int[]
     */
    public function getUsersScoresPercents(): array
    {
        $percents = [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0];

        if (!isset($this->attributes['score']) || !isset($this->attributes['score_1_count']) || !isset($this->attributes['score_2_count']) ||
            !isset($this->attributes['score_3_count']) || !isset($this->attributes['score_4_count']) ||
            !isset($this->attributes['users_score_count']) || !isset($this->attributes['score_5_count'])) {
            return $percents;
        }


        if ($this->attributes['users_score_count'] == 0) {
            $score = (int)ceil($this->attributes['score']);
            if ($score < 1) {
                $score = 1;
            }
            if ($score > 5) {
                $score = 5;
            }


            $percents[$score] = 100;

            return $percents;
        }


        $max = 1;
        for ($i = 1; $i <= 5; $i++) {
            if ($this->attributes['score_' . $i . '_count'] > $this->attributes['score_' . $max . '_count']) {
                $max = $i;
            }
        }
        $percents[$max] = 100;

        for ($i = 1; $i <= 5; $i++) {
            if ($i != $max) {
                $dev = $this->attributes['score_' . $max . '_count'];
                if ($dev == 0) {
                    $dev = 1;
                }

                $percents[$i] = ($this->attributes['score_' . $i . '_count'] / $dev) * 100;
            }
        }

        return $percents;
    }

    /**
     * @return void
     */
    public function reCalculateUsersScores(): void
    {
        $data = [];

        $data['users_score_count'] = 0;
        $total = 0;
        for ($i = 1; $i <= 5; $i++) {
            $data['score_' . $i . '_count'] = DB::table('api_guaranty_user')
                ->where('guaranty_id', $this->attributes['id'])
                ->where('score', $i)
                ->count();

            $data['users_score_count'] += $data['score_' . $i . '_count'];
            $total += $data['score_' . $i . '_count'] * $i;
        }

        $data['users_score_average'] = $total / $data['users_score_count'];

        $this->update($data);
    }

    /**
     * @param $query
     * @param $status
     * @return mixed
     */
    public function scopeFilterStatus($query, $status): mixed
    {
        if (in_array($status, array_column(Guaranty::$statuses, 'value'))) {
            $query->where('status', $status);
        }

        return $query;
    }

}
