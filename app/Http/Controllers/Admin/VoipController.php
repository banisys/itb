<?php

namespace App\Http\Controllers\Admin;

use App\Models\VoipToken;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Validator;

/**
 * Class VoipController
 * @package App\Http\Controllers\Admin
 */
class VoipController extends AdminController
{
    protected $model = 'App\Models\Voip';
    protected $route = 'admin.voip';

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function setToken(Request $request): JsonResponse
    {
        $validity = Validator::make($request->all(), [
            'from' => ['required', 'string', 'max:15'],
            'to' => ['required', 'string', 'max:15'],
        ]);

        if($validity->fails()) {
            return response()->json(['status' => false, 'message' => $validity->errors()->first()], 422);
        }

        $token = hash('sha512', bcrypt(123));
        VoipToken::create([
            'token' => $token,
            'from' => $request->from,
            'to' => $request->to,
        ]);

        return response()->json(['message' => 'success'], 200);
    }

}
