<?php

namespace App\Http\Controllers\Admin;


use App\Lib\Traits\BSendMessageTrait;
use App\Models\City;
use App\Models\CrmRecently;
use App\Events\CrmEvent;
use App\Helpers\Helper;
use App\Lib\Traits\ControllerAdminCrmTrait;
use App\Models\Relation2Tag;
use App\Models\RelationTag;
use App\Models\Seller;
use App\Models\State;
use App\Models\StoreColor;
use App\Models\StoreTag;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\SpaController;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * Class CrmController
 * @package App\Http\Controllers\Admin
 */
class CrmController extends SpaController
{

    use ControllerAdminCrmTrait;
    use BSendMessageTrait;

    protected $model = 'App\Models\Crm';
    protected $route = 'admin.crm';

    /**
     * @param $filters
     * @return mixed
     */
    protected function prepareFilters($filters): mixed
    {
        if (isset($filters['sort'])) {
            list($col, $dir) = explode('|', $filters['sort']);
        } else {
            $col = 'id';
            $dir = 'asc';
        }

        $user = Auth::user();

        $q = $filters['q'];
        $has_lat_long = $filters['has_lat_long'];
        $user_active = $filters['user_active'];
        $user_gender = $filters['user_gender'];
        $status = $filters['status'];
        $user_bot_status = $filters['user_bot_status'];
        $website = $filters['website'];
        $state_id = $filters['state_id'];
        $city_id = $filters['city_id'];
        $sales_expert_id = $filters['sales_expert_id'];
        $service_type = $filters['service_type'];
        $service_active = $filters['service_active'];
        $violation = $filters['violation'];
        $store_color = $filters['store_color'];
        $store_tag = $filters['store_tag'];
        $relation_tag = $filters['relation_tag'];
        $relation2_tag = $filters['relation2_tag'];
        $teaching = $filters['teaching'];
        $teaching_date = $filters['teaching_date'];
        $type = $filters['type'];
        $enamad = $filters['enamad'];
        $bot_cms = $filters['bot_cms'];

        //dd($bot_cms);
        return Seller::select(
            [
                'id',
                'user_id',
                'store_name',
                'store_name_official',
                'alias',
                'prices_count',
                //'store_file_id',
                'manager_name',
                'manager_email',
                'manager_file_id',
                'manager_gender',
                'website',
                'tel',
                'pre_tel',
                'fax',
                'pre_fax',
                'address',
                'telegram',
                'linkedin',
                'instagram',
                'status',
                'clicks_update',
                'clicks',
                'page_title',
                'meta_keywords',
                'meta_description',
                'created_at',
                'updated_at',
                'negative_score',
                'sales_expert_comment',
                'activity_description',
                'teaching_date',
                'teaching_person',
                'type',
                'basket',
                'agency',
                'national_card',
                'business_license',
                'address_document',
                DB::raw('(SELECT status FROM wp_api_enamads WHERE wp_api_enamads.id = wp_api_sellers.enamad_id) AS enamad'),
                DB::raw('(SELECT expdate FROM wp_api_enamads WHERE wp_api_enamads.id = wp_api_sellers.enamad_id) AS enamad_date'),
                DB::raw('(SELECT sr.id FROM wp_api_store_relations AS sr WHERE sr.store_id = wp_api_sellers.user_id ORDER BY sr.id DESC LIMIT 1) AS sr'),
                DB::raw('(SELECT sr2.id FROM wp_api_store_relations2 AS sr2 WHERE sr2.store_id = wp_api_sellers.user_id ORDER BY sr2.id DESC LIMIT 1) AS sr2'),
                DB::raw('(SELECT COUNT(*) FROM wp_api_store_relations AS temp LEFT JOIN wp_api_tasks AS temp1 ON temp1.id = temp.task_id WHERE temp.store_id = wp_api_sellers.user_id AND temp.task_id IS NOT NULL AND temp1.status = \'c\') AS tasks_count'),
                DB::raw('(SELECT mem.end_at FROM wp_api_membership_services AS mem WHERE mem.user_id = wp_api_sellers.user_id ORDER BY mem.end_at DESC LIMIT 1) AS mem'),
                DB::raw('(SELECT banner.end_at FROM wp_api_banner_services AS banner WHERE banner.user_id = wp_api_sellers.user_id ORDER BY banner.end_at DESC LIMIT 1) AS banner'),
                DB::raw('(SELECT ittakhfif.end_at FROM wp_api_it_takhfif_services AS ittakhfif WHERE ittakhfif.user_id = wp_api_sellers.user_id ORDER BY ittakhfif.end_at DESC LIMIT 1) AS ittakhfif'),
                DB::raw('(SELECT slider.end_at FROM wp_api_slider_services AS slider WHERE slider.user_id = wp_api_sellers.user_id ORDER BY slider.end_at DESC LIMIT 1) AS slider'),
            ])
            ->with([
                'user' => function ($query) {
                    $query
                        ->select('id', 'role_id', 'city_id', 'name', 'email', 'birth_date', 'gender', 'mobile', 'active',
                            'lastlogin_at', 'created_at')
                        ->withCount(['membershipServices', 'bannerServices', 'sliderServices',
                            'activeMembershipServices', 'prices', 'products',
                            'activePrices', 'inactivePrices', 'bannerServices', 'activeBannerServices', 'storeRelations',
                            'storeRelations2', 'itTakhfifServices']);
                },
                'user.city' => function ($query) {
                    $query->select('id', 'name', 'state_id');
                },
                'user.city.state' => function ($query) {
                    $query->select('id', 'name');
                },
                'user.storeColors',
                'user.storeTags' => function ($query) {
                    $query->select(['id', 'text']);
                },
                'user.bot' => function ($query) {
                    $query->select(['id', 'user_id', 'cms', 'status', 'comment']);
                },
                'user.activeMembershipService',
                'user.activeBannerService',
                'user.activeItTakhfifService',
                'user.lastStoreRelation',
                'user.lastStoreRelation.task',
                'user.membershipService' => function ($query) {
                    $query->select('id', 'user_id', 'active', 'end_at');
                },
                'logo',
                'user.documentExtras' => function ($query) {
                    $query->where('key', 'agency_name');
                },
                'user.documents',
                'user.collaboration'
            ])


//            documents
            // own
            ->where(function ($query) use ($user) {
                if ($user->can('onlyown', $this->model)) {
                    $query->whereHas('user.salesExperts', function ($query) use ($user) {
                        $query
                            ->where('sales_expert_id', $user->id)
                            ->where('api_sales_expert_store.active', 1);
                    });
                }
            })

            // search
            ->where(function ($query) use ($q) {
                if ($q !== null) {
                    $search = false;


                    if (stripos($q, 'id:') === 0) {
                        // q = id:?

                        $query->where('id', (int)substr($q, 3));

                        $search = true;
                    } elseif (stripos($q, 'product:') === 0) {

                        // q = product:??

                        $o = substr($q, 8, 1);
                        $v = (int)substr($q, 9);
                        if (in_array($o, ['>', '<', '='])) {
                            $query->whereHas('user.prices', function ($query) {

                            }, $o, $v);

                            $search = true;
                        }
                    } elseif (stripos($q, 'update:') === 0) {

                        // q = update:??
                        $o = substr($q, 7, 1);
                        $v = (int)substr($q, 8);
                        $date = Carbon::now();
                        $date->subDays($v);

                        switch ($o) {
                            case '=':
                                $s = $date->format('Y-m-d') . ' 00:00:00';
                                $e = $date->format('Y-m-d') . ' 23:59:59';

                                $query
                                    ->whereHas('user.prices', function ($query) use ($s, $e) {
                                        $query
                                            ->where('status', 'p')
                                            ->whereBetween('updated_at', [$s, $e]);
                                    })
                                    ->whereDoesntHave('user.prices', function ($query) use ($s, $e) {
                                        $query
                                            ->where('status', 'p')
                                            ->where('updated_at', '>', $e);
                                    });
                                break;
                            case '>':
                                $date = $date->format('Y-m-d') . ' 00:00:00';
                                $query
                                    ->whereDoesntHave('user.prices', function ($query) use ($date) {
                                        $query
                                            ->where('status', 'p')
                                            ->where('updated_at', '>', $date);
                                    })
                                    ->whereHas('user.prices', function ($query) use ($date) {
                                        $query
                                            ->where('status', 'p')
                                            ->where('updated_at', '<', $date);
                                    });
                                break;
                            case '<':
                                $date = $date->format('Y-m-d') . ' 00:00:00';
                                $query->whereHas('user.prices', function ($query) use ($date) {
                                    $query
                                        ->where('status', 'p')
                                        ->where('updated_at', '>', $date);
                                });
                                break;
                        }

                        $search = true;
                    }


                    if ($search === false) {
                        // q = ?

                        $query
                            ->orWhere('store_name', 'like', '%' . $q . '%')
                            ->orWhere('manager_name', 'like', '%' . $q . '%')
                            ->orWhere('manager_email', 'like', '%' . $q . '%')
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
                                    $query->orWhere('name', 'like', '%' . $q . '%')
                                        ->orWhere('email', 'like', '%' . $q . '%')
                                        ->orWhere('mobile', 'like', '%' . $q . '%');
                                });

                            });
                    }

                }
            })

            // filter on enamad
            ->where(function ($query) use ($enamad) {
                if ($enamad !== null) {
                    if ($enamad == 'n') {
                        $query->whereDoesntHave('enamad');
                    } else {
                        $query->whereHas('enamad', function ($innerQuery) use ($enamad) {
                            $innerQuery->where('status', $enamad);
                        });
                    }
                }
            })

            // filter has lat long
            ->where(function ($query) use ($has_lat_long) {
                if ($has_lat_long === "true") {
                    $query->whereNotNull('lat')->orWhere('lat', '<>', '');
                } else if ($has_lat_long === "false") {
                    $query->whereNull('lat')->orWhere('lat', '');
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

            // filter on type
            ->where(function ($query) use ($type) {
                if ($type !== null) {
                    $query->where('type', $type);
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

            // filter on sales_expert_id
            ->where(function ($query) use ($sales_expert_id) {
                if ($sales_expert_id !== null) {
                    $sales_expert_id = (int)$sales_expert_id;

                    if ($sales_expert_id === 0) {
                        $user_id = array_map(function ($temp) {
                            return $temp->store_id;
                        }, DB::table('api_sales_expert_store')
                            ->whereNull('sales_expert_id')
                            ->where('active', 1)
                            ->get()
                            ->toArray());

                        $query
                            ->whereDoesntHave('user.salesExperts')
                            ->orWhereIn('user_id', $user_id);
                    } else {
                        $query->whereHas('user.salesExperts', function ($query) use ($sales_expert_id) {
                            $query
                                ->where('sales_expert_id', $sales_expert_id)
                                ->where('api_sales_expert_store.active', 1);
                        });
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
                            $status_value = $service_active === 'a' ? '1' : '0';
                            break;
                        case 'banner':
                            $relation = 'user.bannerServices';
                            $status_field = 'active';
                            $status_value = $service_active === 'a' ? '1' : '0';
                            break;
                        case 'ittakhfif':
                            $relation = 'user.itTakhfifService';
                            $status_field = 'active';
                            $status_value = $service_active === 'a' ? '1' : '0';
                            break;
                        case 'slider':
                            $relation = 'user.sliderServices';
                            $status_field = 'active';
                            $status_value = $service_active === 'a' ? '1' : '0';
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


                    if (in_array($service_active, ['1w', '2w', '1m', '2m', '-1w', '-2w', '-1m'])) {
                        $start = $start->format('Y-m-d H:i:s');
                        $end = $end->format('Y-m-d H:i:s');

                        if (in_array($service_active, ['1w', '2w', '1m', '2m'])) {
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

            // filter on store_color
            ->where(function ($query) use ($store_color) {
                if ($store_color !== null) {
                    $query->whereHas('user.storeColors', function ($query) use ($store_color) {
                        $query->where('store_color_id', $store_color);
                    });
                }
            })

            // filter on store_tag
            ->where(function ($query) use ($store_tag) {
                if ($store_tag !== null) {
                    //echo $store_tag;exit;
                    $query->whereHas('user.storeTags', function ($query) use ($store_tag) {
                        $query->where('store_tag_id', $store_tag);
                    });
                }
            })

            // filter on relation_tag
            ->where(function ($query) use ($relation_tag) {
                if ($relation_tag !== null) {
                    if ($relation_tag < 0) {
                        $query->whereDoesntHave('user.storeRelations.tags', function ($query) use ($relation_tag) {
                            $query->where('id', -$relation_tag);
                        });
                    } else {
                        $query->whereHas('user.storeRelations.tags', function ($query) use ($relation_tag) {
                            $query->where('id', $relation_tag);
                        });
                    }
                }
            })

            // filter on relation2_tag
            ->where(function ($query) use ($relation2_tag) {
                if ($relation2_tag !== null) {
                    if ($relation2_tag < 0) {
                        $query->whereDoesntHave('user.storeRelations2.tags', function ($query) use ($relation2_tag) {
                            $query->where('id', -$relation2_tag);
                        });
                    } else {
                        $query->whereHas('user.storeRelations2.tags', function ($query) use ($relation2_tag) {
                            $query->where('id', $relation2_tag);
                        });
                    }
                }
            })

            // filter on teaching
            ->where(function ($query) use ($teaching) {
                if ($teaching !== null) {
                    switch ($teaching) {
                        case '1':
                            $query->where('teaching_date', '<>', '0000-00-00 00:00:00');
                            break;
                        case '0':
                            $query->where('teaching_date', '0000-00-00 00:00:00');
                            break;
                    }
                }
            })

            // filter on teaching_date
            ->where(function ($query) use ($teaching_date) {
                if ($teaching_date !== null) {
                    $date = Carbon::now();
                    $date = new Carbon($date->format('Y-m-d') . ' 00:00:00');
                    $date->subDays((int)$teaching_date);

                    $query->where('teaching_date', '>=', $date->format('Y-m-d H:i:s'));
                }
            })

            // filter on bot_cms
            ->where(function ($query) use ($bot_cms) {
                if ($bot_cms !== null) {
                    $query->whereHas('user.bot', function ($query) use ($bot_cms) {
                        $query->where('cms', $bot_cms);
                    });
                }
            })
            ->orderBy($col, $dir);
    }

    /**
     * @param Request $request
     * @return View|LengthAwarePaginator
     * @throws AuthorizationException
     */
    public function index(Request $request): View|LengthAwarePaginator
    {
        // Check authorization
        $this->authorize('_list', $this->model);

        $user = Auth::user();

        if ($request->wantsJson()) {

            $filters = [
                'has_lat_long' => $request->input('has_lat_long'),
                'sort' => $request->input('sort', 'id|asc'),
                'q' => $request->input('q', null),
                'user_active' => $request->input('user_active', null),
                'user_gender' => $request->input('user_gender', null),
                'status' => $request->input('status', null),
                'user_bot_status' => $request->input('user_bot_status', null),
                'website' => $request->input('website', null),
                'state_id' => $request->input('state_id', null),
                'city_id' => $request->input('city_id', null),
                'sales_expert_id' => $request->input('sales_expert_id', null),
                'service_type' => $request->input('service_type', null),
                'service_active' => $request->input('service_active', null),
                'violation' => $request->input('violation', null),
                'store_color' => $request->input('store_color', null),
                'store_tag' => $request->input('store_tag', null),
                'relation_tag' => $request->input('relation_tag', null),
                'relation2_tag' => $request->input('relation2_tag', null),
                'teaching' => $request->input('teaching', null),
                'teaching_date' => $request->input('teaching_date', null),
                'type' => $request->input('type', null),
                'enamad' => $request->input('enamad', null),
                'bot_cms' => $request->input('bot_cms', null),
            ];

            $per_page = Setting::get('back.perpage', 20);

            $sellers_query = $this->prepareFilters($filters);

            $stores = $sellers_query->paginate($per_page);

            foreach ($stores as $i => $store) {
                if ($store->user->documents) {
                    $documents = ['national_card', 'address_document', 'business_license'];
                    foreach ($documents as $document) {
                        $name = $document . '_reason';
                        $store->$name = $store->user->documents->where('type', $document)->last()->description ?? '-';
                    }
                }
                $store->calculateExpireDaysPanel();
                $store->calculateExpireDaysBanner();
                $store->calculateExpireDaysSlider();
                $store->calculateExpireDaysItTakhfif();
                //         * agency
                //         * national_card
                //         * business_license
                //         * address_document'

                if ($store->user->collaboration) {
                    $store->user->collaboration->append(['total_service_human']);
                }
            }


            return $stores;
        }

        $allColors = StoreColor::select('id AS value', 'color AS text')->orderBy('id', 'asc')->get();
        $allStates = State::select('id AS value', 'name AS text')->orderBy('name', 'asc')->get();
        $allCities = City::select('id AS value', 'name AS text', 'state_id')->orderBy('name', 'asc')->get();
        $allSalesExperts = User::select('id AS value', 'name AS text', 'active AS status')
            ->whereHas('role', function ($query) {
                $query->where('is_sales_expert', 1);
            })
            ->orderBy('active', 'desc')->orderBy('name', 'asc')->get();
        $allStoreTags = StoreTag::select('id AS value', 'text')->orderBy('text', 'asc')->get();
        $allRelationTags = RelationTag::select('id AS value', 'text')->orderBy('text', 'asc')->get();
        $allRelation2Tags = Relation2Tag::select('id AS value', 'text')->orderBy('text', 'asc')->get();

        $crmRecently = CrmRecently::select('store_id', 'admin_id')
            ->with(['store.seller'])
            ->where('admin_id', $user->id)
            ->orderBy('id', 'desc')
            ->distinct()
            ->take(20)
            ->get();

        return view($this->route . '.index',
            [
                'user' => Auth::user()->load(['membershipService', 'bannerService', 'itTakhfifService', 'sliderService']),
                'allColors' => $allColors,
                'allStates' => $allStates,
                'allCities' => $allCities,
                'allSalesExperts' => $allSalesExperts,
                'allStoreTags' => $allStoreTags,
                'allRelationTags' => $allRelationTags,
                'allRelation2Tags' => $allRelation2Tags,
                'crmRecently' => $crmRecently,
            ]);
    }

    /**
     * @param Request $request
     * @param $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function updateStoreColors(Request $request, $id): JsonResponse
    {
        // Check authorization
        $this->authorize('update', $this->model);


        // onlyown check
        $user = Auth::user();
        $onlyOwn = $user->can('onlyown', $this->model);
        $seller = Seller::findOrFail($id);
        if ($onlyOwn) {
            if (!$seller->user->sales_expert ||
                ($seller->user->sales_expert && $seller->user->sales_expert->id !== $user->id)
            ) {
                abort(404);
            }
        }


        $data = $request->only('store_colors');


        $seller->user->storeColors()->sync($data['store_colors']);

        // event
        event(new CrmEvent($seller->user));

        return response()->json(['message' => 'Successfully updated.'], 201);
    }

    /**
     * @param Request $request
     * @param $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function updateStoreTags(Request $request, $id): JsonResponse
    {
        // Check authorization
        $this->authorize('update', $this->model);


        // onlyown check
        $user = Auth::user();
        $onlyOwn = $user->can('onlyown', $this->model);
        $seller = Seller::findOrFail($id);
        if ($onlyOwn) {
            if (!$seller->user->sales_expert ||
                ($seller->user->sales_expert && $seller->user->sales_expert->id !== $user->id)
            ) {
                abort(404);
            }
        }

        $data = $request->only('store_tags');

        $seller->user->storeTags()->sync($data['store_tags']);

        // event
        event(new CrmEvent($seller->user));

        return response()->json(['message' => 'Successfully updated.'], 201);
    }

    /**
     * @param Request $request
     * @param $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function updateSalesExpertComment(Request $request, $id): JsonResponse
    {

        // Check authorization
        $this->authorize('update', $this->model);


        // onlyown check
        $user = Auth::user();
        $onlyOwn = $user->can('onlyown', $this->model);
        $seller = Seller::findOrFail($id);
        if ($onlyOwn) {
            if (!$seller->user->sales_expert ||
                ($seller->user->sales_expert && $seller->user->sales_expert->id !== $user->id)
            ) {
                abort(404);
            }
        }

        $data = $request->only('sales_expert_comment');

        $seller->update($data);

        // event
        event(new CrmEvent($seller->user));

        return response()->json(['message' => 'Successfully updated.'], 201);
    }

    /**
     * @param Request $request
     * @param $id
     * @return mixed
     * @throws AuthorizationException
     */
    public function bannerServices(Request $request, $id): mixed
    {
        //return [];
        // Check authorization
        $this->authorize('_list', 'App\Models\BannerService');

        // onlyown check
        $user = Auth::user();
        $onlyOwn = $user->can('onlyown', $this->model);
        $seller = Seller::findOrFail($id);
        if ($onlyOwn) {
            if (!$seller->user->sales_expert ||
                ($seller->user->sales_expert && $seller->user->sales_expert->id !== $user->id)
            ) {
                abort(404);
            }
        }


        list($col, $dir) = explode('|', $request->input('sort', 'end_at|desc'));
        $per_page = Setting::get('back.perpage', 20);

        return $seller->user->bannerServices()
            ->with([
                'modules.images',
                'modules.moduleposition',
                'modules.categories' => function ($query) {
                    $query->select('id', 'name');
                },
                'modules.pages' => function ($query) {
                    $query->select('id', 'name');
                },
            ])
            ->orderBy($col, $dir)
            ->paginate($per_page);
    }

    /**
     * @param Request $request
     * @param $id
     * @return mixed
     * @throws AuthorizationException
     */
    public function storeRelations(Request $request, $id): mixed
    {
        // Check authorization
        $this->authorize('_list', 'App\Models\StoreRelation');

        // onlyown check
        $user = Auth::user();
        $onlyOwn = $user->can('onlyown', $this->model);
        $seller = Seller::findOrFail($id);
        if ($onlyOwn) {
            if (!$seller->user->sales_expert ||
                ($seller->user->sales_expert && $seller->user->sales_expert->id !== $user->id)
            ) {
                abort(404);
            }
        }


        list($col, $dir) = explode('|', $request->input('sort', 'created|desc'));
        $per_page = Setting::get('back.perpage', 20);
        $q = $request->input('q', null);
        $tag = $request->input('tag', null);

        return $seller->user->StoreRelations()
            ->with([
                'admin',
                'tags',
                'task',
                'task.storeRelation' => function ($query) {
                    $query->select('id', 'store_id', 'store_id', 'admin_id', 'text', 'task_id');
                },
                'task.storeRelation.admin' => function ($query) {
                    $query->select('id', 'name');
                },
                'task.storeRelation.store' => function ($query) {
                    $query->select('id');
                },
                'task.storeRelation.store.seller' => function ($query) {
                    $query->select('id', 'user_id', 'store_name', 'alias');
                },
            ])
            ->where(function ($query) use ($q) {
                if ($q !== null) {
                    if (stripos($q, 'id:') === 0) {
                        $query->where('id', (int)substr($q, 3));
                    } else {
                        $query
                            ->where('text', 'like', '%' . $q . '%');
                    }
                }
            })
            ->where(function ($query) use ($tag) {
                if ($tag !== null) {
                    $query->whereHas('tags', function ($query) use ($tag) {
                        $query->where('relation_tag_id', $tag);
                    });
                }
            })
            ->orderBy($col, $dir)
            ->paginate($per_page);
    }

    /**
     * @param Request $request
     * @param $id
     * @return mixed
     * @throws AuthorizationException
     */
    public function storeRelations2(Request $request, $id): mixed
    {
        // Check authorization
        $this->authorize('_list', 'App\Models\StoreRelation2');

        // onlyown check
        $user = Auth::user();
        $onlyOwn = $user->can('onlyown', $this->model);
        $seller = Seller::findOrFail($id);
        if ($onlyOwn) {
            if (!$seller->user->sales_expert ||
                ($seller->user->sales_expert && $seller->user->sales_expert->id !== $user->id)
            ) {
                abort(404);
            }
        }


        list($col, $dir) = explode('|', $request->input('sort', 'created|desc'));
        $per_page = Setting::get('back.perpage', 20);
        $q = $request->input('q', null);
        $tag = $request->input('tag', null);

        return $seller->user->StoreRelations2()
            ->with(['admin', 'tags'])
            ->where(function ($query) use ($q) {
                if ($q !== null) {
                    if (stripos($q, 'id:') === 0) {
                        $query->where('id', (int)substr($q, 3));
                    } else {
                        $query
                            ->where('text', 'like', '%' . $q . '%');
                    }
                }
            })
            ->where(function ($query) use ($tag) {
                if ($tag !== null) {
                    $query->whereHas('tags', function ($query) use ($tag) {
                        $query->where('relation2_tag_id', $tag);
                    });
                }
            })
            ->orderBy($col, $dir)
            ->paginate($per_page);
    }

    /**
     * @param Request $request
     * @param $id
     * @return mixed
     * @throws AuthorizationException
     */
    public function membershipServices(Request $request, $id): mixed
    {
        // Check authorization
        $this->authorize('_list', 'App\Models\MembershipService');

        // onlyown check
        $user = Auth::user();
        $onlyOwn = $user->can('onlyown', $this->model);
        $seller = Seller::findOrFail($id);
        if ($onlyOwn) {
            if (!$seller->user->sales_expert ||
                ($seller->user->sales_expert && $seller->user->sales_expert->id !== $user->id)
            ) {
                abort(404);
            }
        }

        list($col, $dir) = explode('|', $request->input('sort', 'end_at|desc'));
        $per_page = Setting::get('back.perpage', 20);

        return $seller->user->membershipServices()
            ->orderBy($col, $dir)
            ->paginate($per_page);
    }


    /**
     * @param Request $request
     * @param $id
     * @return JsonResponse
     */
    public function membershipServiceGetStartAt(Request $request, $id): JsonResponse
    {
        $seller = Seller::findOrFail($id);

        $last_service = $seller->user->membershipServices()->orderBy('end_at', 'desc')->first();
        if ($last_service) {
            return response()->json(['start_at' => mb_substr($last_service->end_at, 0, 16)], 200);
        } else {
            $start_at = Carbon::now();
            $start_at = Helper::toJalali($start_at);

            return response()->json(['start_at' => mb_substr($start_at, 0, 16)], 200);
        }
    }

    /**
     * @param array $ids
     * @return mixed
     */
    private function getUsersBySelectedIds(array $ids = []): mixed
    {
        return User::select(['id', 'name', 'email', 'mobile'])
            ->whereHas('seller', function ($query) use ($ids) {
                $query->whereIn('id', $ids);
            })
            ->get();
    }

    /**
     * @param array $ids
     * @return mixed
     */
    private function getUsersBySelected(array $ids = []): mixed
    {
        return User::whereHas('seller', function ($query) use ($ids) {
            $query->whereIn('id', $ids);
        })
            ->get();
    }

    /**
     * @param array $filters
     * @return mixed
     */
    private function getUsersByFilter(array $filters): mixed
    {
        $sellers_query = $this->prepareFilters($filters);
        $sellers = $sellers_query->get();
        $ids = $sellers->pluck('id')->toArray();
        return User::whereHas('seller', function ($query) use ($ids) {
            $query->whereIn('id', $ids);
        })
            ->get();

    }


    /**
     * @param Request $request
     * @return mixed
     * @throws AuthorizationException
     */
    public function mustContact(Request $request): mixed
    {
        // Check authorization
        $this->authorize('dashboard', $this->model);

        // Make query
        $query = $this->AdminCrmControllerMustContact();

        // Return stores
        return $this->AdminCrmControllerStores($request, $query);
    }

    /**
     * @param Request $request
     * @return mixed
     * @throws AuthorizationException
     */
    public function mustContactForExtend(Request $request): mixed
    {
        // Check authorization
        $this->authorize('dashboard', $this->model);

        // Make query
        $query = $this->AdminCrmControllerMustContactForExtend();

        // Return stores
        return $this->AdminCrmControllerStores($request, $query);
    }

    /**
     * @param Request $request
     * @return mixed
     * @throws AuthorizationException
     */
    public function mustContract(Request $request): mixed
    {
        // Check authorization
        $this->authorize('dashboard', $this->model);

        // Make query
        $query = $this->AdminCrmControllerMustContract();

        // Return stores
        return $this->AdminCrmControllerStores($request, $query);
    }

    /**
     * @param Request $request
     * @return mixed
     * @throws AuthorizationException
     */
    public function mustExtend(Request $request): mixed
    {
        // Check authorization
        $this->authorize('dashboard', $this->model);

        // Make query
        $query = $this->AdminCrmControllerMustExtend();

        // Return stores
        return $this->AdminCrmControllerStores($request, $query);
    }

    /**
     * @param Request $request
     * @return mixed
     * @throws AuthorizationException
     */
    public function mustFollowup(Request $request): mixed
    {
        // Check authorization
        $this->authorize('dashboard', $this->model);

        // Make query
        $query = $this->AdminCrmControllerMustFollowup();

        // Return stores
        return $this->AdminCrmControllerStores($request, $query);
    }

    /**
     * @param Request $request
     * @return mixed
     * @throws AuthorizationException
     */
    public function mustCreateProduct(Request $request): mixed
    {
        // Check authorization
        $this->authorize('dashboard', $this->model);

        // Make query
        $query = $this->AdminCrmControllerMustCreateProduct();

        // Return stores
        return $this->AdminCrmControllerStores($request, $query);
    }

    /**
     * @param Request $request
     * @return mixed
     * @throws AuthorizationException
     */
    public function mustUpdatePrice(Request $request): mixed
    {
        // Check authorization
        $this->authorize('dashboard', $this->model);

        // Make query
        $query = $this->AdminCrmControllerMustUpdatePrice();

        // Return stores
        return $this->AdminCrmControllerStores($request, $query);
    }

    /**
     * @param Request $request
     * @return mixed
     * @throws AuthorizationException
     */
    public function mustActivateRobot(Request $request): mixed
    {
        // Check authorization
        $this->authorize('dashboard', $this->model);

        // Make query
        $query = $this->AdminCrmControllerMustActivateRobot();

        // Return stores
        return $this->AdminCrmControllerStores($request, $query);
    }

    /**
     * @param Request $request
     * @return mixed
     * @throws AuthorizationException
     */
    public function freeStores(Request $request): mixed
    {
        // Check authorization
        $this->authorize('dashboard', $this->model);

        // Make query
        $query = $this->AdminCrmControllerFreeStores();

        // Return stores
        return $this->AdminCrmControllerStores($request, $query);
    }

    /**
     * @param Request $request
     * @return mixed
     * @throws AuthorizationException
     */
    public function registeredStores(Request $request): mixed
    {
        // Check authorization
        $this->authorize('dashboard', $this->model);

        // Make query
        $query = $this->AdminCrmControllerRegisteredStores();

        // Return stores
        return $this->AdminCrmControllerStores($request, $query);
    }

    /**
     * @param Request $request
     * @return mixed
     * @throws AuthorizationException
     */
    public function pauseStores(Request $request): mixed
    {
        // Check authorization
        $this->authorize('dashboard', $this->model);

        // Make query
        $query = $this->AdminCrmControllerPauseStores();

        // Return stores
        return $this->AdminCrmControllerStores($request, $query);
    }

    /**
     * @param Request $request
     * @return mixed
     * @throws AuthorizationException
     */
    public function pauseToFreeStores(Request $request): mixed
    {
        // Check authorization
        $this->authorize('dashboard', $this->model);

        // Make query
        $query = $this->AdminCrmControllerPauseToFreeStores();

        // Return stores
        return $this->AdminCrmControllerStores($request, $query);
    }

    /**
     * @param Request $request
     * @return mixed
     * @throws AuthorizationException
     */
    public function blackStores(Request $request): mixed
    {
        // Check authorization
        $this->authorize('dashboard', $this->model);

        // Make query
        $query = $this->AdminCrmControllerBlackStores();

        // Return stores
        return $this->AdminCrmControllerStores($request, $query);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function assignBySame(Request $request): JsonResponse
    {
        // Check authorization
        $this->authorize('manage', $this->model);


        $n = $this->AdminCrmControllerAssign($request);

        if (!$n) {
            return response()->json(['message' => 'هیچ فروشگاهی ارجاع نشد!'], 500);
        }

        return response()->json(['message' => $n . ' ' . 'فروشگاه با موفقیت ارجاع شد.'], 200);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function assignByPerformance(Request $request): JsonResponse
    {
        // Check authorization
        $this->authorize('assign1', 'App\Models\Seller');

        $n = $this->AdminCrmControllerAssign($request, false);

        if (!$n) {
            return response()->json(['message' => 'هیچ فروشگاهی ارجاع نشد!'], 500);
        }

        return response()->json(['message' => $n . ' ' . 'فروشگاه با موفقیت ارجاع شد.'], 200);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     * @throws ValidationException
     */
    public function changeBlackListStatus(Request $request): JsonResponse
    {
        Validator::make($request->all(), [
            'id' => ['required'],
        ])->validate();
        $seller = Seller::find($request->id);
        if ($seller->basket === 'b') {
            $this->authorize('unblack', 'App\Models\Seller');
            $seller->basket = 'f';//f => free
            $seller->status = 'p';//p => pending
            if (!$seller->user->active_mobile || !$seller->user->active_email) {
                $seller->user->active = 2;
            } else {
                $seller->user->active = 1;
            }
            $message = 'با موفقیت از BlackList خارج شد!';
        } else {
            $this->authorize('black', 'App\Models\Seller');
            if ($seller->basket === 'a' || $seller->user->salesExpert) {
                self::doAssignStore($seller, null, false);
            }
            $seller->basket = 'b';//b => basket
            $seller->status = 'r';//r => rejected
            $seller->user->active = 0;
            $message = 'با موفقیت به BlackList اضافه شد !';
        }
        $seller->user->save();
        $seller->save();
        return response()->json(['message' => $message]);
    }

    public function statisticsFetch()
    {
        return auth()->user()->calculateSalesExpertStoresServicesCount();
    }

}
