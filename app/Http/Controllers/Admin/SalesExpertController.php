<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\SpaController;
use App\Lib\Traits\ControllerAdminCrmTrait;
use App\Models\SalesExpert;
use App\Models\Setting;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class SalesExpertController extends SpaController
{
    use ControllerAdminCrmTrait;

    /**
     * @param Request $request
     * @return mixed
     */
    public static function AdminSalesExpertControllerIndex(Request $request): mixed
    {
        list($col, $dir) = explode('|', $request->input('sort', 'id|asc'));
        $q = $request->input('q', null);
        $per_page = Setting::get('back.perpage', 20);


        return SalesExpert::select('id', 'name', 'active',
            DB::raw('(select count(*) from `wp_api_users` as `my_reserved_0` inner join `wp_api_sales_expert_store` ' .
                'on `my_reserved_0`.`id` = `wp_api_sales_expert_store`.`store_id` where ' .
                '`wp_api_users`.`id` = `wp_api_sales_expert_store`.`sales_expert_id` and ' .
                '`wp_api_sales_expert_store`.`active` = 1 and (exists (select * from `wp_api_membership_services` ' .
                'where `my_reserved_0`.`id` = `wp_api_membership_services`.`user_id` and ' .
                '`wp_api_membership_services`.`active` = 1) or exists (select * from `wp_api_banner_services` ' .
                'where `my_reserved_0`.`id` = `wp_api_banner_services`.`user_id` and ' .
                '`wp_api_banner_services`.`active` = 1))) as `active_stores_count`')
        )
            ->with(
                [
                    'performance' => function ($query) {
                        $query->select('id', 'expert_id', 'value');
                    },
                    'turnover' => function ($query) {
                        $query->select('id', 'expert_id', 'target', 'turnover');
                    },

                ]
            )
            ->withCount(['stores'])
            ->whereHas('role', function ($query) {
                $query->where('is_sales_expert', 1);
            })
            ->orderBy($col, $dir)
            ->paginate($per_page);
    }

    /**
     * @param Request $request
     * @return mixed
     * @throws AuthorizationException
     */
    public function index(Request $request): mixed
    {
        // Check authorization
        $this->authorize('_list', 'App\Models\SalesExpert');

        // Return
        return self::AdminSalesExpertControllerIndex($request);
    }

    /**
     * @param Request $request
     * @param $sales_expert_id
     * @return JsonResponse
     */
    public function transfer(Request $request, $sales_expert_id): JsonResponse
    {
        $sales_expert_ids = $request->input('sales_expert_ids', []);

        $salesExpert = SalesExpert::findOrFail($sales_expert_id);

        $cnt = 50;
        $stores = $salesExpert
            ->stores()
            ->select('api_users.id')
            ->with(
                [
                    'seller' => function ($query) {
                        $query->select('id', 'user_id');
                    },
                    'seller.user' => function ($query) {
                        $query->select('id');
                    }
                ]
            )
            ->take($cnt)
            ->get();

        $stores = $stores->shuffle();

        $max = ((int) ($cnt / count($sales_expert_ids))) * count($sales_expert_ids);
        $count = 0;
        foreach ($stores as $i => $store) {
            if ($count < $max) {
                $index = $i % count($sales_expert_ids);

                //echo 'i = ' . $i . ' mod = ' . $index . ' count = ' . count($sales_expert_ids) .
                    //' store_id = ' . $store->id . ' new_sales_expert_id = ' . $sales_expert_ids[$index];
                //echo "\n";

                echo $store->id . "\n";

                self::doAssignStore($store->seller, null, false);
                self::doAssignStore($store->seller, $sales_expert_ids[$index], false);


                $count++;
            } else {
                break;
            }
        }

        return response()->json(['count' => $count], 200);
    }

}
