<?php

namespace App\Http\Controllers\Admin;

use App\Events\CrmEvent;
use App\Helpers\Helper;
use App\Http\Controllers\SpaController;
use App\Http\Requests\Admin\MembershipServiceRequest;
use App\Models\TerminateCause;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Request;
use App\Models\MembershipService;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\JsonResponse;
use Morilog\Jalali\Jalalian;

class MembershipServiceController extends SpaController
{

    protected $model = 'App\Models\MembershipService';
    protected $route = 'admin.membership-services';


    /**
     * @param Request $request
     * @param $store_id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function index(Request $request, $store_id): JsonResponse
    {
        // Check authorization
        $this->authorize('_list', $this->model);


        // Check onlyown
        $user = Auth::user();
        $onlyOwn = $user->can('onlyown', $this->model);


        // Load store
        $store = User::with(['seller' => function ($query) {
            $query->select('id', 'user_id', 'store_name', 'alias');
        }])->findOrFail($store_id, ['id']);


        // Check own
        if ($onlyOwn) {
            if (!$store->sales_expert || ($store->sales_expert && $store->sales_expert->id !== $user->id)) {
                abort(404);
            }
        }


        list($col, $dir) = explode('|', $request->input('sort', 'end_at|desc'));
        $per_page = Setting::get('back.perpage', 20);


        // Load list
        $membershipServices = $store->membershipServices()
            ->with([
                'salesExpert' => function ($query) {
                    $query->select(['id', 'name']);
                },
                'terminateCause' => function ($query) {
                    $query->select(['title', 'status', 'id']);
                }
            ])
            ->orderBy($col, $dir)
            ->paginate($per_page);


        $custom = collect(['store' => $store]);
        $data = $custom->merge($membershipServices);

        return response()->json($data);
    }

    /**
     * @param Request $request
     * @param $id
     * @return JsonResponse
     */
    public function edit(Request $request, $id): JsonResponse
    {
        // Load membershipService
        $membershipService = MembershipService::with(['terminateCause' => function ($query) {
            $query->select(['title', 'status', 'id']);
        }])
            ->findOrFail($id,
                [
                    'id', 'user_id', 'start_at', 'end_at',
                    'type', 'amount', 'active', 'prices_count',
                    'status', 'service_date',
                    'comment', 'terminated_date',
                    'return_amount', 'is_deduction_sales_expert',
                    'terminate_cause_id'
                ]
            );


        // Load store
        $store = User::with(['seller' => function ($query) {
            $query->select('id', 'user_id', 'store_name', 'alias');
        }])->findOrFail($membershipService->user_id, ['id']);

        $causes = TerminateCause::select('id', 'status', 'title')->get()->toArray();
        return response()->json(['store' => $store, 'item' => $membershipService, 'causes' => $causes]);
    }

    /**
     * @param Request $request
     * @param $store_id
     * @return JsonResponse
     */
    public function create(Request $request, $store_id): JsonResponse
    {
        // Load store
        $store = User::with(
            [
                'seller' => function ($query) {
                    $query->select('id', 'user_id', 'store_name', 'alias');
                },
                'activeMembershipService' => function ($query) {
                    $query->select('id', 'user_id', 'end_at');
                }
            ]
        )->findOrFail($store_id, ['id']);


        // Get last active membership service
        $membershipService = new MembershipService();
        $membershipService->start_at = $store->activeMembershipService ? $store->activeMembershipService->end_at : '';
        $membershipService->amount = 0;
        $causes = TerminateCause::select('id', 'status', 'title')->get()->toArray();
        return response()->json(['store' => $store, 'item' => $membershipService, 'causes' => $causes]);
    }

    /**
     * @param MembershipServiceRequest $request
     * @param $store_id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function store(MembershipServiceRequest $request, $store_id): JsonResponse
    {
        // Check authorization
        $this->authorize('create', $this->model);


        $store = User::findOrFail($store_id);


        // Get request data
        $data = $request->only(
            'start_at', 'end_at', 'type', 'amount', 'prices_count', 'comment',
            'service_date', 'sms'
        );


        // Check status
        $data['active'] = (Helper::isDateActive($data['start_at'], $data['end_at'])) ? 1 : 0;


        // Clean amount
        $data['amount'] = str_replace(',', '', $data['amount']);

        // set saleExpert
        if ($store->sales_expert) {
            $data['sales_expert_id'] = $store->sales_expert->id;
        }

        // Create object
        $membershipService = $store->membershipServices()->create($data);


        // event
        event(new CrmEvent($membershipService->user));

        $this->panelChargedNotify($store, $data);

        return response()->json(['message' => __('Successfully Created.'), 'item' => $membershipService], 200);
    }

    /**
     * @param $user
     * @param $data
     * @return void
     */
    public function panelChargedNotify($user, $data): void
    {
        /*if ($data['sms']) {
            Helper::sendOTPByTemplate('ITBPanelCharged', $user->mobile, $user->id, ['token' =>
                Jalalian::fromFormat('Y/m/d', explode(' ', $data['start_at'])[0])->
                toCarbon()->
                diffInDays(Jalalian::fromFormat('Y/m/d', explode(' ', $data['end_at'])[0])->
                toCarbon())]);
        }*/
    }

    /**
     * @param MembershipServiceRequest $request
     * @param $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function update(MembershipServiceRequest $request, $id): JsonResponse
    {
        // Check authorization
        $this->authorize('update', $this->model);

        // Get object
        $membershipService = MembershipService::findOrFail($id);

        // Get request data
        $data = $request->only(
            'start_at', 'end_at', 'type', 'amount', 'prices_count',
            'status', 'service_date',
            'comment', 'terminated_date',
            'return_amount', 'is_deduction_sales_expert',
            'terminate_cause_id',
            'sms'
        );

        if ($request->return_amount > $request->amount) {
            return response()->json(['message' => 'مبلغ عودت داده شده نمی تواند بزرگتر از مبلغ قرارداد باشد!'], 422);
        }

        // check request status and reformat data
        if ($data['status'] === 'a') {
            $data['return_amount'] = 0;
            $data['terminated_date'] = null;
            $data['is_deduction_sales_expert'] = false;
            $data['terminate_cause_id'] = null;
        }

        // Check status
        $data['active'] = (Helper::isDateActive($data['start_at'], $data['end_at'])) ? 1 : 0;

        // Clean amount
        $data['amount'] = str_replace(',', '', $data['amount']);

        // Update object
        $membershipService->update($data);

        // event
        event(new CrmEvent($membershipService->user));

        $this->panelChargedNotify($membershipService->user, $data);


        return response()->json(['message' => __('Successfully Updated.'), 'item' => $membershipService], 201);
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


        MembershipService::findOrFail($id)->delete();


        return response()->json(['message' => __('Successfully Removed.')], 200);
    }
}
