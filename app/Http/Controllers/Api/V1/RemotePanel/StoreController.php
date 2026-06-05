<?php

namespace App\Http\Controllers\Api\V1\RemotePanel;

use App\Http\Controllers\Controller;
use App\Interfaces\IList;
use App\Lib\Traits\IndexQueryTrait;
use App\Models\SandboxBot;
use App\Models\SandboxSeller;
use App\Models\SandboxUser;
use App\Models\Service;
use App\Models\State;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * hadi
 * April 30, 2024
 * 12:30
 */
class StoreController extends Controller implements IList
{

    use IndexQueryTrait;

    protected $model = SandboxSeller::class;

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     *
     * hadi
     * April 30, 2024
     * 12:07
     */
    public function index(Request $request): JsonResponse
    {
        // authorization
        $this->authorize('_list', $this->model);

        // pre
        $this->preIndexQuery($request, $per_page, $sort_field, $sort_direction, $q, $filters);

        // list of stores
        $stores = $this
            ->getQuery()

            // search
            ->when(null !== $q, function ($query) use ($q) {
                $query->search($q);
            })
            ->orderBy($sort_field, $sort_direction)
            ->paginate($per_page);

        // post
        $this->postIndexQuery($stores);

        // response
        return response()->json($stores);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     *
     * hadi
     * April 30, 2024
     * 12:19
     */
    public function filters(Request $request): JsonResponse
    {
        return response()->json([
            'sales_expert' => [
                'type' => 'select',
                'options' => []
            ],
            'user_type' => [
                'type' => 'select',
                'options' => $this->model::$types
            ],
            'user_active' => [
                'type' => 'select',
                'options' => SandboxUser::$actives
            ],
            'user_gender' => [
                'type' => 'select',
                'options' => SandboxUser::$genders
            ],
            'user_status' => [
                'type' => 'select',
                'options' => $this->model::$statuses
            ],
            'user_bot_status' => [
                'type' => 'select',
                'options' => SandboxBot::$statuses
            ],
            'user_bot_cms' => [
                'type' => 'select',
                'options' => SandboxBot::$cmses
            ],
            'website_status' => [
                'type' => 'select',
                'options' => SandboxSeller::$websites
            ],
            'enamad' => [
                'type' => 'select',
                'options' => SandboxSeller::$enamads
            ],
            'coordinate' => [
                'type' => 'select',
                'options' => SandboxSeller::$coordinates
            ],
            'province_id' => [
                'type' => 'select',
                'options' => State::orderBy('name', 'asc')->get()->pluck('name', 'id'),
            ],
            /*'city_id' => [
            'type' => 'select',
            'options' => [],
            ],*/
            'service_type' => [
                'type' => 'select',
                'options' => Service::$types,
            ],
            'service_active' => [
                'type' => 'select',
                'options' => Service::$actives,
            ],
        ]);
    }


    /**
     * @param Request $request
     * @return JsonResponse
     *
     * hadi
     * April 30, 2024
     * 12:28
     */
    public function sorts(Request $request): JsonResponse
    {
        return response()->json(['id', 'store_name', 'store_name_official', 'website', 'status', 'clicks_update',
            'clicks', 'created_at', 'negative_score']);
    }

    /**
     * @return Builder
     *
     * hadi
     * April 30, 2024
     * 12:28
     */
    public function getQuery(): Builder
    {
        return SandboxSeller::select([
            'id', 'user_id', 'store_name', 'store_name_official', 'alias', 'manager_name', 'manager_national_code',
            'manager_email', 'manager_gender', 'website', 'activity_description', 'tel', 'pre_tel',
            'fax', 'pre_fax', 'lat', 'lon', 'zoom', 'address', 'telegram', 'linkedin', 'instagram',
            'status', 'clicks_update', 'clicks', 'users_score_average', 'users_score_count',
            'created_at', 'updated_at', 'negative_score', 'sales_expert_comment', 'teaching_date',
            'teaching_person', 'type', 'basket', 'agency', 'national_card', 'business_license',
            'address_document', 'enamad_id', 'score_5_count', 'score_4_count', 'score_3_count',
            'score_2_count', 'score_1_count', 'passage_id'
        ])
            ->with(['user' => function ($query) {
                $query->select(['id', 'role_id', 'city_id', 'name', 'email', 'birth_date',
                    'gender', 'mobile', 'national_code', 'mobile_public', 'active',
                    'active_mobile', 'active_email', 'mobile_activation_code',
                    'wallet_credit', 'wallet_gift_credit', 'wallet_gift_credit_expire',
                    'lastlogin_at', 'created_at', 'updated_at', 'email_verified_at',
                    'lastlogout_at', 'activation_sent_times', 'verification_tries',
                    'mobile_activation_sent_at', 'email_activation_sent_at', 'badge',
                    'force_logout', 'agreement', 'otp_code', 'otp_code_sent_at',
                    'auth_status']);
            }]);
    }

}