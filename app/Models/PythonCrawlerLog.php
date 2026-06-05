<?php

namespace App\Models;

use App\Helpers\Helper;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PythonCrawlerLog extends Model
{
    protected $table = 'crawler_logs';
    protected $connection = 'mysql_log';
    protected $fillable = ['cause', 'site_link_id', 'store','url','bot_id'];

    /**
     * @return BelongsTo
     */
    public function siteLink(): BelongsTo
    {
        return $this->belongsTo(PythonBotSiteLink::class,'site_link_id');
    }

    /**
     * @return BelongsTo
     */
    public function pythonBot(): BelongsTo
    {
        return $this->belongsTo(PythonBot::class,'bot_id');
    }

    /**
     * @return string|null
     */
    public function getCreatedAtAttribute(): ?string
    {
        return Helper::toJalali($this->attributes['created_at']);
    }

    public function scopeSort($query)
    {
        $sort = request('sort_field');
        $direction = request('sort_direction') ?? 'desc';
        if (in_array($sort,['id','site_link_id','link'])){
            $query->orderBy($sort,$direction);
        }
    }

    public function scopeFilter($query)
    {
        $id = request('id');
        if (isset($id) && trim($id) != '') {
            $query->whereId($id);
        }
        $queryString = request('query');
        if (isset($queryString) && trim($queryString) != '') {
            $query->where(function ($query) use ($queryString) {
                $query->where('cause', 'like', '%' . $queryString . '%')
                    ->orWhere('site_link_id', $queryString)
                    ->orWhere('store','like', '%' . $queryString . '%')
                    ->orWhere('url','like', '%' . $queryString . '%');
            });

        }
    }
}
