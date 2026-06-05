<?php

namespace App\Http\Controllers\Api\V1\RemoteWorkPanel\Admin;

use App\Events\CrmEvent;
use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RemoteWorkPanel\SellerRequest;
use App\Lib\Traits\ControllerAdminCrmTrait;
//use App\Lib\Traits\IndexQueryTrait;
use App\Models\PythonBot;
use App\Models\Seller;
use App\Models\State;
use App\Repositories\Admin\EnamadRepository;
use App\Repositories\Admin\SellerRepository;
use App\Repositories\Admin\SalesExpertStoreRepository;
use Carbon\Carbon;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use Illuminate\Support\Facades\Log;

/**
 * Class SellerController
 * @package App\Http\Controllers\Api\V1\RemoteWorkPanel\Admin
 * November 04, 2023
 */
class SellerController extends Controller
{

    use ControllerAdminCrmTrait;
    //use IndexQueryTrait;

    /**
     * @var SellerRepository
     */
    private SellerRepository $seller;

    /**
     * @var EnamadRepository
     */
    private EnamadRepository $enamad;

    /**
     * @var SellerRepository
     */
    private SalesExpertStoreRepository $salesExpertStore;

    /**
     * @var string
     */
    private string $model_name = 'App\Models\Seller';

    public function __construct(
        SellerRepository $sellerRepository,
        SalesExpertStoreRepository $salesExpertStoreRepository
    )
    {
        $this->seller = $sellerRepository;
        $this->salesExpertStore = $salesExpertStoreRepository;
    }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     * November 04, 2023
     */
    public function index(Request $request): JsonResponse
    {
        Log::info('SellerController: index!');

        // Check authorization
        $this->authorize('_list', Seller::class);

        // before
        $this->preIndexQuery($request, $per_page, $sort_field, $sort_direction, $q);

        // filters
        $state_id = $request->input('state_id', null);
        $city_id = $request->input('city_id', null);

        // collection
        $sellers = Seller::with([
            'user.city.state',
            'user.bot',
            'user.membershipService',
            'user.activeMembershipService',
            'enamad'
        ])
            ->searchId($q)
            ->search($q)
            ->filterState($state_id)
            ->filterCity($city_id)
            ->paginate($per_page);


        // after
        $this->postIndexQuery($sellers);

        // return
        return response()->json(['results' => $sellers], 200);
    }

    /**
     * Store a newly created resource in storage.
     * @throws AuthorizationException
     */
    public function store(SellerRequest $request): JsonResponse
    {
        $this->authorize('create', $this->model_name);

        $data = $request->only([
            'user_id', 'store_name', 'store_file_id', 'manager_name', 'manager_email',
            'manager_file_id', 'manager_gender', 'operator_name', 'operator_email', 'operator_file_id',
            'operator_gender', 'operator_birth_date', 'website', 'tel', 'fax', 'pre_tel', 'pre_fax',
            'address', 'activity_description', 'telegram', 'linkedin', 'instagram', 'status', 'page_title',
            'meta_keywords', 'meta_description', 'negative_score', 'enamad_date_fa', 'enamad', 'enamad_link'
        ]);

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
        $enamad = $this->enamad->store($upData);
        $data['enamad_id'] = $enamad->id;

        $seller = $this->seller->store($data);

        return response()->json(['id' => $seller->id, 'message' => 'seller created successfully'], 200);
    }

    /**
     * Display the specified resource.
     * @throws AuthorizationException
     */
    public function show(Request $request, string $id): JsonResponse
    {
        $this->authorize('view', $this->model_name);
        $seller = (object)[];
        if ($id > 0) {
            $seller = $this->seller->getById($id);
        }
        if (isset($seller->id)) request()->query->add(['id' => $seller->bot_id]);

        return response()->json([
            'results' => [
                'site_link' => $seller,
                'bots' => isset($seller->id) ? $this->getBots(true) : []
            ]
        ], 200);
    }

    public function getBots($initial = false)
    {
        $this->authorize('view', $this->model_name);
        $bots = PythonBot::filter()
            ->with([
                'user' => function ($query) {
                    $query->select('id', 'name');
                },
                'user.seller' => function ($query) {
                    $query->select('id', 'store_name', 'user_id');
                }
            ])
            ->select('user_id', 'id', 'status')
            ->get();

        $result = [];
        foreach ($bots as $bot) {
            $result[] = (object)['title' => $bot->user ? $bot->user->seller->store_name : '', 'value' => $bot->id];
        }
        if ($initial) {
            return $result;
        }
        return response(['bots' => $result], 200);
    }

    /**
     * Update the specified resource in storage.
     * @throws AuthorizationException
     */
    public function update(SellerRequest $request, string $id): JsonResponse
    {
        $this->authorize('update', $this->model_name);
        // Get object
        $seller = $this->seller->getById($id);
        $deleted_enamad_id = $seller->enamad_id;

        // Get request data
        $data = $request->only(
            'passage_id',
            'user_id',
            'store_name',
            'store_file_id',
            'manager_name',
            'manager_email',
            'manager_file_id',
            'manager_gender',
            'operator_name',
            'operator_email',
            'operator_file_id',
            'operator_gender',
            'operator_birth_date',
            'website',
            'tel',
            'fax',
            'pre_tel',
            'pre_fax',
            'address',
            'activity_description',
            'telegram',
            'linkedin',
            'instagram',
            'status',
            'page_title',
            'meta_keywords',
            'meta_description',
            'city_id',
            'negative_score',
            'teaching_date',
            'teaching_person',
            'enamad_date_fa',
            'enamad',
            'enamad_link',
            'lat',
            'lon'
        );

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

        // Update object
        $data['website'] = trim($data['website'], '/');

        if (isset($data['status']) && $data['status'] === 'a' && $seller->type === 'file') {
            $data['type'] = 'store';
            DB::table('api_crm_files')->where('store_id', $seller->user_id)->update(['status' => 'ap']);
        }

        if (!$seller->enamad_id) {
            $this->enamad->destroy($seller->enamad_id);
        }


        if ($request->ids) {
            $this->seller->updateAllByIds($request->ids, $data);
        } else {
            $this->seller->update($id, $data);
        }

        // event
        event(new CrmEvent($seller->user));

        return response()->json(['message' => 'sellers updated successfully'], 200);
    }

    /**
     * Remove the specified resource from storage.
     * @throws AuthorizationException
     */
    public function destroy(string $id): JsonResponse
    {
        $this->authorize('delete', $this->model_name);

        try {
            $this->seller->destroy($id);
            return response()->json(['message' => 'seller deleted!'], 200);
        } catch (Exception $e) {
            return response()->json(['message' => 'seller not found!'], 422);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function destroyAll(Request $request): JsonResponse
    {
        $this->authorize('delete', $this->model_name);

        try {
            $this->seller->destroyAllSelected($request->ids);
            return response()->json(['message' => 'seller deleted!'], 200);
        } catch (Exception $e) {
            return response()->json(['message' => 'seller not found!'], 422);
        }
    }

    public function getStates($initial)
    {
        $this->authorize('view', $this->model_name);
        $states = State::all();

        $result = [];
        foreach ($states as $state) {
            $result[] = (object)['title' => $state->name, 'value' => $state->id];
        }
        if ($initial) {
            return $result;
        }
        return response(['states' => $result], 200);
    }

    public function getAllSalesExpert()
    {
        $allSalesExperts = User::select('id AS value', 'name')
            ->whereHas('role', function ($query) {
                $query->where('is_sales_expert', 1);
            })->get();

        return response($allSalesExperts);
    }

    public function getSalesExpertStore(Request $request, Seller $seller)
    {
        $allSalesExperts = User::select('id AS value', 'name')
            ->whereHas('role', function ($query) {
                $query->where('is_sales_expert', 1);
            })->get();

        // $salesExpertStore = SalesExpertStore::with(['salesExpert'])
        //     ->where('store_id', $seller->user->id)
        //     ->orderBy('id', 'desc')
        //     ->paginate(10);

        $salesExpertStore = $this->salesExpertStore;
        $salesExpertStore = $salesExpertStore
            ->getPaginate($request->page_count ? $request->page_count : 10, $seller->user->id);

        $data = ['results' => $salesExpertStore->toArray()];

        return response($data);
    }

    /**
     * @param Request $request
     * @param $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function assignSalesExpert(Request $request, Seller $seller): JsonResponse
    {
        $sales_expert_id = (int)$request->input('sales_expert_id', null);

        if ($seller->basket === 'b') {
            return response()->json(['message' => 'seller is in black list'], 500);
        }

        if ($seller->basket === 'p') {
            return response()->json(['message' => 'seller is in pause list'], 500);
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
                return response()->json(['message' => __(
                    'Already assigned to this sales expert :name!',
                    ['name' => $sales_expert->name]
                )], 500);
            }

            $sales_expert_id = $sales_expert->id;
            $msg = __('Successfully assigned to sales expert :name', ['name' => $sales_expert->name]);
        }

        self::doAssignStore($seller, $sales_expert_id);

        return response()->json(['message' => $msg], 200);
    }

    /**
     * @param $id
     * @return JsonResponse
     */
    public function getStoreName($id): JsonResponse
    {
        $seller = Seller::findOrFail($id);

        return response()->json(['id' => $id, 'store_name' => $seller->store_name, 'user_id' => $seller->user_id], 200);
    }
}
