<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Voip;
use App\Models\VoipToken;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

/**
 * Class VoipController
 * @package App\Http\Controllers\Api\V1
 */
class VoipController extends Controller
{

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function getToken(Request $request): JsonResponse
    {
        $validity = Validator::make($request->all(), [
            'token' => ['required', 'string', 'max:255'],
        ]);

        if($validity->fails()) {
            return response()->json(['status' => false, 'message' => $validity->errors()->first()], 422);
        }

        $voipToken = VoipToken::where('token', $request->token)->first();
        if($voipToken) {
            $from = $voipToken->from;
            $to = $voipToken->to;

            $voipToken->delete();

            return response()->json([
                'status' => true,
                'data' => [
                    'from' => $from,
                    'to' => $to,
                ],
            ]);
        }

        return response()->json(['status' => false, 'message' => 'دسترسی غیر مجاز!'], 403);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function beginDial(Request $request): JsonResponse
    {
        $validity = Validator::make($request->all(), [
            'from' => ['required', 'string', 'max:15'],
            'to' => ['required', 'string', 'max:15'],
            'unique_id' => ['required', 'string', 'max:20'],
            'type' => ['required', 'string', 'in:in,out,int'],
        ]);

        if($validity->fails()) {
            return response()->json(['status' => false, 'message' => $validity->errors()->first()], 422);
        }

        Voip::create([
            'from' => $request->from,
            'to' => $request->to,
            'unique_id' => $request->unique_id,
            'type' => $request->type,
        ]);

        return response()->json(['message' => 'success'], 200);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function cdr(Request $request): JsonResponse
    {
        $validity = Validator::make($request->all(), [
            'from' => ['required', 'string', 'max:15'],
            'to' => ['required', 'string', 'max:15'],
            'start_date_time' => ['nullable', 'date_format:Y-m-d H:i:s'],
            'answer_date_time' => ['nullable', 'date_format:Y-m-d H:i:s'],
            'end_date_time' => ['nullable', 'date_format:Y-m-d H:i:s'],
            'wait_time' => ['required', 'numeric', 'min:0'],
            'call_time' => ['required', 'numeric', 'min:0'],
            'unique_id' => ['required', 'string', 'max:20'],
            'status' => ['required', 'string'],
            'filename' => ['nullable', 'string', 'max:255'],
        ]);

        if($validity->fails()) {
            return response()->json(['status' => false, 'message' => $validity->errors()->first()], 422);
        }

        $voip = Voip::where('unique_id', $request->unique_id)
                    ->whereNull('status')
                    ->orderBy('id', 'desc')
                    ->first();

        $upData = [
            'from' => $request->from,
            'to' => $request->to,
            'start_date_time' => $request->start_date_time,
            'answer_date_time' => $request->answer_date_time,
            'end_date_time' => $request->end_date_time,
            'wait_time' => $request->wait_time,
            'call_time' => $request->call_time,
            'unique_id' => $request->unique_id,
            'status' => $request->status,
            'filename' => $request->filename,
        ];

        $voip ? $voip->update($upData) : Voip::create($upData);

        return response()->json(['message' => 'success'], 200);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function endDial(Request $request): JsonResponse
    {
        $validity = Validator::make($request->all(), [
            'unique_id' => ['required', 'string', 'max:20'],
            'call_status' => ['required', 'string'],
        ]);

        if($validity->fails()) {
            return response()->json(['status' => false, 'message' => $validity->errors()->first()], 422);
        }

        $voip = Voip::where('unique_id', $request->unique_id)
                    ->whereNull('call_status')
                    ->orderBy('id', 'desc')
                    ->first();

        $upData = [
            'unique_id' => $request->unique_id,
            'call_status' => $request->call_status,
        ];

        $voip ? $voip->update($upData) : Voip::create($upData);

        return response()->json(['message' => 'success'], 200);
    }

}
