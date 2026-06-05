<?php

namespace App\Http\Controllers\Api\V1\App;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\JsonResponse;

/**
 * Class GeneralController
 * @package App\Http\Controllers\Api\V1\App
 * December 25, 2023
 */
class GeneralController extends Controller
{

    /**
     * @return JsonResponse
     * December 25, 2023
     */
    public function index(): JsonResponse
    {
        $new_version = Setting::get('app.version', '1.1.2.11');
        $force_show = (int) Setting::get('app.version.show', '0');
        $force_update = (int) Setting::get('app.version.update', '0');

        return response()->json([
            'new_version' => $new_version,
            'force_show' => !!$force_show,
            'force_update' => !!$force_update,
        ], 200);
    }

    /**
     * @return JsonResponse
     * December 25, 2023
     */
    public function shortcuts(): JsonResponse
    {

        return response()->json([], 200);
    }

}