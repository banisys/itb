<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\SpaController;
use App\Models\Performance;
use App\Models\Setting;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Request;

class PerformanceController extends SpaController
{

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
        return self::AdminPerformanceControllerIndex($request);
    }

    public static function AdminPerformanceControllerIndex(Request $request)
    {
        list($col, $dir) = explode('|', $request->input('sort', 'id|desc'));
        $q = $request->input('q', null);
        $per_page = Setting::get('back.perpage', 20);
        $expert_id = $request->input('expert_id', null);

        return Performance::select('id', 'expert_id', 'date', 'value')
            ->where(function ($query) use ($expert_id) {
                if ($expert_id !== null) {
                    $query->where('expert_id', $expert_id);
                }
            })
            ->orderBy($col, $dir)
            ->paginate($per_page);
    }

}
