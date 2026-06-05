<?php

namespace App\Http\Controllers\Admin;

use App\Models\LatLonLog;
use App\Models\Message;
use App\Models\Seller;
use Carbon\Carbon;
use Exception;
use App\Lib\Traits\DocumentTrait;
use Illuminate\Http\Request;
use App\Models\UserAction;
use App\Http\Controllers\AdminController;
use Morilog\Jalali\CalendarUtils;
use Illuminate\Support\Facades\DB;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\JsonResponse;

/**
 * Class LogoController
 * @package App\Http\Controllers\Admin
 */
class LocationController extends AdminController
{
    use DocumentTrait;

    protected $model = 'App\Models\Document';

    /**
     * @param Request $request
     * @return mixed
     * @throws AuthorizationException
     */
    public function index(Request $request): mixed
    {
        $this->authorize('_list', $this->model);
        list($col, $dir) = explode('|', $request->input('sort', 'id|asc'));
        if ($col === 'created_at') {
            $col = 'api_lat_lon_logs.created_at';
        } elseif ($col === 'checked_at') {
            $col = 'api_lat_lon_logs.checked_at';
        }
        $perPage = 20;
        $logs = LatLonLog::leftJoin('api_sellers', function ($join) {
            $join->on('api_sellers.id', '=', 'api_lat_lon_logs.seller_id');
        })->
        leftJoin('api_documents', function ($join) {
            $join->on('api_documents.user_id', '=', 'api_sellers.user_id')->where('api_documents.type', 'address_document');
        })->
        leftJoin('api_document_extras', function ($join) {
            $join->on('api_document_extras.document_id', '=', 'api_documents.id')->where('api_document_extras.key', 'address');
        })->
        where(function ($query) use ($request) {
            if ($request->description) {
                $query->where('api_lat_lon_logs.description', $request->description);
            }
            if ($request->location_status) {
                $query->where('api_lat_lon_logs.status', $request->location_status);
            }
            if ($request->address_status) {
                $query->where('api_documents.status', $request->address_status);
            }
            if ($request->user_id) {
                $query->where('api_sellers.user_id', $request->user_id);
            }
        })->
        select(
            'api_lat_lon_logs.id AS id',
            'api_sellers.id AS seller_id',
            'api_sellers.store_name',
            'api_sellers.lat AS current_lat',
            'api_sellers.lon AS current_lon',
            'api_sellers.zoom AS current_zoom',
            'api_lat_lon_logs.lat AS changed_lat',
            'api_lat_lon_logs.lon AS changed_lon',
            'api_lat_lon_logs.zoom AS changed_zoom',
            'api_lat_lon_logs.status AS location_status',
            'api_lat_lon_logs.created_at',
            'api_lat_lon_logs.checked_at',
            'api_lat_lon_logs.description',
            'api_documents.status AS address_status',
            'api_document_extras.value AS document_address',
            'api_sellers.address AS seller_address'
        )->
        orderBy($col, $dir)->
        groupBy('api_lat_lon_logs.id')->
        paginate($perPage);
        foreach ($logs as $key => $log) {
            $created_at = CalendarUtils::strftime('Y/m/d H:i:s', strtotime($log->created_at));
            if ($log->checked_at) {
                $checked_at = CalendarUtils::strftime('Y/m/d H:i:s', strtotime($log->checked_at));
            } else {
                $checked_at = '-';
            }
            $log = [
                'id' => $log->id,
                'seller_id' => $log->seller_id,
                'store_name' => $log->store_name,
                'current_lat' => $log->current_lat,
                'current_lon' => $log->current_lon,
                'current_zoom' => $log->current_zoom,
                'changed_lat' => $log->changed_lat,
                'changed_lon' => $log->changed_lon,
                'changed_zoom' => $log->changed_zoom,
                'location_status' => $log->location_status,
                'created_at' => $created_at,
                'checked_at' => $checked_at,
                'description' => $log->description,
                'address_status' => $log->address_status,
                'seller_address' => $log->seller_address,
                'document_address' => $log->document_address,
            ];
            $logs[$key] = $log;
        }
        return $logs;
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function approve(Request $request): JsonResponse
    {
        try {
            $log = LatLonLog::findOrFail($request->log_id);
            $seller = Seller::findOrFail($request->seller_id);
            $seller->update([
                'lat' => $request->final_lat,
                'lon' => $request->final_lon,
                'zoom' => $request->final_zoom,
            ]);
            $log->update(
                [
                    'checked_at' => Carbon::now(),
                    'status' => 'a'
                ]
            );
            UserAction::create([
                'user_id' => auth()->user()->id,
                'action' => 'approving lat&lon log',
                'actionable_id' => $request->seller_id,
                'actionable_type' => 'seller',
            ]);
            $logs_count = LatLonLog::where('status', 'p')->count();
            return response()->json([
                'message' => 'موقعیت مکانی با موفقیت تایید شد!',
                'logs_count' => $logs_count
            ]);
        } catch (Exception $e) {
            return response()->json(['statusText' => $e->getMessage() . ' on: ' . $e->getLine() . ' on: ' . $e->getFile()], 500);
        }
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function reject(Request $request): JsonResponse
    {
        try {
            DB::beginTransaction();
            $sender = auth()->user();
            $receiver = Seller::findOrFail($request->seller_id)->user;
            $log = LatLonLog::findOrFail($request->log_id);
            $text = 'فروشنده ی گرامی موقعیت مکانی انتخابی شما در نقشه به دلیل ' . $request->reject_reason . ' تایید نشد! ';
            Message::create([
                'user_sender_id' => $sender->id,
                'user_receiver_id' => $receiver->id,
                'subject' => 'رد موقعیت مکانی ویرایش شده',
                'text' => $text,
                'can_reply' => 0,
                'sender_group' => $sender->group,
                'receiver_group' => $receiver->group,
            ]);
            $log->status = 'r';
            $log->description = $request->reject_reason;
            $log->checked_at = Carbon::now();
            $log->save();
            UserAction::create([
                'user_id' => $sender->id,
                'action' => 'rejecting lat&lon log',
                'actionable_id' => $request->seller_id,
                'actionable_type' => 'seller',
            ]);
            DB::commit();
        } catch (Exception $e) {
            DB::rollback();
            return response()->json(['statusText' => $e->getMessage()], 500);
        }
        $logs_count = LatLonLog::where('status', 'p')->count();
        return response()->json(['message' => 'با موفقیت رد شد.', 'logs_count' => $logs_count], 200);
    }


    /**
     * @param $id
     * @return JsonResponse|void
     */
    public function destroy($id)
    {
        $user = auth()->user();
        try {
            DB::beginTransaction();
            $log = LatLonLog::findOrFail($id);
            UserAction::create([
                'user_id' => $user->id,
                'action' => 'destroying lat&lon log',
                'actionable_id' => $log->seller_id,
                'actionable_type' => 'seller',
            ]);
            $log->delete();
            DB::commit();
        } catch (Exception $e) {
            DB::rollback();
            return response()->json(['statusText' => $e->getMessage()], 500);
        }
    }
}
