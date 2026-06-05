<?php

namespace App\Http\Controllers\Admin;


use App\Lib\Traits\BSendMessageTrait;
use App\Models\City;
use App\Models\Enamad;
use App\Events\CrmEvent;
use App\Events\ProductEvent;
use App\Helpers\Helper;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PublishableTrait;
use App\Lib\Traits\ControllerAdminCrmTrait;
use App\Notifications\AdminMessage;
use App\Models\Pack;
use App\Models\Product;
use App\Models\Role;
use App\Models\SalesExpertStore;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Models\Seller;
use App\Models\Setting;
use App\Models\State;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\Admin\SellerRequest;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\View\View;


/**
 * Class SellerController
 * @package App\Http\Controllers\Admin
 */
class SellerController extends AdminController
{

    use PublishableTrait;
    use ControllerAdminCrmTrait;
    use BSendMessageTrait;

    protected $model = 'App\Models\Seller';
    protected $route = 'admin.sellers';


    /**
     * @param $filters
     * @return Builder
     */
    protected function prepareFilters($filters): Builder
    {
        if (isset($filters['sort'])) {
            list($col, $dir) = explode('|', $filters['sort']);
        } else {
            $col = 'id';
            $dir = 'asc';
        }

        $q = $filters['q'];
        $service_status = $filters['service_status'];
        $review_status = $filters['review_status'];
        $account_status = $filters['account_status'];
        $robot_status = $filters['robot_status'];
        $city_id = $filters['city_id'];
        $state_id = $filters['state_id'];
        $gender = $filters['gender'];
        $website = $filters['website'];
        $sales_expert_id = $filters['sales_expert_id'];
        $enamad = $filters['enamad'];

        $db_prefix = Config::get('database.connections.mysql.prefix');

        return Seller::with(['user.city.state', 'user.bot', 'user.membershipService', 'user.activeMembershipService', 'enamad'])

            // search
            
            ->where(function ($query) use ($q, $db_prefix) {
                if ($q !== null) {
                    $search = false;

                    if (stripos($q, 'id:') === 0) {
                        $query->where('id', (int)substr($q, 3));

                        $search = true;
                    } elseif (stripos($q, 'product:') === 0) {
                        $o = substr($q, 8, 1);
                        $v = (int)substr($q, 9);
                        if (in_array($o, ['>', '<', '='])) {
                            $query->where(DB::raw('(SELECT COUNT(*) FROM ' . $db_prefix .
                                'api_prices WHERE ' . $db_prefix . 'api_prices.user_id = ' . $db_prefix . 'api_sellers.user_id)'), $o, $v);

                            $search = true;
                        }
                    } elseif (stripos($q, 'update:') === 0) {
                        $o = substr($q, 7, 1);
                        switch ($o) {
                            case '>':
                                $o = '<';
                                break;
                            case '<':
                                $o = '>';
                                break;
                            case '=':
                                break;
                        }
                        $v = (int)substr($q, 8);
                        $date = Carbon::now();
                        $date->subDays($v);
                        if (in_array($o, ['>', '<', '='])) {
                            $q = DB::raw('(SELECT updated_at FROM ' . $db_prefix .
                                'api_prices WHERE ' . $db_prefix . 'api_prices.user_id = ' . $db_prefix . 'api_sellers.user_id AND ' .
                                $db_prefix . 'api_prices.status = \'p\' ORDER BY updated_at desc LIMIT 1)');

                            if ($o == '=') {
                                $s = $date->format('Y-m-d') . ' 00:00:00';
                                $e = $date->format('Y-m-d') . ' 23:59:59';
                                $query->whereBetween($q, [$s, $e]);
                            } else {
                                $query->where($q, $o, $date);
                            }

                            $search = true;
                        }
                    }


                    if ($search === false) {
                        $query
                            ->orWhere('store_name', 'like', '%' . $q . '%')
                            ->orWhere('manager_name', 'like', '%' . $q . '%')
                            ->orWhere('website', 'like', '%' . $q . '%')
                            ->orWhere('tel', 'like', '%' . $q . '%')
                            ->orWhere('fax', 'like', '%' . $q . '%')
                            ->orWhere('alias', 'like', '%' . $q . '%')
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
            ->where(function ($query) use ($service_status) {
                if ($service_status !== null) {
                    if ($service_status == 'na') {
                        $query->whereDoesntHave('user.membershipService');
                    } else {
                        $query->whereHas('user.membershipService', function ($query) use ($service_status) {
                            if (in_array($service_status, ['1w', '2w', '1m', '-1w', '-2w', '-1m'])) {
                                $start = Carbon::now();
                                $end = Carbon::now();

                                switch ($service_status) {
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

                                $query->whereBetween('end_at', [$start, $end]);
                            } else {
                                $query->where('active', $service_status);
                            }
                        });
                    }
                }
            })

            // filter on enamad
            ->where(function ($query) use ($enamad) {
                if ($enamad !== null) {
                    $query->whereHas(['enamad' => function ($queryEnamad) use ($enamad) {
                        $queryEnamad->where('status', $enamad);
                    }]);
                }
            })

            // filter on review_status
            ->where(function ($query) use ($review_status) {
                if ($review_status !== null) {
                    $query->where('status', $review_status);
                }
            })

            // filter on account_status
            ->where(function ($query) use ($account_status) {
                if ($account_status !== null) {
                    $query->whereHas('user', function ($query) use ($account_status) {
                        $query->where('active', $account_status);
                    });
                }
            })

            // filter on robot_status
            ->where(function ($query) use ($robot_status) {
                if ($robot_status !== null) {
                    if ($robot_status == 'na') {
                        $query->whereDoesntHave('user.bot');
                    } else {
                        $query->whereHas('user.bot', function ($query) use ($robot_status) {
                            $query->where('status', $robot_status);
                        });
                    }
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

            // filter on state_id
            ->where(function ($query) use ($state_id) {
                if ($state_id !== null) {
                    $query->whereHas('user.city', function ($query) use ($state_id) {
                        $query->where('state_id', $state_id);
                    });
                }
            })

            // filter on gender
            ->where(function ($query) use ($gender) {
                if ($gender !== null) {
                    $query->whereHas('user', function ($query) use ($gender) {
                        $query->where('gender', $gender);
                    });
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
            ->orderBy($col, $dir);
    }

    /**
     * @param Request $request
     * @return LengthAwarePaginator|View
     * @throws AuthorizationException
     */
    public function index(Request $request): LengthAwarePaginator|View
    {
        // Check authorization
        $this->authorize('_list', $this->model);

        if ($request->wantsJson()) {
            $filters = [
                'sort' => $request->input('sort', 'id|asc'),
                'q' => $request->input('q', null),
                'service_status' => $request->input('service_status', null),
                'review_status' => $request->input('review_status', null),
                'account_status' => $request->input('account_status', null),
                'robot_status' => $request->input('robot_status', null),
                'city_id' => $request->input('city_id', null),
                'state_id' => $request->input('state_id', null),
                'gender' => $request->input('gender', null),
                'website' => $request->input('website', null),
                'sales_expert_id' => $request->input('sales_expert_id', null),
                'enamad' => $request->input('enamad', null),
            ];

            $per_page = Setting::get('back.perpage', 20);

            $sellers_query = $this->prepareFilters($filters);
            return $sellers_query->paginate($per_page);
        }

        $allstates = State::select('id AS value', 'name AS text')->orderBy('name', 'asc')->get();
        $allcities = City::select('id AS value', 'name AS text', 'state_id')->orderBy('name', 'asc')->get();

        $allSalesExperts = User::select('id AS value', 'name AS text')
            ->whereHas('role', function ($query) {
                $query->where('is_sales_expert', 1);
            })
            ->orderBy('name', 'asc')->get();
        return view($this->route . '.index', [
            'user' => Auth::user(),
            'allstates' => $allstates,
            'allcities' => $allcities,
            'allSalesExperts' => $allSalesExperts,
        ]);
    }


    /**
     * @return array|View
     * @throws AuthorizationException
     */
    public function create(): array|View
    {
        parent::create1();


        // get states
        $states = State::pluckGroupCities();

        $mergeData = [
            'passage' => null,
            'states' => $states,
            'states2' => State::with('cities')->get(),
            'pre_codes' => City::select('api_cities.id', 'api_states.code')
                ->leftJoin('api_states', 'api_states.id', '=', 'api_cities.state_id')->get(),
        ];


        return view($this->route . '.create', [], $mergeData);
    }


    /**
     * @param $id
     * @return View
     * @throws AuthorizationException
     */
    public function edit($id): View
    {
        $data = parent::editData($id);
        $currentUser = Auth::user();

        // get states
        $states = State::pluckGroupCities();
        $user = $data['seller']->user;


        $allSalesExperts = User::select('id AS value', 'name AS text')
            ->where(function ($query) {
                $sales_experts_roles_ids = array_map(function ($r) {
                    return $r['id'];
                }, Role::select('id')->where('is_sales_expert', 1)->get()->toArray());
                $query->whereIn('role_id', $sales_experts_roles_ids);
            })
            ->orderBy('name', 'asc')->get();

        $mergeData = [
            'passage' => $user->seller->passage,
            'states' => $states,
            'states2' => State::with('cities')->get(),
            'user' => $user,
            'currentuser' => $currentUser,
            'allSalesExperts' => $allSalesExperts,
            'pre_codes' => City::select('api_cities.id', 'api_states.code')
                ->leftJoin('api_states', 'api_states.id', '=', 'api_cities.state_id')->get(),
        ];


        return view($this->route . '.edit', $data, $mergeData);
    }


    /**
     * @param SellerRequest $request
     * @return RedirectResponse
     * @throws AuthorizationException
     */
    public function store(SellerRequest $request): RedirectResponse
    {
        // Check authorization
        $this->authorize('create', $this->model);

        // Get request data
        $data = $request->only('user_id', 'store_name', 'store_file_id', 'manager_name', 'manager_email',
            'manager_file_id', 'manager_gender', 'operator_name', 'operator_email', 'operator_file_id',
            'operator_gender', 'operator_birth_date', 'website', 'tel', 'fax', 'pre_tel', 'pre_fax',
            'address', 'activity_description', 'telegram', 'linkedin', 'instagram', 'status', 'page_title',
            'meta_keywords', 'meta_description', 'negative_score', 'enamad_date_fa', 'enamad', 'enamad_link'
        );
        $user = Auth::user();
        if ($user->cant('status', $this->model)) {
            unset($data['status']);
        }

        // check enamad
        $data = Helper::checkEnamad($data);

        // Create object
        $data['website'] = trim($data['website'], '/');
        $upData = [
            'domain' => $data['website'],
            'enamad' => $data['enamad_link'],
            'passage_id' => $data['passage_id'] ?? null,
            'owner' => '',
            'approvedate' => '',
            'approvedate_gregorian' => '',
            'expdate' => '',
            'expdate_gregorian' => '',
            'address' => '',
            'telephone' => '',
            'geo_point' => '[]',
            'email' => '',
            'answer_time' => '',
            'extra' => '[]',
            'more_extra' => '[]',
            'api_data' => '[]',
            'status' => 'n',
        ];
        $enamad = Enamad::create($upData);
        $data['enamad_id'] = $enamad->id;
        $seller = Seller::create($data);

        return $this->redirect($request, $seller->id, true);
    }

    /**
     * @param SellerRequest $request
     * @param $id
     * @return RedirectResponse
     * @throws AuthorizationException
     */
    public function update(SellerRequest $request, $id): RedirectResponse
    {
        // Check authorization
        $this->authorize('update', $this->model);

        // Get object
        $seller = Seller::findOrFail($id);
        $deleted_enamad_id = $seller->enamad_id;

        // Get request data
        $data = $request->only('passage_id', 'user_id', 'store_name', 'store_file_id', 'manager_name',
            'manager_email', 'manager_file_id', 'manager_gender', 'operator_name',
            'operator_email', 'operator_file_id', 'operator_gender', 'operator_birth_date', 'website',
            'tel', 'fax', 'pre_tel', 'pre_fax', 'address', 'activity_description', 'telegram', 'linkedin',
            'instagram', 'status', 'page_title', 'meta_keywords', 'meta_description', 'city_id', 'negative_score',
            'teaching_date', 'teaching_person', 'enamad_date_fa', 'enamad', 'enamad_link', 'lat', 'lon');

        $user = Auth::user();
        if ($user->cant('status', $this->model)) {
            unset($data['status']);
        }

        if (!$data['teaching_person']) {
            $data['teaching_date'] = '0000/00/00 00:00:00';
        } elseif (!$data['teaching_date']) {
            $data['teaching_date'] = Helper::toJalali(Carbon::now());
        }

        if (isset($data['enamad_link']) && isset($data['website'])) {
            $data['enamad_link'] = str_replace('https://www.', '', $data['enamad_link']);
            $data['enamad_link'] = str_replace('http://www.', '', $data['enamad_link']);
            $data['enamad_link'] = str_replace('www.', '', $data['enamad_link']);
            $data['enamad_link'] = trim($data['enamad_link'], '/');

            $upData = [
                'domain' => $data['website'],
                'enamad' => $data['enamad_link'],
                'owner' => '',
                'approvedate' => '',
                'approvedate_gregorian' => '',
                'expdate' => '',
                'expdate_gregorian' => '',
                'address' => '',
                'telephone' => '',
                'geo_point' => '[]',
                'email' => '',
                'answer_time' => '',
                'extra' => '[]',
                'more_extra' => '[]',
                'api_data' => '[]',
                'status' => 'n',
                'passage_id' => $data['passage_id'],
            ];

            if ($seller->enamad) {
                $seller->enamad->update($upData);
                $data['enamad_id'] = $seller->enamad->id;
            } else {
                $enamad = $seller->enamad()->create($upData);
                $data['enamad_id'] = $enamad->id;
            }
        } else {
            $data['enamad_id'] = null;
        }

        // Update user data
        $seller->user->update($data);

        // Update object
        $data['website'] = trim($data['website'], '/');

        if (isset($data['status']) && $data['status'] === 'a' && $seller->type === 'file') {
            $data['type'] = 'store';
            DB::table('api_crm_files')->where('store_id', $seller->user_id)->update(['status' => 'ap']);
        }

        $seller->update($data);

        if (!$seller->enamad_id) {
            Enamad::where('id', $deleted_enamad_id)->delete();
        }

        // event
        event(new CrmEvent($seller->user));

        // Return view
        return $this->redirect($request, $seller->id);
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
     * @param $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function destroy($id): JsonResponse
    {
        $seller = Seller::findOrFail($id);

        // Check authorization
        $this->authorize('delete', $seller);


        try {
            $seller->delete();
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }


        return response()->json([], 200);
    }

    /**
     * @param Request $request
     * @param $id
     * @return JsonResponse
     */
    public function getStoreName(Request $request, $id): JsonResponse
    {
        $seller = Seller::findOrFail($id);
        return response()->json(['id' => $id, 'store_name' => $seller->store_name, 'user_id' => $seller->user_id], 200);
    }


    /**
     * @param Request $request
     * @param $id
     * @return JsonResponse
     */
    public function addProducts(Request $request, $id): JsonResponse
    {
        $product_ids = $request->input('product_ids', null);

        $ret = Helper::addProductsToSellerPanel($product_ids, $id);

        if ($ret['success'] === true) {
            foreach ($product_ids as $product_id) {
                $product = Product::findOrFail($product_id);

                // event log
                event(new ProductEvent($product, 'pricing'));
            }

            return response()->json(['message' => $ret['message']], 200);
        }

        return response()->json(['message' => $ret['message']], 500);
    }

    /**
     * @param Request $request
     * @param $id
     * @return mixed
     * @throws AuthorizationException
     */
    public function violations(Request $request, $id): mixed
    {
        // Check authorization
        $this->authorize('_list', 'App\Models\Violation');


        list($col, $dir) = explode('|', $request->input('sort', 'api_violations.id|asc'));
        $per_page = Setting::get('back.perpage', 20);

        $seller = Seller::findOrFail($id);
        $user = $seller->user;

        return $user->violations()->with(['price.product'])
            ->orderBy($col, $dir)
            ->paginate($per_page);
    }

    /**
     * @param Request $request
     * @param $id
     * @return LengthAwarePaginator|JsonResponse
     * @throws AuthorizationException
     */
    public function salesExperts(Request $request, $id): LengthAwarePaginator|JsonResponse
    {
        // Check authorization
        $this->authorize('assign', $this->model);


        $seller = Seller::find($id);

        if (!$seller) {
            return response()->json([], 200);
        }

        return SalesExpertStore::with(['salesExpert'])
            ->where('store_id', $seller->user->id)
            ->orderBy('id', 'desc')
            ->paginate(10);
    }

    /**
     * @param Request $request
     * @param $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function assign(Request $request, $id): JsonResponse
    {
        // Check authorization
        $this->authorize('assign', $this->model);

        // 1. set active = 0
        // 2. create new record with active = 1


        $seller_id = (int)$id;
        $sales_expert_id = (int)$request->input('sales_expert_id', null);
        $now = Carbon::now();
        $seller = Seller::findOrFail($seller_id);

        if ($seller->basket === 'b') {
            return response()->json(['message' => 'این فروشگاه در لیست سیاه قرار دارد و قابل ارجاع نیست!'], 500);
        }

        if ($seller->basket === 'p') {
            return response()->json(['message' => 'این فروشگاه در لیست Pause قرار دارد و قابل ارجاع نیست!'], 500);
        }

        //print_r($seller->user->sales_expert);exit;

        $sales_expert = User::find($sales_expert_id);
        if (!$sales_expert) {
            $sales_expert_id = null;

            $row = DB::table('api_sales_expert_store')->where('store_id', $seller->user->id)
                ->where('active', 1)->first();
            if ($row && $row->sales_expert_id === null) {
                return response()->json(['message' => __('Already has no sales expert!')], 500);
            }

            $msg = __('Successfully deassign seller :store_name', ['store_name' => $seller->store_name]);
        } else {
            // check sales expert id, role, access
            if ($sales_expert->group !== 'admin' || $sales_expert->role->is_sales_expert === 0) {
                abort(404);
            }

            // check if already assigned to this sales_expert
            if ($seller->user->sales_expert && $seller->user->sales_expert->id === $sales_expert->id) {
                return response()->json(['message' => __('Already assigned to this sales expert :name!',
                    ['name' => $sales_expert->name])], 500);
            }

            $sales_expert_id = $sales_expert->id;
            $msg = __('Successfully assigned to sales expert :name', ['name' => $sales_expert->name]);
        }

        self::doAssignStore($seller, $sales_expert_id);

        return response()->json(['message' => $msg], 200);
    }


}
