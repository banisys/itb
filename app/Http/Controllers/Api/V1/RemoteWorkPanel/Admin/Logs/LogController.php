<?php

namespace App\Http\Controllers\Api\V1\RemoteWorkPanel\Admin\Logs;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use Exception;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Spatie\Activitylog\Models\Activity;

class LogController extends Controller
{
    /**
     * @var string
     */
    private string $model_name = 'App\Models\Log';

    public function getTypes()
    {
        return [
            ['label' => 'product','value' => 'product'],
            ['label' => 'force seller','value' => 'App\Models\PythonBotForceSeller'],
            ['label' => 'site link','value' => 'App\Models\PythonBotSiteLink'],
            ['label' => 'selector','value' => 'App\Models\PythonBotSelector'],
            ['label' => 'setting','value' => 'App\Models\PythonBotSetting'],
            ['label' => 'bot product','value' => 'App\Models\PythonBotProduct']
        ];
    }
    /**
     * Display a listing of the resource.
     * @throws AuthorizationException
     */
    public function index(Request $request): JsonResponse
    {
        $this->authorize('_list',$this->model_name);

        $filters = [
            ['heading' => 'username','title' => 'user_name', 'type' => 'input'],
            ['heading' => 'user id','title' => 'user_id', 'type' => 'input'],
            ['heading' => 'table','title' => 'subject_type', 'type' => 'select', 'options' => $this->getTypes()],
            ['heading' => 'table record id','title' => 'subject_id', 'type' => 'input']
        ];
        $sortDirection = $request->sort_direction;
        $sortField = $request->sort_field;

        $logs = Activity::where(function ($query) use ($request){
            $userId = $request->user_id;
            if(isset($userId) && $userId !== ''){
                $query->where('causer_id',$userId);
            }
            $userIds = $request->user_ids;
            if(isset($userIds) && count($userIds) > 0){
                $query->where('causer_type','user')->whereIn('causer_id',$userIds);
            }
            $userName = $request->user_name;
            if(isset($userName) && $userName !== ''){
                $query->whereHas('causer',function($query) use ($userName){
                    $query->where('causer_type','user')
                        ->where('name','like','%'.$userName.'%');
                });
            }
            $subjectType = $request->subject_type;
            if(isset($subjectType) && $subjectType !== ''){
                $query->where('subject_type',$subjectType);
            }

            $subjectId = $request->subject_id;
            if(isset($subjectId) && $subjectId !== ''){
                $query->where('subject_id',$subjectId);
            }
            $event = $request->event;
            if(isset($event) && $event !== ''){
                $query->where('event',$event);
            }
        })
            ->with([
                'subject',
                'causer' => function($query){
                    $query->select('id','name');
                }
            ])
            ->orderBy($sortField ?? 'id',$sortDirection ?? 'desc')
            ->paginate($request->page_count ? $request->page_count : 10);

        $query = $request->all();
        $query['page_number'] = $request->page_number;

        foreach ($logs as $log){
            $log->create = Helper::toJalali($log->created_at);
        }
        $data = ['results' => $logs,'query' => $query];
        if(!$request->only_data) {
            $data['filters'] = $filters;
        }

        return response()->json($data,200);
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
        $this->authorize('delete',$this->model_name);

        try {
            Activity::whereIn('id',$request->ids)->delete();
            return response()->json(['message' => 'logs deleted!'],200);
        }catch (Exception $e) {
            return response()->json(['message' => 'logs not found!'], 422);
        }
    }
}
