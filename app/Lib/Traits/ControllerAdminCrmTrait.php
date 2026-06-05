<?php

namespace App\Lib\Traits;

use App\Models\City;
use App\Helpers\Helper;
use App\Models\Notify;
use App\Models\SalesExpertStore;
use App\Models\Seller;
use App\Models\Setting;
use App\Models\State;
use App\Models\StoreRelation;
use App\Models\Task;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

trait ControllerAdminCrmTrait
{
    /**
     * @param Request|null $request
     * @param bool $auto
     * @return int
     */
    public static function AdminCrmControllerAssign(Request $request = null, $auto = false): int
    {
        $today = now()->format('Y-m-d');
        // Get max.assign.per.day setting value
        $base_max_assign_per_day = (int)Setting::get('max.assign.per.day', 5);
        // Load active salesExperts
        $salesExperts = User::leftJoin('api_sales_expert_store', function ($join) use ($today) {
            $join
                ->on('api_sales_expert_store.sales_expert_id', '=', 'api_users.id')
                ->where('api_sales_expert_store.active', 1)
                ->whereBetween('api_sales_expert_store.created_at', [$today . ' 00:00:00', $today . ' 23:59:59']);
        })
            ->whereHas('role', function ($query) {
                $query->where('is_sales_expert', 1);
            })
            ->where('api_users.active', 1)
            ->select([
                'api_users.id',
                'api_sales_expert_store.sales_expert_id',
                DB::raw('COUNT(wp_api_sales_expert_store.sales_expert_id) AS today_count')
            ])
            ->groupBy('api_users.id')
            ->get();


        $salesExperts = $salesExperts->shuffle();
        // Check count of active salesExperts
        if (!$salesExperts->count()) {
            return 0;
        }


        // check max.assign.per.day
        if (!$base_max_assign_per_day) {
            return 0;
        }
        $subMonths = Setting::get('sub_month_for_suspend_store', 4);
        $checkSalesExpertCount = Setting::get('minimum_sales_expert_count_for_suspend_store', 3);
        // Take a salesExpert
        $takeSalesExpert = function ($seller, $salesExperts, $check = true) use ($base_max_assign_per_day, $subMonths, $checkSalesExpertCount) {
            foreach ($salesExperts as $salesExpert) {
                if ($check && $salesExpert->today_count >= $base_max_assign_per_day) {
                    continue;
                } else {
                    $listAssignToSalesExpert = SalesExpertStore::where('store_id', $seller->user_id)
                        ->whereNotNull('sales_expert_id')
                        ->where('api_sales_expert_store.created_at', '>=', Carbon::today()->subMonths($subMonths))
                        ->whereDoesntHave('store.membershipServices', function ($query) use ($subMonths) {
                            $query->where('api_membership_services.created_at', '>=', Carbon::today()->subMonths($subMonths));
                        })->whereDoesntHave('store.bannerServices', function ($query) use ($subMonths) {
                            $query->where('api_banner_services.created_at', '>=', Carbon::today()->subMonths($subMonths));
                        })->whereDoesntHave('store.itTakhfifServices', function ($query) use ($subMonths) {
                            $query->where('api_it_takhfif_services.created_at', '>=', Carbon::today()->subMonths($subMonths));
                        })
                        ->orderBy('id', 'desc')->get();
                    $lastAssignToSalesExpert = $listAssignToSalesExpert->where('sales_expert_id', $salesExpert->id)->count();
                    if ($seller->basket === 'c') {
                        if ($lastAssignToSalesExpert === 0) {
                            return $salesExpert;
                        }
                    } else {
                        if ($listAssignToSalesExpert->count() > $checkSalesExpertCount) {
                            $seller->basket = 's';
                            $seller->save();
                        } else {
                            if ($lastAssignToSalesExpert === 0) {
                                return $salesExpert;
                            }
                        }
                    }
                }

            }
            return null;
        };

        $n = 0;
        $subDays = Setting::get('sub_days_for_assign_free_stores', 6);
        // Load selected sellers
        if ($auto) {
            $takeCount = $salesExperts->count() * $base_max_assign_per_day;
            $checkWhile = true;
            while (($n < $takeCount) && $checkWhile) {
                $take = $takeCount - $n;
                $sellers = Seller::with(['user'])
                    ->whereDoesntHave('user.salesExpertsLogs', function ($query) use ($subDays) {
                        $query->where('api_sales_expert_store.created_at', '>=', Carbon::today()->subDays($subDays));
                    })
                    ->whereIn('basket', ['f', 'r', 'c'])->take($take)->get();
                $sellers = $sellers->shuffle();
                foreach ($sellers as $seller) {
                    $ss = $takeSalesExpert($seller, $salesExperts);
                    if ($ss) {
                        $ss->today_count++;
                        $salesExperts = $salesExperts->sortBy('today_count');
                        self::doAssignStore($seller, $ss->id);
                        $n++;
                    }
                }
                if ($sellers->count() === 0 || $n === 0 || ($takeCount - $n === $take)) {
                    $checkWhile = false;
                    break;
                }
            }
            return $n;
        } else {
            $seller_ids = $request->input('ids', []);
            $sellers = Seller::with(['user'])->whereIn('id', $seller_ids)
                ->whereIn('basket', ['f', 'r'])
                ->get();
            foreach ($sellers as $seller) {
                $ss = $takeSalesExpert($seller, $salesExperts, false);
                if ($ss) {
                    $ss->today_count++;
                    $salesExperts = $salesExperts->sortBy('today_count');
                    self::doAssignStore($seller, $ss->id);
                    $n++;
                }
            }
            return $n;

        }
    }

    /**
     * @param $seller
     * @param null $sales_expert_id
     * @param bool $notify
     */
    public static function doAssignStore($seller, $sales_expert_id = null, $notify = true): void
    {
        Helper::doAssignStore($seller, $sales_expert_id, $notify);
    }

    /**
     * @return Builder
     */
    public static function AdminCrmControllerFreeStores(): Builder
    {
        return Seller::query()
            ->where('basket', 'f');
    }

    /**
     * @return Builder
     */
    public static function AdminCrmControllerRegisteredStores(): Builder
    {
        return Seller::query()
            ->where('basket', 'r');
    }

    /**
     * @return Builder
     */
    public static function AdminCrmControllerPauseStores(): Builder
    {
        return Seller::query()
            ->where('basket', 's');
    }

    /**
     * @return Builder
     */
    public static function AdminCrmControllerPauseToFreeStores(): Builder
    {
        return Seller::query()
            ->where('basket', 'c');
    }

    /**
     * @return Builder
     */
    public static function AdminCrmControllerBlackStores(): Builder
    {
        return Seller::query()
            ->where('basket', 'b');
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public static function AdminSpaInit(Request $request): JsonResponse
    {
        $user = Auth::user();

        $current_user = User::with(['role'])
            ->where('id', $user->id)
            ->first();

        return response()->json(
            [
                'current_user' => $current_user,
                'app_name' => config('app.name', 'Laravel'),
                'app_version' => Setting::get('version'),
                'app_url' => route('site.index'),
                'setting_active_product' => Setting::get('active.product', 0),
                'setting_update_day' => Setting::get('update.day', 0),
                'setting_contact_day' => Setting::get('contact.day', 0),
                'setting_contract_day' => Setting::get('contract.day', 0),
                'setting_expire_day' => Setting::get('expire.day', 0),

                'my_stores' => self::AdminCrmControllerMakeQuery()->count(),
                'must_contact' => self::AdminCrmControllerMustContact()->count(),
                'must_contact_for_extend' => self::AdminCrmControllerMustContactForExtend()->count(),
                'must_contract' => self::AdminCrmControllerMustContract()->count(),
                'must_extend' => self::AdminCrmControllerMustExtend()->count(),
                'must_followup' => self::AdminCrmControllerMustFollowup()->count(),
                'must_create_product' => self::AdminCrmControllerMustCreateProduct()->count(),
                'must_update_price' => self::AdminCrmControllerMustUpdatePrice()->count(),
                'must_activate_robot' => self::AdminCrmControllerMustActivateRobot()->count(),

                'free_stores' => self::AdminCrmControllerFreeStores()->count(),
                'registered_stores' => self::AdminCrmControllerRegisteredStores()->count(),
                'pause_stores' => self::AdminCrmControllerPauseStores()->count(),
                'pause_to_free_stores' => self::AdminCrmControllerPauseToFreeStores()->count(),
                'black_stores' => self::AdminCrmControllerBlackStores()->count(),
                'store_relations' => self::AdminCrmControllerStoreRelations()->count(),

                'all_states' => State::select('id AS value', 'name AS text')->orderBy('name', 'asc')->get(),
                'all_cities' => City::select('id AS value', 'name AS text', 'state_id')->orderBy('name', 'asc')->get(),
            ], 200);
    }


    /**
     * @param Request $request
     * @param $query
     * @return mixed
     */
    public static function AdminCrmControllerStores(Request $request, $query): mixed
    {
        list($col, $dir) = explode('|', $request->input('sort', 'id|asc'));
        $q = $request->input('q', null);
        $type = $request->input('type', null);
        $user_active = $request->input('user_active', null);
        $user_gender = $request->input('user_gender', null);
        $status = $request->input('status', null);
        $user_bot_status = $request->input('user_bot_status', null);
        $website = $request->input('website', null);
        $state_id = $request->input('state_id', null);
        $city_id = $request->input('city_id', null);
        $violation = $request->input('violation', null);
        $service_type = $request->input('service_type', null);
        $service_active = $request->input('service_active', null);
        $per_page = Setting::get('back.perpage', 20);


        return $query
            // search
            ->where(function ($query) use ($q) {
                if ($q !== null) {
                    if (stripos($q, 'id:') === 0) {
                        $query->where('id', (int)substr($q, 3));
                    } else {
                        $query
                            ->orWhere('store_name', 'like', '%' . $q . '%')
                            ->orWhere('manager_name', 'like', '%' . $q . '%')
                            ->orWhere('website', 'like', '%' . $q . '%')
                            ->orWhere('tel', 'like', '%' . $q . '%')
                            ->orWhere('fax', 'like', '%' . $q . '%')
                            ->orWhere('alias', 'like', '%' . $q . '%')
                            ->orWhere('address', 'like', '%' . $q . '%')
                            ->orWhere('sales_expert_comment', 'like', '%' . $q . '%')
                            ->orWhere('telegram', 'like', '%' . $q . '%')
                            ->orWhere('linkedin', 'like', '%' . $q . '%')
                            ->orWhere('instagram', 'like', '%' . $q . '%')
                            ->orWhere('activity_description', 'like', '%' . $q . '%')
                            ->orWhereHas('user', function ($query) use ($q) {
                                $query->where(function ($query) use ($q) {
                                    $query
                                        ->orWhere('name', 'like', '%' . $q . '%')
                                        ->orWhere('email', 'like', '%' . $q . '%')
                                        ->orWhere('mobile', 'like', '%' . $q . '%');
                                });
                            });
                    }
                }
            })
            ->with([
                'user' => function ($query) {
                    $query
                        ->select('id', 'role_id', 'city_id', 'name', 'email', 'birth_date', 'gender', 'mobile',
                            'active', 'lastlogin_at', 'created_at');
                },
                'user.bot',
            ])

            // filter on type
            ->where(function ($query) use ($type) {
                if ($type !== null) {
                    $query->where('type', $type);
                }
            })

            // filter on user_active
            ->where(function ($query) use ($user_active) {
                if ($user_active !== null) {
                    $query->whereHas('user', function ($query) use ($user_active) {
                        $query->where('active', $user_active);
                    });
                }
            })

            // filter on user_gender
            ->where(function ($query) use ($user_gender) {
                if ($user_gender !== null) {
                    $query->whereHas('user', function ($query) use ($user_gender) {
                        $query->where('gender', $user_gender);
                    });
                }
            })

            // filter on status
            ->where(function ($query) use ($status) {
                if ($status !== null) {
                    $query->where('status', $status);
                }
            })

            // filter on user_bot_status
            ->where(function ($query) use ($user_bot_status) {
                if ($user_bot_status !== null) {
                    if ($user_bot_status == 'na') {
                        $query->whereDoesntHave('user.bot');
                    } else {
                        $query->whereHas('user.bot', function ($query) use ($user_bot_status) {
                            $query->where('status', $user_bot_status);
                        });
                    }
                }
            })

            // filter on website
            ->where(function ($query) use ($website) {
                if ($website !== null) {
                    if ($website == '1') {
                        $query->where('website', 'LIKE', 'http%');
                    } else {
                        $query->where('website', 'NOT LIKE', 'http%');
                    }
                }
            })

            // filter on state_id
            ->where(function ($query) use ($state_id) {
                if ($state_id !== null) {
                    $query->whereHas('user.city', function ($query) use ($state_id) {
                        $query->where('state_id', $state_id);
                    });
                }
            })

            // filter on city_id
            ->where(function ($query) use ($city_id) {
                if ($city_id !== null) {
                    $query->whereHas('user', function ($query) use ($city_id) {
                        $query->where('city_id', $city_id);
                    });
                }
            })

            // filter on violations
            ->where(function ($query) use ($violation) {
                if ($violation !== null) {
                    switch ($violation) {
                        case 0:
                            $query->whereDoesntHave('user.violations');
                            break;
                        case 1:
                            $query->whereHas('user.violations');
                            break;
                    }
                }
            })

            // filter on service_type and service_active
            ->where(function ($query) use ($service_type, $service_active) {
                if ($service_type !== null && $service_active !== null) {
                    $start = Carbon::now();
                    $end = Carbon::now();

                    switch ($service_type) {
                        case 'membership':
                            $relation = 'user.membershipServices';
                            $status_field = 'active';
                            $status_value = $service_active == 'a' ? '1' : '0';
                            break;
                        case 'banner':
                            $relation = 'user.bannerServices';
                            $status_field = 'active';
                            $status_value = $service_active == 'a' ? '1' : '0';
                            break;
                    }

                    switch ($service_active) {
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


                    if (in_array($service_active, ['1w', '2w', '1m', '-1w', '-2w', '-1m'])) {
                        $start = $start->format('Y-m-d H:i:s');
                        $end = $end->format('Y-m-d H:i:s');

                        if (in_array($service_active, ['1w', '2w', '1m'])) {
                            $query
                                ->whereHas($relation, function ($query) use ($start, $end) {
                                    $query
                                        ->whereBetween('end_at', [$start, $end]);
                                })
                                ->whereDoesntHave($relation, function ($query) use ($start, $end) {
                                    $query->where('end_at', '>', $end);
                                });
                        } elseif (in_array($service_active, ['-1w', '-2w', '-1m'])) {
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

                }
            })
            ->orderBy($col, $dir)
            ->paginate($per_page);
    }

    /**
     * @return Builder
     */
    private static function AdminCrmControllerMakeQuery(): Builder
    {
        $user = Auth::user();

        if (Auth::check() && $user && $user->can('onlyown', 'App\Crm')) {
            $query = Seller::query()
                ->whereHas('user.salesExperts', function ($query) use ($user) {
                    $query
                        ->where('api_sales_expert_store.sales_expert_id', $user->id)
                        ->where('api_sales_expert_store.active', 1);
                });
        } else {
            $query = Seller::query()
                ->whereHas('user.salesExperts', function ($query) {
                    $query
                        ->whereNotNull('api_sales_expert_store.sales_expert_id')
                        ->where('api_sales_expert_store.active', 1);
                });
        }

        return $query;
    }

    /**
     * @return Builder
     */
    public static function AdminCrmControllerMustContact($actionOffsetDay = 0): Builder
    {
        $contact_day = now();
        $contact_day->subSeconds(((int)Setting::get('contact.day', 30)) * 24 * 60 * 60 - (7 * 24 * 60 * 60) +
            ($actionOffsetDay * 24 * 60 * 60));


        $query = self::AdminCrmControllerMakeQuery()
            // does not have any membership services yet
            ->whereDoesntHave('user.membershipServices')

            // does not have any banner services yet
            ->whereDoesntHave('user.bannerServices')

            // does not have any it takhfif services yet
            ->whereDoesntHave('user.itTakhfifServices')

            // no contact in last 30 days
            ->whereDoesntHave('user.lastStoreRelation', function ($query) use ($contact_day) {
                $query
                    ->where('created_at', '>=', $contact_day->format('Y-m-d H:i:s'));
            })

            // assign to user more than contact_day + contract_day ago
            ->whereHas('user.salesExperts', function ($query) {
                $query
                    ->where('api_sales_expert_store.active', 1);
                //->where('api_sales_expert_store.created_at', '<', $contract_day->format('Y-m-d H:i:s'));
            });


        return $query;
    }

    /**
     * @return Builder
     */
    public static function AdminCrmControllerMustContactForExtend($actionOffsetDay = 0): Builder
    {
        $contact_day = now();
        $contact_day->subSeconds(((int)Setting::get('contact.day', 30)) * 24 * 60 * 60 - (7 * 24 * 60 * 60) +
            ($actionOffsetDay * 24 * 60 * 60));

        $expire_day = now();
        $expire_day->subSeconds(((int)Setting::get('expire.day', 3)) * 24 * 60 * 60 - (7 * 24 * 60 * 60) +
            ($actionOffsetDay * 24 * 60 * 60));

        return self::AdminCrmControllerMakeQuery()
            // doesnt have any not expired panel
            ->whereDoesntHave('user.membershipService', function ($query) use ($expire_day) {
                $query
                    ->where('end_at', '>=', $expire_day->format('Y-m-d H:i:s'));
            })

            // doesnt have any not expired banner
            ->whereDoesntHave('user.bannerService', function ($query) use ($expire_day) {
                $query
                    ->where('end_at', '>=', $expire_day->format('Y-m-d H:i:s'));
            })

            // doesnt have any not expired it takhfif
            ->whereDoesntHave('user.itTakhfifService', function ($query) use ($expire_day) {
                $query
                    ->where('end_at', '>=', $expire_day->format('Y-m-d H:i:s'));
            })


            // has panel or banner or ittakhfif
            ->where(function ($query) {
                $query
                    ->orWhereHas('user.membershipServices')
                    ->orWhereHas('user.bannerServices')
                    ->orWhereHas('user.itTakhfifServices');
            })

            // no contact in last 'contact.day' days
            ->whereDoesntHave('user.lastStoreRelation', function ($query) use ($contact_day) {
                $query
                    ->where('created_at', '>=', $contact_day->format('Y-m-d H:i:s'));
            });
    }

    /**
     * @return Builder
     */
    public static function AdminCrmControllerMustContract(): Builder
    {
        $contact_day = now();
        $contact_day->subSeconds(((int)Setting::get('contact.day', 30)) * 24 * 60 * 60);


        return self::AdminCrmControllerMakeQuery()

            // does not have any membership services yet
            ->whereDoesntHave('user.membershipServices')

            // does not have any banner services yet
            ->whereDoesntHave('user.bannerServices')

            // does not have any banner it takhfif services yet
            ->whereDoesntHave('user.itTakhfifServices')

            // has contact in last 'contact.day' days
            ->whereHas('user.lastStoreRelation', function ($query) use ($contact_day) {
                $query
                    ->where('created_at', '>=', $contact_day->format('Y-m-d H:i:s'));
            });
    }


    /**
     * @param int $actionOffsetDay
     * @return Builder
     */
    public static function AdminCrmControllerMustExtend($actionOffsetDay = 0): Builder
    {
        $contact_day = now();
        $contact_day->subSeconds(((int)Setting::get('contact.day', 30)) * 24 * 60 * 60);

        $expire_day = now();
        $expire_day->subSeconds(((int)Setting::get('expire.day', 3)) * 24 * 60 * 60 - (7 * 24 * 60 * 60) +
            ($actionOffsetDay * 24 * 60 * 60));

        return self::AdminCrmControllerMakeQuery()
            // doesnt have any not expired panel
            ->whereDoesntHave('user.membershipServices', function ($query) use ($expire_day) {
                $query
                    ->where('end_at', '>=', $expire_day->format('Y-m-d H:i:s'));
            })

            // doesnt have any not expired banner
            ->whereDoesntHave('user.bannerServices', function ($query) use ($expire_day) {
                $query
                    ->where('end_at', '>=', $expire_day->format('Y-m-d H:i:s'));
            })

            // doesnt have any not expired banner
            ->whereDoesntHave('user.itTakhfifServices', function ($query) use ($expire_day) {
                $query
                    ->where('end_at', '>=', $expire_day->format('Y-m-d H:i:s'));
            })

            // has panel or banner
            ->where(function ($query) {
                $query
                    ->orWhereHas('user.membershipServices')
                    ->orWhereHas('user.bannerServices')
                    ->orWhereHas('user.itTakhfifServices');
            })

            // has contact in last 'contact.day' days
            ->whereHas('user.lastStoreRelation', function ($query) use ($contact_day) {
                $query
                    ->where('created_at', '>=', $contact_day->format('Y-m-d H:i:s'));
            });
    }


    /**
     * @param int $actionOffsetDay
     * @return Builder
     */
    public static function AdminCrmControllerMustFollowup($actionOffsetDay = 0): Builder
    {
        $contact_day = now();
        $contact_day->subSeconds(((int)Setting::get('contact.day', 30)) * 24 * 60 * 60 - (7 * 24 * 60 * 60) +
            ($actionOffsetDay * 24 * 60 * 60));


        return self::AdminCrmControllerMakeQuery()
            // no contact in last 'contact.day' days
            ->whereDoesntHave('user.lastStoreRelation', function ($query) use ($contact_day) {
                $query
                    ->where('created_at', '>=', $contact_day->format('Y-m-d H:i:s'));
            })

            // has active panel or active banner or ittakhfif
            ->where(function ($query) {
                $query
                    ->orWhereHas('user.activeMembershipService')
                    ->orWhereHas('user.activeBannerService')
                    ->orWhereHas('user.activeItTakhfifService');
            });
    }


    /**
     * @return Builder
     */
    public static function AdminCrmControllerMustCreateProduct(): Builder
    {
        $active_product = (int)Setting::get('active.product', 20);

        return self::AdminCrmControllerMakeQuery()
            ->whereHas('user.activeMembershipService')
            ->whereHas('user.prices', function ($query) {
                $query->where('status', 'p');
            }, '<', $active_product)
            ->where('basket', 'a');
    }

    /**
     * @return Builder
     */
    public static function AdminCrmControllerMustUpdatePrice(): Builder
    {
        $update_day = now();
        $update_day->subSeconds(((int)Setting::get('update.day', 12)) * 24 * 60 * 60);

        return self::AdminCrmControllerMakeQuery()
            ->whereHas('user.activeMembershipService')
            ->whereDoesntHave('user.prices', function ($query) use ($update_day) {
                $query
                    ->where('status', 'p')
                    ->where('updated_at', '>=', $update_day->format('Y-m-d H:i:s'));
            });
    }

    /**
     * @return Builder
     */
    public static function AdminCrmControllerMustActivateRobot(): Builder
    {
        return self::AdminCrmControllerMakeQuery()
            ->whereHas('user.activeMembershipService')
            ->where(function ($query) {
                $query
                    ->orWhereHas('user.bot', function ($query) {
                        $query->where('status', '<>', 'a');
                    })
                    ->orWhereDoesntHave('user.bot');
            })
            ->whereNotNull('website')
            ->where('website', '<>', '');
    }

    /**
     * @return Builder
     */
    public static function AdminCrmControllerStoreRelations(): Builder
    {
        return StoreRelation::query();
    }
}
