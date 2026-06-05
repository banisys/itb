<?php

namespace App\Models;

use App\Lib\Traits\ModelScopeSearchIdTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Models\Activity;
use Spatie\Activitylog\Traits\LogsActivity;

/**
 * Class PythonBotProduct
 * @package App\Models
 * November 04, 2023
 */
class PythonBotProduct extends Model
{

    use LogsActivity;
    use ModelScopeSearchIdTrait;

    protected $table = 'api_python_bot_products';
    protected $connection = 'mysql';
    protected $fillable = ['site_link_id', 'product_id', 'status', 'operator_id'];
    protected $appends = ['title', 'image_url', 'image_alt'];

    /**
     * @return BelongsTo
     */
    public function siteLink(): BelongsTo
    {
        return $this->belongsTo(PythonBotSiteLink::class, 'site_link_id');
    }

    /**
     * @return BelongsTo
     */
    public function operator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'operator_id');
    }

    /**
     * @return HasMany
     */
    public function results(): HasMany
    {
        return $this->hasMany(PythonBotSelectorResult::class, 'python_bot_product_id');
    }

    /**
     * @return BelongsTo
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    /**
     * @return HasOne
     */
    public function sbProduct(): HasOne
    {
        return $this->hasOne(SbProduct::class);
    }

    public function tapActivity(Activity $activity, string $eventName)
    {
        $ignoreFields = ['updated_at', 'created_at'];
        $o = [];

        foreach (array_keys($this->getDirty()) as $field) {
            if (!in_array($field, $ignoreFields)) {
                $o[$field] = ['old' => $this->getOriginal($field), 'new' => $this->$field];
            }
        }
        $activity->properties = $o;
    }

    public function getActivitylogOptions(): LogOptions
    {
        $logOptions = LogOptions::defaults();
        $logOptions->logName = 'python_bot_product';
        $logOptions->setDescriptionForEvent(function (string $eventName) {
            return $eventName;
        });
        return $logOptions;
    }

    public function getTitleAttribute()
    {
        $result = $this->results()->whereHas('selector.selectorType', function ($query) {
            $query->where('title', 'title');
        })
            ->where('status', 'a')
            ->first();

        return $result?->value;
    }

    public function getImageAltAttribute()
    {
        $result = $this->results()->whereHas('selector.selectorType', function ($query) {
            $query->where('title', 'title');
        })
            ->where('status', 'a')
            ->first();

        return $result?->value;
    }

    public function getImageUrlAttribute()
    {
        $result = $this->results()->whereHas('selector.selectorType', function ($query) {
            $query->where('title', 'image_url');
        })
            ->where('status', 'a')
            ->first();

        return $result?->value;
    }

    public function rejectHistories(): hasMany
    {
        return $this->hasMany(PythonBotRejectHistory::class, 'python_product_id')->orderBy('created_at', 'desc');
    }

    public function scopeSort($query)
    {
        $sort = request('sort_field');
        $direction = request('sort_direction') ?? 'desc';
        if (isset($sort) && trim($sort) != '') {
            if ($sort === 'product.name') {
                $query
                    ->leftJoin('api_products', 'api_products.id', '=', 'api_python_bot_products.product_id')
                    ->select('api_python_bot_products.*')
                    ->orderBy('api_products.name', $direction);
            } elseif ($sort === 'siteLink.pythonBot.user.seller.store_name') {
                $query
                    ->leftJoin('api_python_bot_site_links', 'api_python_bot_site_links.id', '=', 'api_python_bot_products.site_link_id')
                    ->leftJoin('api_python_bots', 'api_python_bots.id', '=', 'api_python_bot_site_links.bot_id')
                    ->leftJoin('api_sellers', 'api_sellers.user_id', '=', 'api_python_bots.user_id')
                    ->select('api_python_bot_products.*')
                    ->orderBy('api_sellers.store_name', $direction);
            } elseif (in_array($sort, ['id', 'site_link_id', 'product_id', 'status'])) {
                $query->orderBy($sort, $direction);
            } elseif ($sort === 'title') {
                $query
                    ->leftJoin('api_python_bot_selector_results', 'api_python_bot_selector_results.python_bot_product_id', '=', 'api_python_bot_products.id')
                    ->leftJoin('api_python_bot_selectors', 'api_python_bot_selectors.id', '=', 'api_python_bot_selector_results.selector_id')
                    ->leftJoin('api_python_bot_selector_types', 'api_python_bot_selector_types.id', '=', 'api_python_bot_selectors.selector_type_id')
                    ->select('api_python_bot_products.*')
                    ->where('api_python_bot_selector_types.title', 'title')
                    ->orderBy('api_python_bot_selector_results.value', $direction);
            }
        }
    }

    /**
     * @param $query
     * @param $q
     * @return mixed
     */
    public function scopeSearch($query, $q): mixed
    {
        if (null !== $q && 0 !== stripos($q, 'id:')) {
            $query
                ->whereHas('siteLink', function ($query) use ($q) {
                    $query->search($q);
                })
                ->orWhereHas('results', function ($query) use ($q) {
                    $query->search($q);
                })
                ->orWhereHas('product', function ($query) use ($q) {
                    $query->search($q);
                });
        }

        return $query;
    }

    /**
     * @param $query
     * @param $user_id
     * @return mixed
     * November 04, 2023
     */
    public function scopeFilterUser($query, $user_id): mixed
    {
        // filter on user_id
        if (null !== $user_id) {
            $query->whereHas('siteLink', function ($query) use ($user_id) {
                $query->filterUser($user_id);
            });
        }

        return $query;
    }

    /**
     * @param $query
     * @param $product_id
     * @return mixed
     * November 04, 2023
     */
    public function scopeFilterProduct($query, $product_id): mixed
    {
        if (null !== $product_id) {
            $query->where('product_id', $product_id);
        }

        return $query;
    }

    /**
     * @param $query
     * @param $status
     * @return mixed
     * November 04, 2023
     */
    public function scopeFilterStatus($query, $status): mixed
    {
        // a:approved, p:pending, r:rejected
        if (in_array($status, ['a', 'r', 'p'])) {
            $query->where('status', $status);
        }

        return $query;
    }

    /**
     * @param $query
     * @param $operator_id
     * @return mixed
     * November 04, 2023
     */
    public function scopeFilterOperator($query, $operator_id): mixed
    {
        if (null !== $operator_id) {
            $query->where('operator_id', $operator_id);
        }

        return $query;
    }

}
