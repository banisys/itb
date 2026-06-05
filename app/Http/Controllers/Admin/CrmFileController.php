<?php

namespace App\Http\Controllers\Admin;

use App\Models\City;
use App\Models\CrmFile;
use App\Helpers\Helper;
use App\Helpers\SmartFindHelper;
use App\Http\Requests\Admin\CrmFileRequest;
use App\Models\Notify;
use App\Models\Seller;
use App\Models\State;
use App\Models\StoreRelation;
use App\Models\Task;
use App\Models\User;
use Carbon\Carbon;
use Exception;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\AdminController;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CrmFileController extends AdminController
{


    protected $model = 'App\Models\CrmFile';
    protected $route = 'admin.crm-files';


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

        list($col, $dir) = explode('|', $request->input('sort', 'id|desc'));
        $q = $request->input('q', null);
        $user_city_id = $request->input('user_city_id', null);
        $state_id = $request->input('state_id', null);
        $sales_expert_id = $request->input('sales_expert_id', null);
        $status = $request->input('status', null);
        $per_page = Setting::get('back.perpage', 20);

        if ($request->wantsJson()) {
            return CrmFile::select('id', 'store_name', 'website', 'pre_tel', 'tel', 'pre_fax', 'fax', 'address', 'activity_description',
                'telegram', 'linkedin', 'instagram', 'user_name', 'user_mobile', 'user_email', 'user_city_id', 'sales_expert_id',
                'status', 'manager_name', 'manager_email', 'store_id',
                'user_gender', 'manager_gender', 'created_at')
                ->with(['city.state', 'salesExpert', 'user.seller'])
                // own
                ->where(function ($query) use ($user) {
                    if ($user->can('onlyown', $this->model)) {
                        $query->where('sales_expert_id', $user->id);
                    } else {
                        $query->where('status', '<>', 'cr');
                    }
                })
                // search
                ->where(function ($query) use ($q) {
                    if ($q !== null) {
                        if (stripos($q, 'id:') === 0) {
                            $query->where('id', (int)substr($q, 3));
                        } else {
                            $query
                                ->orWhere('store_name', 'like', '%' . $q . '%')
                                ->orWhere('website', 'like', '%' . $q . '%')
                                ->orWhere('tel', 'like', '%' . $q . '%')
                                ->orWhere('fax', 'like', '%' . $q . '%')
                                ->orWhere('address', 'like', '%' . $q . '%')
                                ->orWhere('activity_description', 'like', '%' . $q . '%')
                                ->orWhere('telegram', 'like', '%' . $q . '%')
                                ->orWhere('linkedin', 'like', '%' . $q . '%')
                                ->orWhere('instagram', 'like', '%' . $q . '%')
                                ->orWhere('user_name', 'like', '%' . $q . '%')
                                ->orWhere('user_mobile', 'like', '%' . $q . '%')
                                ->orWhere('user_email', 'like', '%' . $q . '%');
                        }
                    }
                })
                // user_city_id
                ->where(function ($query) use ($user_city_id) {
                    if ($user_city_id !== null) {
                        $query->where('user_city_id', (integer)$user_city_id);
                    }
                })
                // state_id
                ->where(function ($query) use ($state_id) {
                    if ($state_id !== null) {
                        $query->whereHas('city', function ($query) use ($state_id) {
                            $query->where('state_id', $state_id);
                        });
                    }
                })
                // sales_expert_id
                ->where(function ($query) use ($sales_expert_id) {
                    if ($sales_expert_id !== null) {
                        $query->where('sales_expert_id', (int)$sales_expert_id);
                    }
                })
                // status
                ->where(function ($query) use ($status) {
                    if ($status !== null) {
                        if (in_array($status, ['cr', 'pm', 'ap', 're', 'pa', 'co'])) {
                            $query->where('status', $status);
                        }
                    }
                })
                ->orderBy($col, $dir)
                ->paginate($per_page);
        }

        $allStates = State::select('id AS value', 'name AS text')->orderBy('name', 'asc')->get();
        $allCities = City::select('id AS value', 'name AS text', 'state_id')->orderBy('name', 'asc')->get();
        $allSalesExperts = User::select('id AS value', 'name AS text')
            ->whereHas('role', function ($query) {
                $query->where('is_sales_expert', 1);
            })
            ->orderBy('name', 'asc')->get();

        $allCitiesStates = State::select('id', 'name', 'code')
            ->with(
                [
                    'cities' => function ($query) {
                        $query->select('id', 'name', 'state_id');
                    },
                    'cities.state' => function ($query) {
                        $query->select('id', 'name', 'code');
                    }
                ])
            ->get();

        return view($this->route . '.index',
            [
                'user' => Auth::user(),
                'allStates' => $allStates,
                'allCities' => $allCities,
                'allSalesExperts' => $allSalesExperts,
                'allCitiesStates' => $allCitiesStates,
            ]);
    }


    /**
     * @param CrmFileRequest $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function store(CrmFileRequest $request): JsonResponse
    {
        // Check authorization
        $this->authorize('create', $this->model);


        // Get request data
        $data = $request->only('user_city_id', 'store_name', 'website', 'pre_tel', 'tel', 'pre_fax', 'fax', 'address',
            'activity_description', 'telegram', 'linkedin', 'instagram', 'manager_name', 'manager_email', 'user_name', 'user_email',
            'user_mobile', 'user_gender',
            'manager_gender');
        $user = Auth::user();

        // Create object
        $crmFile = new CrmFile($data);
        $user->crmFiles()->save($crmFile);


        return response()->json(['message' => __('Successfully Created.')], 200);
    }


    /**
     * @param CrmFileRequest $request
     * @param $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function update(CrmFileRequest $request, $id): JsonResponse
    {
        // Check authorization
        $this->authorize('update', $this->model);

        // Get object
        $crmFile = CrmFile::findOrFail($id);


        // Get request data
        $data = $request->only('user_city_id', 'store_name', 'website', 'pre_tel', 'tel', 'pre_fax', 'fax', 'address',
            'activity_description', 'telegram', 'linkedin',
            'instagram', 'manager_name', 'manager_email', 'user_name', 'user_email', 'user_mobile', 'user_gender', 'manager_gender');


        // Update object
        $crmFile->update($data);


        // Return view
        return response()->json(['message' => __('Successfully Updated.')], 200);
    }


    /**
     * @param $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function destroy($id): JsonResponse
    {
        // Check authorization
        $this->authorize('delete', $this->model);

        $user = Auth::user();
        $crmFile = CrmFile::findOrFail($id);
        if ($crmFile->sales_expert_id !== $user->id || $crmFile->status !== 'cr') {
            return response()->json([], 500);
        }


        try {
            $crmFile->delete();
        } catch (Exception $e) {
            return response()->json($e->getMessage(), 500);
        }


        return response()->json([], 200);
    }


    /**
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function bDelete(Request $request): JsonResponse
    {
        $ids = $request->input('ids');

        $user = Auth::user();
        $ids = array_map(function ($cf) {
            return $cf['id'];
        }, CrmFile::select('id')
            ->whereIn('id', $ids)
            ->where('sales_expert_id', $user->id)
            ->where('status', 'cr')
            ->get()
            ->toArray());

        foreach ($ids as $i => $id) {
            $ret = $this->destroy($id);
            if ($ret->status() != 200)
                return response()->json($ret->getData(), 500);
        }

        return response()->json(['message' => count($ids) . ' ' . __('Items successfully deleted.')], 200);
    }


    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function bSend2Admin(Request $request): JsonResponse
    {
        $ids = $request->input('ids');

        $user = Auth::user();
        $ids = array_map(function ($cf) {
            return $cf['id'];
        }, CrmFile::select('id')
            ->whereIn('id', $ids)
            ->where('sales_expert_id', $user->id)
            ->whereIn('status', ['cr', 'ap'])
            ->get()
            ->toArray());

        DB::table('api_crm_files')->whereIn('id', $ids)->update(['status' => 'pm']);

        return response()->json(['message' => count($ids) . ' ' . __('Items successfully sent to admin.')], 200);
    }

    /**
     * @param Request $request
     * @param $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function return2SalesExpert(Request $request, $id): JsonResponse
    {
        // Check authorization
        $this->authorize('status', $this->model);

        $user = Auth::user();
        if ($user->can('onlyown', $this->model)) {
            return response()->json([], 403);
        }


        $crmFile = CrmFile::findOrFail($id);
        $crmFile->update(['status' => 'cr']);


        return response()->json(['message' => __('Successfully Returned to Sales Expert.')], 200);
    }

    /**
     * @param Request $request
     * @param $id
     * @return LengthAwarePaginator
     * @deprecated
     */
    public function checkDuplicates(Request $request, $id): LengthAwarePaginator
    {
        /**
         * @param $id
         * @return Builder
         */
        function makeQuery($id): Builder
        {
            $crmFile = CrmFile::findOrFail($id);

            $fields = [
                ['unique' => '0', 'key' => 'store_name', 'value' => SmartFindHelper::cleanStoreName($crmFile->store_name)],

                ['unique' => '0', 'key' => 'tel', 'value' => SmartFindHelper::cleanTel($crmFile->tel)],
                ['unique' => '0', 'key' => 'fax', 'value' => SmartFindHelper::cleanTel($crmFile->fax)],
                ['unique' => '0', 'key' => 'wp_api_users.mobile', 'value' => SmartFindHelper::cleanTel($crmFile->user_mobile)],

                ['unique' => '1', 'key' => 'tel', 'value' => SmartFindHelper::cleanTel($crmFile->fax)],
                ['unique' => '1', 'key' => 'wp_api_users.mobile', 'value' => SmartFindHelper::cleanTel($crmFile->fax)],

                ['unique' => '2', 'key' => 'tel', 'value' => SmartFindHelper::cleanTel($crmFile->user_mobile)],
                ['unique' => '1', 'key' => 'fax', 'value' => SmartFindHelper::cleanTel($crmFile->user_mobile)],

                ['unique' => '2', 'key' => 'fax', 'value' => SmartFindHelper::cleanTel($crmFile->tel)],
                ['unique' => '2', 'key' => 'wp_api_users.mobile', 'value' => SmartFindHelper::cleanTel($crmFile->tel)],

                ['unique' => '0', 'key' => 'manager_name', 'value' => SmartFindHelper::cleanName($crmFile->manager_name)],
                ['unique' => '0', 'key' => 'wp_api_users.name', 'value' => SmartFindHelper::cleanName($crmFile->user_name)],

                ['unique' => '1', 'key' => 'manager_name', 'value' => SmartFindHelper::cleanName($crmFile->user_name)],
                ['unique' => '1', 'key' => 'wp_api_users.name', 'value' => SmartFindHelper::cleanName($crmFile->manager_name)],

                ['unique' => '0', 'key' => 'manager_email', 'value' => SmartFindHelper::cleanEmail($crmFile->manager_email)],
                ['unique' => '0', 'key' => 'wp_api_users.email', 'value' => SmartFindHelper::cleanEmail($crmFile->user_email)],

                ['unique' => '1', 'key' => 'manager_email', 'value' => SmartFindHelper::cleanEmail($crmFile->user_email)],
                ['unique' => '1', 'key' => 'wp_api_users.email', 'value' => SmartFindHelper::cleanEmail($crmFile->manager_email)],

                ['unique' => '0', 'key' => 'website', 'value' => SmartFindHelper::cleanUrl($crmFile->website)],
                ['unique' => '0', 'key' => 'address', 'value' => SmartFindHelper::cleanAddress($crmFile->address)],
            ];

            foreach ($fields as $i => $item) {
                if (trim($item['value']) === '') {
                    unset($fields[$i]);
                }
            }


            $fields = SmartFindHelper::makeBoolean($fields);

            $query = Seller::with(['user'])
                ->select('api_sellers.*')
                ->leftJoin('api_users', 'api_sellers.user_id', '=', 'api_users.id');


            foreach ($fields as $field) {
                foreach ($field['value'] as $j => $value) {
                    $query->selectRaw('MATCH(' . $field['key'] . ') AGAINST (\'' . $value . '\' IN BOOLEAN MODE) AS r_' .
                        str_replace('.', '_', $field['key'] . '_' . $field['unique'] . '_' . $j));
                }
            }


            $sumSql = '';
            foreach ($fields as $i => $field) {
                foreach ($field['value'] as $j => $value) {
                    $sumSql .= 'MATCH (' . $field['key'] . ') AGAINST (\'' . $value . '\' IN BOOLEAN MODE) +';
                }
            }
            $sumSql = trim($sumSql, '+');
            $query->selectRaw('(' . $sumSql . ') AS sum');


            $query
                ->where(function ($query) use ($fields, $crmFile) {
                    foreach ($fields as $i => $field) {
                        foreach ($field['value'] as $j => $value) {
                            $query->orWhereRaw('MATCH(' . $field['key'] . ') AGAINST (\'' . $value . '\' IN BOOLEAN MODE)');
                        }
                    }

                    if ($crmFile->tel) {
                        $query->orWhere('api_sellers.tel', 'like', '%' . $crmFile->tel . '%');
                    }

                    if ($crmFile->fax) {
                        $query->orWhere('api_sellers.fax', 'like', '%' . $crmFile->fax . '%');
                    }
                });


            if ($query->count() > 100) {
                $query->whereRaw('(' . $sumSql . ' > 10)');
            }


            return $query;
        }

        $query = makeQuery($id);

        return $query->orderBy('sum', 'desc')->paginate();
    }

    public function checkDuplicates_new(Request $request, $id)
    {
        $crm_file = CrmFile::findOrfail($id);
        $crm_file->store_name_official = $crm_file->store_name;
        $crm_file->tel = $crm_file->pre_tel . $crm_file->tel;
        $crm_file->fax = $crm_file->pre_fax . $crm_file->fax;

        $client = Helper::elastic();

        $search = function ($query, $field, $operator, $power, &$result = []) use ($client) {
            $params = [
                'index' => 'sellers',
                'body' => [
                    'query' => [
                        'bool' => [
                            'must' => [
                                [
                                    'multi_match' => [
                                        'query' => $query,
                                        'fields' => [$field . '^' . $power],
                                        'type' => 'cross_fields',
                                        "analyzer" => "my_custom_analyzer",
                                        "operator" => $operator
                                    ]
                                ]
                            ]
                        ]
                    ]
                ]
            ];

            $ret = $client->search($params)->asArray();
            foreach ($ret['hits']['hits'] as $item) {
                $result[$item['_id']] = $item['_score'];
            }

            return $result;
        };

        $result = [];
        $fields = [
            'store_name' => ['operator' => 'and', 'power' => 2],
            'store_name_official' => ['operator' => 'and', 'power' => 2],
            'website' => ['operator' => 'and', 'power' => 2],
            'tel' => ['operator' => 'and', 'power' => 1],
            'fax' => ['operator' => 'and', 'power' => 1],
            'manager_name' => ['operator' => 'and', 'power' => 1],
            'manager_email' => ['operator' => 'and', 'power' => 1],
            'user_name' => ['operator' => 'and', 'power' => 1],
            'user_email' => ['operator' => 'and', 'power' => 1],
            'user_mobile' => ['operator' => 'and', 'power' => 1],
            'linkedin' => ['operator' => 'and', 'power' => 1],
            'telegram' => ['operator' => 'and', 'power' => 1],
            'instagram' => ['operator' => 'and', 'power' => 1],
            'address' => ['operator' => 'or', 'power' => 1],
        ];
        foreach ($fields as $field => $param) {
            if ($query = $crm_file->$field) {
                $search($query, $field, $param['operator'], $param['power'], $result);
            }
        }

        arsort($result);

        $sellers = Seller::select(['id', 'user_id', 'store_name', 'store_name_official', 'manager_name',
            'manager_email', 'pre_tel', 'tel', 'pre_fax', 'fax', 'address', 'website',
            'telegram', 'linkedin', 'instagram'])
            ->with([
                'user' => function ($query) {
                    $query->select(['id', 'city_id', 'name', 'mobile', 'email']);
                },
                'user.city' => function ($query) {
                    $query->select(['id', 'name']);
                }
            ])
            ->whereIn('id', array_keys($result))
            //->orderBy(DB::raw('FIELD(wp_api_seller.id, 15677)'))
            ->paginate();

        return response()->json($sellers, 200);
    }

    /**
     * @param Request $request
     * @param $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function reject(Request $request, $id): JsonResponse
    {
        // Check authorization
        $this->authorize('status', $this->model);

        $user = Auth::user();
        if ($user->can('onlyown', $this->model)) {
            return response()->json([], 403);
        }

        $data = $request->only('store_id');


        $crmFile = CrmFile::findOrFail($id);
        $crmFile->update(['status' => 're', 'store_id' => $data['store_id']]);


        return response()->json(['message' => __('Successfully Rejected.')], 200);
    }


    /**
     * @param Request $request
     * @param $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function approve(Request $request, $id): JsonResponse
    {
        // Check authorization
        $this->authorize('status', $this->model);

        $user = Auth::user();
        if ($user->can('onlyown', $this->model)) {
            return response()->json([], 403);
        }


        $crmFile = CrmFile::findOrFail($id);


        // create user
        $data = [
            'role_id' => 2,
            'city_id' => $crmFile->user_city_id,
            'name' => $crmFile->user_name,
            'email' => $crmFile->user_email ? $crmFile->user_email : User::createEmail(),
            'mobile' => $crmFile->user_mobile,
            'gender' => $crmFile->user_gender,
            'active' => 0,
            'password' => '',
        ];
        $seller_user = User::create($data);


        // create seller
        $data = [
            'user_id' => $seller_user->id,
            'store_name' => $crmFile->store_name,
            'alias' => Helper::generateSellerAlias(),
            'prices_count' => Setting::get('prices.count', 300),
            'manager_name' => $crmFile->manager_name,
            'manager_gender' => $crmFile->manager_gender,
            'manager_email' => $crmFile->manager_email,
            'website' => trim($crmFile->website, '/'),
            'tel' => $crmFile->tel,
            'pre_tel' => $crmFile->pre_tel,
            'fax' => $crmFile->fax,
            'pre_fax' => $crmFile->pre_fax,
            'address' => $crmFile->address,
            'activity_description' => $crmFile->activity_description,
            'telegram' => $crmFile->telegram,
            'linkedin' => $crmFile->linkedin,
            'instagram' => $crmFile->instagram,
            'status' => 'p',
            'type' => 'file',
            'basket' => 'a',
        ];
        $seller = Seller::create($data);


        // attach seller to sales expert
        $now = Carbon::now();
        DB::table('api_sales_expert_store')
            ->insert([
                'sales_expert_id' => $crmFile->sales_expert_id,
                'store_id' => $seller_user->id,
                'active' => 1,
                'created_by' => $user->id,
                'updated_at' => $now,
                'created_at' => $now,
            ]);


        // notify sales expert for new file
        $salesExpert = User::where('id', $crmFile->sales_expert_id)->first();
        $text = 'فروشگاه' . ' ' . $seller->store_name . ' ' . 'با شناسه ی' . ' ' . $seller->id . ' ' .
            'در لیست فایل های' . ' ' . $salesExpert->name . ' ' . 'قرار گرفت.';
        $subject = 'فایل جدید!';


        // notify
        $task = Task::create([
            'dodate' => Helper::toJalali($now->format('Y-m-d H:i:s'), '-'),
            'comment' => '',
            'status' => 'd',
            'notify' => 1
        ]);

        StoreRelation::create([
            'store_id' => $seller->user->id,
            'admin_id' => 3,
            'text' => $text,
            'task_id' => $task->id,
        ]);

        Notify::create([
            'user_id' => $salesExpert->id,
            'notifiable_type' => 'task',
            'notifiable_id' => $task->id,
        ]);


        // update file
        $crmFile->update(['status' => 'pa', 'store_id' => $seller_user->id]);


        return response()->json(['message' => __('Successfully Approved.')], 200);
    }

}
