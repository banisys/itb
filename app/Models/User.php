<?php

namespace App\Models;

use App\Lib\Traits\ScopeFromOwnDbTrait;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Helpers\Helper;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Casts\Attribute;

/**
 * Class User
 * @package App
 */
class User extends Authenticatable
{

    use Notifiable;
    use UserActionsObserverableTrait;
    use HasApiTokens;
    use ScopeFromOwnDbTrait;

    protected $connection = 'mysql';
    protected $table = 'api_users';
    protected $fillable = ['otp_code', 'otp_code_sent_at', 'role_id', 'city_id', 'name', 'email', 'birth_date', 'gender', 'national_code',
        'mobile', 'mobile_public', 'password', 'lastlogin_at', 'lastlogout_at', 'activation_code', 'rate',
        'mobile_activation_code', 'blocked', 'activation_sent_times', 'verification_tries',
        'mobile_activation_sent_at', 'email_activation_sent_at', 'ip', 'force_logout', 'agreement',
        'active', 'active_mobile', 'active_email', 'auth_status'
    ];
    protected $hidden = ['password', 'remember_token', 'api_token', 'api_token_at', 'activation_code', 'email_activation_code', 'ip'];
    protected $appends = ['sales_expert'];
    protected $casts = [
        'api_token_at' => 'datetime',
    ];

    public static int $MOBILE_ACTIVATION_EXP = 120;
    public static int $EMAIL_ACTIVATION_EXP = 300;

    /**
     * @return HasMany
     */
    public function resetPasswordCodes(): HasMany
    {
        return $this->hasMany(ResetPasswordCode::class);
    }

    public function scopeFilter($query)
    {
        $userIds = request('user_ids');
        if (isset($userIds) && count($userIds) > 0) {
            $query->whereIn('id', $userIds);
        }
        $roleIds = request('role_ids');
        if (isset($roleIds) && count($roleIds) > 0) {
            $query->whereIn('role_id', $roleIds);
        }
        $sellerName = request('seller_name');
        if (isset($sellerName) && trim($sellerName) != '') {
            $query->whereHas('seller', function ($query) use ($sellerName) {
                $query->where('store_name', 'like', '%' . $sellerName . '%');
            });
        }
    }

    /**
     * @return HasOne
     * January 08, 2024
     */
    public function lastLogin(): HasOne
    {
        return $this
            ->hasOne(ActivityLog::class, 'subject_id')
            ->where('log_name', 'user')
            ->where('event', 'login')
            ->whereRaw('subject_id = causer_id')
            ->orderBy('id', 'desc');
    }

    /**
     * @return HasOne
     * January 08, 2024
     */
    public function lastLogout(): HasOne
    {
        return $this
            ->hasOne(ActivityLog::class, 'subject_id')
            ->where('log_name', 'user')
            ->where('event', 'logout')
            ->whereRaw('subject_id = causer_id')
            ->orderBy('id', 'desc');
    }

    /**
     * @return HasOne
     */
    public function pythonBot(): HasOne
    {
        return $this->HasOne(PythonBot::class);
    }

    /**
     * @return HasMany
     */
    public function telephones(): HasMany
    {
        return $this->hasMany(Telephone::class);
    }

    /**
     * @return HasMany
     */
    public function smsLogs(): HasMany
    {
        return $this->hasMany(SmsLog::class);
    }

    /**
     * @return HasMany
     */
    public function mobiles(): HasMany
    {
        return $this->hasMany(Mobile::class);
    }

    /**
     *  this is a recommended way to declare event handlers
     */
    public static function boot()
    {
        parent::boot();

        static::deleting(function ($user) {
            $user->bot()->delete();
            $user->comments()->delete();
            $user->sentMessages()->delete();
            $user->recieptMessages()->delete();
            $user->orders()->delete();
            $user->bannerServices()->delete();
            $user->sliderServices()->delete();
            $user->membershipService()->delete();
            $user->payments()->delete();
            $user->prices()->delete();
        });
    }

    /**
     * @return HasMany
     */
    public function sliderServices(): HasMany
    {
        return $this->hasMany(SliderService::class);
    }

    /**
     * @return HasOne
     */
    public function sliderService(): HasOne
    {
        return $this->hasOne(SliderService::class)->orderBy('end_at', 'desc');
    }


    public function ticketingLogs(): HasMany
    {
        return $this->hasMany(TicketingLog::class, 'user_id');
    }


    /**
     * @return BelongsToMany
     */
    public function ticketingGroups(): BelongsToMany
    {
        return $this->belongsToMany(TicketingGroup::class, 'api_ticketing_group_user', 'user_id', 'ticketing_group_id');
    }

    /**
     * @return BelongsTo
     */
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    /**
     * @return BelongsTo
     */
    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    /**
     * @return HasOne
     */
    public function seller(): HasOne
    {
        return $this->hasOne(Seller::class);
    }


    /**
     * @return HasOne
     */
    public function bot(): HasOne
    {
        return $this->hasOne(Bot::class);
    }

    /**
     * @return HasOne
     */
    public function productBotReader(): HasOne
    {
        return $this->hasOne(ProductBotReader::class);
    }

    /**
     * @return HasMany
     */
    public function sellerProducts(): HasMany
    {
        return $this->hasMany(SellerProduct::class);
    }

    /**
     * @return HasMany
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }


    /**
     * @return HasMany
     */
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    /**
     * @return HasMany
     * @deprecated
     */
    public function sentMessages(): HasMany
    {
        return $this->hasMany(Message::class, 'user_sender_id');
    }

    /**
     * @return HasMany
     * @deprecated
     */
    public function recieptMessages(): HasMany
    {
        return $this->hasMany(Message::class, 'user_receiver_id');
    }

    /**
     * @return HasMany
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /**
     * @return HasMany
     */
    public function ordersNotPaid(): HasMany
    {
        return $this->hasMany(Order::class)->where('order_status', '<>', 'paid');
    }

    /**
     * @return HasMany
     */
    public function bannerServices(): HasMany
    {
        return $this->hasMany(BannerService::class);
    }

    /**
     * @return HasMany
     */
    public function storeRelations(): HasMany
    {
        return $this->hasMany(StoreRelation::class, 'store_id');
    }


    /**
     * @return HasOne
     */
    public function lastStoreRelation(): HasOne
    {
        return $this->hasOne(StoreRelation::class, 'store_id')->orderBy('created_at', 'desc');
    }

    /**
     * @return HasMany
     */
    public function storeRelations2(): HasMany
    {
        return $this->hasMany(StoreRelation2::class, 'store_id');
    }

    /**
     * @return HasOne
     */
    public function membershipService(): HasOne
    {
        return $this->hasOne(MembershipService::class)->orderBy('end_at', 'desc');
    }

    /**
     * @return HasMany
     */
    public function membershipServices(): HasMany
    {
        return $this->hasMany(MembershipService::class)->orderBy('end_at', 'desc');
    }

    /**
     * @return HasMany
     */
    public function itTakhfifServices(): HasMany
    {
        return $this->hasMany(ItTakhfifService::class)->orderBy('end_at', 'desc');
    }

    /**
     * @return HasOne
     */
    public function activeItTakhfifService(): HasOne
    {
        return $this->hasOne(ItTakhfifService::class)->where('active', 1);
    }

    /**
     * @return HasMany
     */
    public function activeMembershipServices(): HasMany
    {
        return $this->hasMany(MembershipService::class)->where('active', 1);
    }

    /**
     * @return HasOne
     */
    public function activeMembershipService(): HasOne
    {
        return $this->hasOne(MembershipService::class)->where('active', 1);
    }

    /**
     * @return HasMany
     */
    public function activeBannerServices(): HasMany
    {
        return $this->hasMany(BannerService::class)->where('active', 1);
    }

    /**
     * @return HasOne
     */
    public function activeBannerService(): HasOne
    {
        return $this->hasOne(BannerService::class)->where('active', 1);
    }

    /**
     * @return HasOne
     */
    public function bannerService(): HasOne
    {
        return $this->hasOne(BannerService::class)->orderBy('end_at', 'desc');
    }

    /**
     * @return HasOne
     */
    public function itTakhfifService(): HasOne
    {
        return $this->hasOne(ItTakhfifService::class)->orderBy('end_at', 'desc');
    }

    /**
     * @return HasMany
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * @return HasMany
     */
    public function logs(): HasMany
    {
        return $this->hasMany(UserAction::class);
    }

    /**
     * @return HasMany
     */
    public function prices(): HasMany
    {
        return $this->hasMany(Price::class);
    }

    /**
     * @return Collection
     */
    public function getFivePricesAttribute(): Collection
    {
        return $this->prices()
            ->select(['id', 'product_id', 'user_id', 'guaranty_id', 'guaranty_duration', 'amount', 'updated_at'])
            ->where('status', 'p')
            ->with([
                'product' => function ($query) {
                    $query->select(['id', 'name', 'title']);
                },
                'product.image' => function ($query) {
                    $query->select(['id', 'fileable_id', 'fileable_type', 'path']);
                }
            ])
            ->orderBy('updated_at', 'desc')
            ->take(5)
            ->get();
    }


    /**
     * @return HasMany
     */
    public function activePrices(): HasMany
    {
        return $this->hasMany(Price::class)->where('status', 'p');
    }

    /**
     * @return HasMany
     */
    public function inactivePrices(): HasMany
    {
        return $this->hasMany(Price::class)->where('status', '<>', 'p');
    }

    /**
     * @return mixed
     */
    public function getCreatedAtAttribute(): mixed
    {
        return Helper::toJalali($this->attributes['created_at']);
    }

    /**
     * @return mixed
     */
    public function getLastloginAtAttribute(): mixed
    {
        return Helper::toJalali($this->attributes['lastlogin_at']);
    }

    /**
     * @return string|null
     */
    public function getLastlogoutAtAttribute(): ?string
    {
        return Helper::toJalali($this->attributes['lastlogout_at']);
    }

    /**
     * @return mixed
     */
    public function getBirthDateAttribute(): mixed
    {
        return Helper::toJalali($this->attributes['birth_date']);
    }

    /**
     * @param $val
     */
    public function setBirthDateAttribute($val)
    {
        $this->attributes['birth_date'] = Helper::toGregorian($val);
    }

    /**
     * @return BelongsToMany
     */
    public function guaranties(): BelongsToMany
    {
        return $this->belongsToMany(Guaranty::class, 'api_guaranty_user', 'user_id', 'guaranty_id');
    }

    /**
     * @return int
     */
    public function getUnreadUserMessagesCountAttribute(): int
    {
        if ($this->group === 'admin') {
            return 0;
        }


        $userIds = [$this->id];
        $n1 = DB::table('api_messages')
            ->whereIn('user_receiver_id', $userIds)
            ->where('receiver_status', 'u')
            ->whereNull('parent_id')
            ->where(function ($query) {
                $query
                    ->where('receiver_group', '<>', 'admin')
                    ->where('sender_group', '<>', 'admin');
            })
            ->count();

        $n2 = DB::table('api_messages')
            ->whereIn('user_sender_id', $userIds)
            ->where('sender_status', 'u')
            ->whereNull('parent_id')
            ->where(function ($query) {
                $query
                    ->where('receiver_group', '<>', 'admin')
                    ->where('sender_group', '<>', 'admin');
            })
            ->count();


        return $n1 + $n2;
    }

    /**
     * @return int
     */
    public function getUnreadAdminMessagesCountAttribute(): int
    {
        if ($this->group === 'admin') {
            return 0;
        }

        $userIds = [$this->id];
        $n1 = DB::table('api_messages')
            ->whereIn('user_receiver_id', $userIds)
            ->where('receiver_status', 'u')
            ->whereNull('parent_id')
            ->where(function ($query) {
                $query
                    ->orWhere('receiver_group', 'admin')
                    ->orWhere('sender_group', 'admin');
            })
            ->count();

        $n2 = DB::table('api_messages')
            ->whereIn('user_sender_id', $userIds)
            ->where('sender_status', 'u')
            ->whereNull('parent_id')
            ->where(function ($query) {
                $query
                    ->orWhere('receiver_group', 'admin')
                    ->orWhere('sender_group', 'admin');
            })
            ->count();

        return $n1 + $n2;
    }

    /**
     * @return mixed
     */
    public function getUnreadUserReportsCountAttribute(): mixed
    {
        return UserReport::where('done', 0)->count();
    }

    /**
     * @return int
     */
    public function getUnreadMessagesCountAttribute(): int
    {
        if ($this->group !== 'admin') {
            return 0;
        }

        $userIds = [$this->id, 3];
        $n1 = Message::whereIn('user_receiver_id', $userIds)
            ->where('receiver_status', 'u')
            ->whereNull('parent_id')
            ->whereDoesntHave('userReport')
            ->count();

        $n2 = Message::whereIn('user_sender_id', $userIds)
            ->where('sender_status', 'u')
            ->whereNull('parent_id')
            ->whereDoesntHave('userReport')
            ->count();

        return $n1 + $n2;
    }

    /**
     * @return int
     */
    public function getUnreadTicketsCountAttribute(): int
    {
        if ($this->group !== 'admin') {
            return 0;
        }
        $ticketing_group_ids = $this->TicketingGroups()->pluck('id')->toArray();
        return Ticket::whereIn('ticketing_group_id', $ticketing_group_ids)
            ->whereNotIn('status', ['c', 'a'])
            ->count();
    }

    /**
     * @return int
     */
    public function getUnpublishedCommentsCountAttribute(): int
    {
        if ($this->group !== 'admin') {
            return 0;
        }

        $n = DB::table('api_comments')
            ->where('status', 'u')
            ->count();

        return $n;
    }

    /**
     * @return string
     */
    public function getGroupAttribute(): string
    {
        if (!$this->attributes['id'] || !$this->attributes['role_id']) {
            return 'guest';
        }

        switch ($this->attributes['role_id']) {
            case 2:
                return 'seller';
                break;
            case 3:
                return 'user';
                break;
            default:
                return 'admin';
                break;
        }
    }

    /**
     * @return HasOne
     */
    public function latestPrice(): HasOne
    {
        return $this->hasOne(Price::class)->where('status', 'p')->latest('updated_at');
    }

    /**
     * @return MorphOne
     */
    public function avatar(): MorphOne
    {
        return $this->morphOne(File::class, 'fileable');
    }

    /**
     * @return string
     */
    public function getLabelAttribute(): string
    {
        $result = '';

        if ($this->role_id === 1) {
            $result = __('Site Manager');
        } else if (!in_array($this->role_id, [1, 2, 3, 4])) {
            $result = __('Site Expert');
        } else if ($this->role_id === 2) {
            $result = 'فروشنده';
        }

        return $result;
    }

    /**
     * @return HasManyThrough
     */
    public function violations(): HasManyThrough
    {
        return $this->hasManyThrough(Violation::class, Price::class);
    }


    /**
     * @param $num
     * @return int
     */
    public function countOfViolations($num): int
    {
        return $this->violations()
            ->where('num', $num)
            ->whereHas('price.product', function ($query) use ($num) {
                $query->where('num_violations', $num);
            })->count();
    }

    /**
     * Each seller could be assigned to an admin user with sales expert role.
     *
     * @return BelongsToMany
     */
    public function salesExperts(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'api_sales_expert_store', 'store_id',
            'sales_expert_id')
            ->withPivot([
                'active',
                'created_at',
                'updated_at',
            ])
            ->orderBy('api_sales_expert_store.created_at', 'desc');
    }


    /**
     * @return mixed|null
     */
    public function getSalesExpertAttribute(): mixed
    {
        // only for sellers
        if (isset($this->attributes['role_id']) && $this->attributes['role_id'] === 2) {

            return $this->salesExperts()->count() ? $this->salesExperts()
                ->wherePivot('active', 1)->first() : null;
        }

        return null;
    }

    /**
     * sales experts are users with admin access and user expert role, that have many stores in CRM
     *
     * @return BelongsToMany
     */
    public function stores(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'api_sales_expert_store', 'sales_expert_id', 'store_id')
            ->wherePivot('active', 1);
    }

    /**
     * @return BelongsToMany
     */
    public function storeColors(): BelongsToMany
    {
        return $this->belongsToMany(StoreColor::class, 'api_store_store_color', 'store_id',
            'store_color_id')->orderBy('api_store_store_color.store_color_id', 'asc');
    }

    /**
     * @return BelongsToMany
     */
    public function storeTags(): BelongsToMany
    {
        return $this->belongsToMany(StoreTag::class, 'api_store_store_tag', 'store_id', 'store_tag_id');
    }

    /**
     * @return HasMany
     */
    public function salesExpertStoreTags(): HasMany
    {
        return $this->hasMany(StoreTag::class);
    }

    /**
     * @return array
     */
    public function calculateSalesExpertStoresServicesCount(): array
    {
        $types = [
            'membership' => ['1w' => 0, '2w' => 0, '1m' => 0, '2m' => 0, '-1w' => 0, '-2w' => 0, '-1m' => 0, 'u' => 0, 'a' => 0, 'na' => 0],
            'banner' => ['1w' => 0, '2w' => 0, '1m' => 0, '2m' => 0, '-1w' => 0, '-2w' => 0, '-1m' => 0, 'u' => 0, 'a' => 0, 'na' => 0],
            'ittakhfif' => ['1w' => 0, '2w' => 0, '1m' => 0, '2m' => 0, '-1w' => 0, '-2w' => 0, '-1m' => 0, 'u' => 0, 'a' => 0, 'na' => 0],
            'slider' => ['1w' => 0, '2w' => 0, '1m' => 0, '2m' => 0, '-1w' => 0, '-2w' => 0, '-1m' => 0, 'u' => 0, 'a' => 0, 'na' => 0]

        ];

        $user = $this;


        foreach ($types as $type => $statuses) {
            foreach ($statuses as $status => $value) {
                $start = Carbon::now();
                $end = Carbon::now();
                $types[$type][$status] = Seller::
                // own
                where(function ($query) use ($user) {
                    if ($user->can('onlyown', 'App\Crm')) {
                        $query->whereHas('user.salesExperts', function ($query) use ($user) {
                            $query
                                ->where('sales_expert_id', $user->id)
                                ->where('api_sales_expert_store.active', 1);
                        });
                    }
                })
                    ->where(function ($query) use ($type, $status, $start, $end) {
                        switch ($type) {
                            case 'membership':
                                $relation = 'user.membershipServices';
                                $status_field = 'active';
                                $status_value = $status == 'a' ? '1' : '0';
                                break;
                            case 'banner':
                                $relation = 'user.bannerServices';
                                $status_field = 'active';
                                $status_value = $status == 'a' ? '1' : '0';
                                break;
                            case 'ittakhfif':
                                $relation = 'user.itTakhfifService';
                                $status_field = 'active';
                                $status_value = $status == 'a' ? '1' : '0';
                                break;
                            case 'slider':
                                $relation = 'user.sliderServices';
                                $status_field = 'active';
                                $status_value = $status == 'a' ? '1' : '0';
                                break;

                        }

                        switch ($status) {
                            case 'a':
                                $query->whereHas($relation, function ($query) use ($status_field, $status_value) {
                                    $query->where($status_field, $status_value);
                                });
                                break;
                            case 'u':
                                $query->whereHas($relation, function ($query) use ($status_field, $status_value) {
                                    $query->where($status_field, $status_value);
                                });
                                $query->whereDoesntHave($relation, function ($query) use ($start, $end, $status_field, $status_value) {
                                    $query
                                        ->where($status_field, '<>', $status_value);
                                });
                                break;
                            case 'na':
                                $query->whereDoesntHave($relation);
                                break;
                            case '1w':
                                $end->addDays(7);
                                break;
                            case '2w':
                                $end->addDays(14);
                                break;
                            case '1m':
                                $end->addDays(30);
                                break;
                            case '2m':
                                $end->addDays(60);
                                break;
                            case '-1w':
                                $start->subDays(7);
                                break;
                            case '-2w':
                                $start->subDays(14);
                                break;
                            case '-1m':
                                $start->subDays(30);
                                break;
                        }


                        if (in_array($status, ['1w', '2w', '1m', '2m', '-1w', '-2w', '-1m'])) {
                            $start = $start->format('Y-m-d H:i:s');
                            $end = $end->format('Y-m-d H:i:s');

                            if (in_array($status, ['1w', '2w', '1m', '2m'])) {
                                $query
                                    ->whereHas($relation, function ($query) use ($start, $end) {
                                        $query
                                            ->whereBetween('end_at', [$start, $end]);
                                    })
                                    ->whereDoesntHave($relation, function ($query) use ($start, $end) {
                                        $query->where('end_at', '>', $end);
                                    });
                            } elseif (in_array($status, ['-1w', '-2w', '-1m'])) {
                                $query
                                    ->whereHas($relation, function ($query) use ($start, $end) {
                                        $query
                                            ->whereBetween('end_at', [$start, $end]);
                                    })
                                    ->whereDoesntHave($relation, function ($query) use ($start, $end, $status_field, $status_value) {
                                        $query
                                            ->where($status_field, '<>', $status_value);
                                    });
                            }
                        }
                    })
                    ->count();
            }
        }

        //dd($start);

        return $types;
    }

    /**
     * @return HasMany
     */
    public function crmFiles(): HasMany
    {
        return $this->hasMany(CrmFile::class, 'sales_expert_id');
    }

    /**
     * @return string
     */
    public static function createEmail(): string
    {
        $lastemail = DB::table('api_users')
            ->where('email', 'like', '%changeme.%')
            ->orderBy('id', 'desc')
            ->first();

        if ($lastemail) {
            $index = str_replace(['changeme.', '@itbazar.com'], ['', ''], $lastemail->email);
            $result = 'changeme.' . ((int)$index + 1) . '@itbazar.com';
        } else {
            $result = 'changeme.1@itbazar.com';
        }

        return $result;
    }

    /**
     * @return string
     */
    public static function createActivationCode(): string
    {
        do {
            $random = strtolower(Str::random(12));
            $user = User::where('activation_code', $random)->first();
        } while (!empty($user));

        return $random;
    }


    /**
     * @return HasMany
     */
    public function documents(): HasMany
    {
        return $this->hasMany(Document::class);
    }


    /**
     * @return HasManyThrough
     */
    public function documentExtras(): HasManyThrough
    {
        return $this->hasManyThrough(DocumentExtra::class, Document::class);
    }


    /**
     * @return HasManyThrough
     */
    public function agencies(): HasManyThrough
    {
        return $this->hasManyThrough(DocumentExtra::class, Document::class)->where('key', 'agency_name');
    }


    /**
     * @return string
     */
    public function getAgencyNamesAttribute(): string
    {
        $result = [];
        foreach ($this->agencies as $agency) {
            $result[] = $agency->value;
        }

        return join(', ', $result);
    }


    /**
     * @return HasOne
     */
    public function sbBot(): HasOne
    {
        return $this->hasOne(SbBot::class);
    }


    /**
     * @return HasMany
     */
    public function sbProducts(): HasMany
    {
        return $this->hasMany(SbProduct::class);
    }

    /**
     * @return HasMany
     */
    public function sbProductsPending(): HasMany
    {
        return $this->hasMany(SbProduct::class)->where('status', 'p');
    }

    /**
     * @return HasMany
     */
    public function sbProductsJoining(): HasMany
    {
        return $this->hasMany(SbProduct::class)->where('state', 'j');
    }

    /**
     * @return HasMany
     */
    public function sbCategories(): HasMany
    {
        return $this->hasMany(SbCategory::class);
    }

    /**
     * @return mixed|string
     */
    public function makeOrUpdateApiToken(): mixed
    {
        $now = now();
        $now->subSeconds(12 * 60 * 60);
        $apiToken = Session::get('api_token', null);
        $apiTokenAt = new Carbon($this->attributes['api_token_at']);

        if (!$apiToken || !$apiTokenAt || ($apiToken && $apiTokenAt &&
                $apiTokenAt->format('Y-m-d H:i:s') < $now->format('Y-m-d H:i:s')) ||
            hash('sha256', $apiToken) !== $this->attributes['api_token']) {
            $apiToken = Str::random(80);
            Session::put('api_token', $apiToken);

            $this->forceFill([
                'api_token' => hash('sha256', $apiToken),
                'api_token_at' => $now->format('Y-m-d H:i:s'),
            ])->save();
        }

        return $apiToken;
    }

    /**
     * @return BelongsToMany
     */
    public function bookmarkedProducts(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'api_user_product_bookmark',
            'user_id', 'product_id')->select(['name']);
    }

    /**
     * @param $query
     * @return mixed
     */
    public function scopeActive($query): mixed
    {
        return $query->where('active', 1);
    }

    /**
     * @return HasMany
     */
    public function storeSalesExpertStores(): HasMany
    {
        return $this->hasMany(SalesExpertStore::class, 'store_id');
    }

    /**
     * @return HasMany
     */
    public function expertSalesExpertStores(): HasMany
    {
        return $this->hasMany(SalesExpertStore::class, 'sales_expert_id');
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
                ->where('name', 'like', '%' . $q . '%')
                ->orWhere('email', 'like', '%' . $q . '%')
                ->orWhere('mobile', 'like', '%' . $q . '%');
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
            $query->whereHas('city', function ($query) use ($state_id) {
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
            $query->where('city_id', $city_id);
        }

        return $query;
    }

    /**
     * @return HasOne
     */
    public function collaboration(): HasOne
    {
        return $this->HasOne(Collaboration::class);
    }

    /**
     * @param $query
     * @return mixed
     * November 25, 2023
     */
    public function scopeActiveMobile($query): mixed
    {
        return $query->where('active_mobile', 1);
    }

    /**
     * @param $query
     * @return mixed
     * November 25, 2023
     */
    public function scopeNormal($query): mixed
    {
        return $query->where('auth_status', 'n');
    }

}
