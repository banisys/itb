<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\Helper;
use App\Http\Controllers\SpaController;
use App\Models\Setting;
use App\Models\Turnover;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TurnoverController extends SpaController
{

    public static function AdminTurnoverControllerIndex(Request $request)
    {
        list($col, $dir) = explode('|', $request->input('sort', 'id|desc'));
        $q = $request->input('q', null);
        $per_page = Setting::get('back.perpage', 20);
        $expert_id = $request->input('expert_id', null);


        // check if there is no record for this month then create a record
        $now = now();
        $now_j = Helper::toJalali($now->format('Y-m-d'));
        $year = (int)mb_substr($now_j, 0, 4);
        $month = (int)mb_substr($now_j, 5, 2);
        if ($expert_id && !Turnover::where('expert_id', $expert_id)->where('year', $year)->where('month', $month)->count()) {
            Turnover::create([
                'expert_id' => $expert_id,
                'year' => $year,
                'month' => $month,
            ]);
        }


        return Turnover::select('id', 'expert_id', 'year', 'month', 'target', 'turnover')
            ->where(function ($query) use ($expert_id) {
                if ($expert_id !== null) {
                    $query->where('expert_id', $expert_id);
                }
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
        return self::AdminTurnoverControllerIndex($request);
    }

    /**
     * @param Request $request
     * @param $id
     * @return JsonResponse
     */
    public function update(Request $request, $id): JsonResponse
    {
        $turnover = Turnover::findorFail($id);

        $data = $request->only('target');

        $turnover->update($data);

        return response()->json(['message' => 'با موفقیت ذخیره شد!'], 200);
    }

}
