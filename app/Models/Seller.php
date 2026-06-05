<?php

namespace App\Models;

use App\Lib\Traits\ModelScopeSearchIdTrait;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;
use App\Helpers\Helper;
use Illuminate\Database\Eloquent\Relations;

/**
 * Class Seller
 * @package App\Models
 * November 04, 2023
 */
class Seller extends Model
{

    use Notifiable;
    use ModelScopeSearchIdTrait;

    protected $table = 'api_sellers';
    protected $fillable = [
        'user_id', 'store_name', 'store_name_official', 'store_file_id', 'manager_name', 'manager_national_code',
        'manager_email', 'manager_file_id', 'manager_gender', 'operator_name', 'operator_email', 'operator_file_id',
        'operator_gender', 'operator_birth_date', 'website', 'tel', 'fax', 'address', 'activity_description',
        'telegram', 'linkedin', 'instagram', 'status', 'alias', 'prices_count', 'page_title', 'meta_keywords',
        'meta_description', 'negative_score', 'sales_expert_comment', 'teaching_date', 'teaching_person', 'type',
        'pre_tel', 'pre_fax', 'basket', 'enamad_id', 'lat', 'lon', 'zoom', 'users_score_average', 'users_score_count',
        'score_1_count', 'score_2_count', 'score_3_count', 'score_4_count', 'score_5_count', 'passage_id'
    ];
    protected $appends = ['link', 'link_prices', 'enamad_date_fa', 'amp_link', 'pricing_count'];


    public function scopeSort($query)
    {
        $sort = request('sort_field');
        $direction = request('sort_direction') ?? 'desc';
        if (isset($sort) && trim($sort) != '') {
            if (in_array($sort, ['id', 'status', 'store_name', 'enamad', 'negative_score'])) {
                $query->orderBy($sort, $direction);
            } elseif ($sort === 'user.name') {
                $query
                    ->leftJoin('api_users', 'api_users.id', '=', 'api_sellers.user_id')
                    ->select('api_sellers.*')
                    ->orderBy('api_users.name', $direction);
            }
        }
    }

    public function scopeFilter1($query)
    {
        $queryString = request('query');
        if (isset($queryString) && trim($queryString) != '') {
            $query->where('store_name', 'like', '%' . $queryString . '%');
        }
        $sellerIds = request('seller_ids');
        if (isset($sellerIds) && count($sellerIds) > 0) {
            $query->whereIn('id', $sellerIds);
        }
        $userId = request('user_id');
        if (trim($userId) != '') {
            $query->where('user_id', $userId);
        }

        $store_name = request('store_name');
        if (trim($store_name) != '') {
            $query->where('store_name', 'like', '%' . $store_name . '%');
        }

        $store_name = request('seller_name');
        if (trim($store_name) != '') {
            $query->where('store_name', 'like', '%' . $store_name . '%');
        }

        $notId = request('notId');
        if (isset($notId) && trim($notId) != '') {
            $query->where('id', '!=', $notId);
        }
    }

    /**
     * @return array
     */
    public function tels(): array
    {
        return [$this->pre_tel . $this->tel];
    }

    /**
     * @return MorphMany
     */
    public function comments(): MorphMany
    {
        return $this->morphMany(Comment::class, 'commentable');
    }

    /**
     * @return Relations\HasOne
     */
    public function latLonLog(): Relations\HasOne
    {
        return $this->hasOne(LatLonLog::class);
    }

    /**
     *  this is a recommended way to declare event handlers
     */
    public static function boot()
    {
        parent::boot();

        static::deleting(function ($seller) {
            // before delete() method call this
            //$user = $seller->user;
            $seller->user->delete();
        });

        static::deleted(function ($seller) {
            //$seller->user->delete();
        });
    }

    /**
     * @return BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return HasMany
     */
    public function branches(): HasMany
    {
        return $this->hasMany(SellerBranch::class, 'seller_id', 'id');
    }


    /**
     * @return string|null
     */
    public function getCreatedAtAttribute(): ?string
    {
        return Helper::toJalali($this->attributes['created_at']);
    }

    /**
     * @return string
     */
    public function getLinkAttribute(): string
    {
        if (!isset($this->attributes['alias'])) {
            return '';
        }

        $this->attributes['link'] = route('site.seller', ['seller_alias' => $this->attributes['alias']]);
        return $this->attributes['link'];
    }


    /**
     * @return string
     */
    public function getAmpLinkAttribute(): string
    {
        if (!isset($this->attributes['alias'])) {
            return '';
        }

        $this->attributes['amp_link'] = route('site.seller.amp', ['seller_alias' => $this->attributes['alias']]);
        return $this->attributes['amp_link'];
    }

    /**
     * @return string
     */
    public function getLinkPricesAttribute(): string
    {
        if (!isset($this->attributes['alias'])) {
            return '';
        }

        return route('site.seller.prices', ['seller_alias' => $this->attributes['alias']]);
    }


    public function getTeachingDateAttribute(): ?string
    {
        return Helper::toJalali($this->attributes['teaching_date']);
    }

    /**
     * @return string|null
     */
    public function getEnamadDateFaAttribute(): ?string
    {
        if (isset($this->attributes['enamad_date'])) {
            return mb_substr(Helper::toJalali($this->attributes['enamad_date']), 0, 10);
        }

        return null;
    }

    /**
     * @param $val
     */
    public function setTeachingDateAttribute($val)
    {
        $this->attributes['teaching_date'] = Helper::toGregorian($val);
    }

    /**
     * @return int|null
     */
    public function calculateExpireDaysSlider(): ?int
    {
        $this->attributes['expire_days_slider'] = null;
        if ($this->user->sliderService) {
            $now = Carbon::now();
            $date = new Carbon(Helper::toGregorian($this->user->sliderService->end_at));
            $this->attributes['expire_days_slider'] = $now->diffInDays($date, false);
        }
        return $this->attributes['expire_days_slider'];
    }

    /**
     * @return int|null
     */
    public function calculateExpireDaysPanel(): ?int
    {
        $this->attributes['expire_days_panel'] = null;

        if ($this->user->membershipService) {
            $now = Carbon::now();
            $date = new Carbon(Helper::toGregorian($this->user->membershipService->end_at));

            $this->attributes['expire_days_panel'] = $now->diffInDays($date, false);
        }

        return $this->attributes['expire_days_panel'];
    }

    /**
     * @return int|null
     */
    public function calculateExpireDaysBanner(): ?int
    {
        $this->attributes['expire_days_banner'] = null;

        if ($this->user->bannerService) {
            $now = Carbon::now();
            $date = new Carbon(Helper::toGregorian($this->user->bannerService->end_at));

            $this->attributes['expire_days_banner'] = $now->diffInDays($date, false);
        }

        return $this->attributes['expire_days_banner'];
    }

    /**
     * @return mixed
     */
    public function calculateExpireDaysItTakhfif(): mixed
    {
        $this->attributes['expire_days_it_takhfif'] = null;

        if ($this->user->itTakhfifService) {
            $now = Carbon::now();
            $date = new Carbon(Helper::toGregorian($this->user->itTakhfifService->end_at));

            $this->attributes['expire_days_it_takhfif'] = $now->diffInDays($date, false);
        }

        return $this->attributes['expire_days_banner'];
    }

    /**
     * @return void
     */
    public function getDocumentRejectedCause(): void
    {
        // todo
        $this->attributes['document_rejected_cause'] = null;

        //if () {

        //}
        dd($this->attributes['business_license']);
        /**
         * 'agency
         * national_card
         * business_license
         * address_document'
         * **/
    }


    /**
     * @return mixed
     */
    public function getUpdatedProductsAttribute(): mixed
    {
        $product_ids = array_map(function ($p) {
            return $p->product_id;
        }, DB::table('api_prices')
            ->select('product_id')
            ->orderBy('updated_at', 'desc')
            ->where('user_id', $this->user_id)
            ->where('status', 'p')
            ->where('amount', '>', 0)
            ->take(10)
            ->distinct()
            ->get()->toArray());


        $result = Product::select('id', 'name', 'robots')
            ->with(['images', 'maxPrice', 'minPrice'])
            ->whereIn('id', $product_ids)
            ->where('status', 'p')
            ->get();

        $this->attributes['updated_products'] = $result;

        return $this->attributes['updated_products'];
    }

    public function getPricingCountAttribute()
    {
        $user = User::where('id', $this->user->id)->withCount('prices')->first();
        $this->attributes['pricing_count'] = $user->prices_count;

        return $this->attributes['pricing_count'];
    }


    /**
     * @param bool|string $status
     * @return MorphOne
     */
    public function logo(bool|string $status = false): MorphOne
    {
        return $this->morphOne(File::class, 'fileable')->
        where('ordering', 1)->where(function ($q) use ($status) {
            if ($status) {
                $q->where('status', $status);
            }
        });
    }


    /**
     * @param bool|string $status
     * @return MorphOne
     */
    public function lastUpdatedLogo(bool|string $status = false): MorphOne
    {
        return $this->morphOne(File::class, 'fileable')->
        where('ordering', 3)->
        where(function ($query) use ($status) {
            if ($status) {
                if ($status != 'g') {
                    $query->where('status', $status);
                }
            } else {
                $query->where('status', 'a');
            }
        });
    }

    public function user_avatar()
    {
        return $this->user->avatar();
    }

    /**
     * @return MorphOne
     */
    public function manager_avatar(): MorphOne
    {
        return $this->morphOne(File::class, 'fileable')->where('ordering', 2);
    }

    /**
     * @return mixed
     */
    public function getMobileAttribute(): mixed
    {
        return $this->user->mobile;
    }

    /**
     * @return mixed
     */
    public function getEmailAttribute(): mixed
    {
        return $this->user->email;
    }

    /**
     * @return string
     */
    public function getIdentityAttribute(): string
    {
        if (isset($this->attributes['national_card']) &&
            isset($this->attributes['business_license']) &&
            isset($this->attributes['address_document']) &&
            $this->attributes['national_card'] === 'a' &&
            $this->attributes['business_license'] === 'a' &&
            $this->attributes['address_document'] === 'a') {
            return 'a';
        }

        return 'n';
    }

    /**
     * @return BelongsTo
     */
    public function enamad(): BelongsTo
    {
        return $this->BelongsTo(Enamad::class);
    }

    /**
     * @return BelongsTo
     */
    public function passage(): BelongsTo
    {
        return $this->belongsTo(Passage::class);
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
                ->where('store_name', 'like', '%' . $q . '%')
                ->orWhere('manager_name', 'like', '%' . $q . '%')
                ->orWhere('website', 'like', '%' . $q . '%')
                ->orWhere('tel', 'like', '%' . $q . '%')
                ->orWhere('fax', 'like', '%' . $q . '%')
                ->orWhere('alias', 'like', '%' . $q . '%')
                ->orWhereHas('user', function ($query) use ($q) {
                    $query->search($q);
                });
        }

        return $query;
    }

    /**
     * @param $query
     * @param $state_id
     * @return mixed
     * November 04, 2023
     */
    public function scopeFilterState($query, $state_id): mixed
    {
        if (null !== $state_id) {
            $query->whereHas('user', function ($query) use ($state_id) {
                $query->filterState($state_id);
            });
        }

        return $query;
    }

    /**
     * @param $query
     * @param $city_id
     * @return mixed
     * November 04, 2023
     */
    public function scopeFilterCity($query, $city_id): mixed
    {
        if (null !== $city_id) {
            $query->whereHas('user', function ($query) use ($city_id) {
                $query->filterCity($city_id);
            });
        }

        return $query;
    }

}
