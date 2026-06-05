<?php

namespace App\Http\Controllers\Api\V1\RemoteWorkPanel\Admin\Logs;

use App\Http\Controllers\Controller;
use App\Repositories\Admin\RejectHistoryRepository;
use Exception;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RejectHistoryController extends Controller
{

    /**
     * @var RejectHistoryRepository
     */
    private RejectHistoryRepository $log;

    /**
     * @var string
     */
    private string $model_name = 'App\Models\RejectHistory';

    public function __construct(RejectHistoryRepository $log)
    {
        $this->log = $log;
    }


    /**
     * Display a listing of the resource.
     * @throws AuthorizationException
     */
    public function index(Request $request): JsonResponse
    {
        $this->authorize('_list',$this->model_name);
        $filters = [];

        $logs = $this->log->getPaginate($request->page_count ? $request->page_count : 10)->toArray();
        $query = $request->all();
        $query['page_number'] = $request->page_number;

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
            $this->log->destroyAllSelected($request->ids);
            return response()->json(['message' => 'reject history deleted!'],200);
        }catch (Exception $e) {
            return response()->json(['message' => 'reject history not found!'], 422);
        }
    }
}
