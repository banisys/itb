<?php

namespace App\Http\Controllers\Api\V1\RemoteWorkPanel\Admin\Settings;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RemoteWorkPanel\RejectCauseRequest;
use App\Repositories\Admin\RejectCauseRepository;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Exception;

class RejectCauseController extends Controller
{
    /**
     * @var RejectCauseRepository
     */
    private RejectCauseRepository $rejectCause;

    /**
     * @var string
     */
    private string $model_name = 'App\Models\RejectCause';

    public function __construct(RejectCauseRepository $rejectCauseRepository)
    {
        $this->rejectCause = $rejectCauseRepository;
    }

    /**
     * Display a listing of the resource.
     * @throws AuthorizationException
     */
    public function index(Request $request): JsonResponse
    {
        $this->authorize('_list',$this->model_name);

        $filters = [];
        $rejectCauses = $this->rejectCause;

        $query = $request->all();
        $query['page_number'] = $request->page_number + 1;

        $rejectCauses = $rejectCauses->getPaginate($request->page_count ? $request->page_count : 10);
        $data = ['results' => $rejectCauses->toArray(),'query' => $query];
        if(!$request->only_data) {
            $data['filters'] = $filters;
        }
        return response()->json($data,200);
    }

    /**
     * Store a newly created resource in storage.
     * @throws AuthorizationException
     */
    public function store(RejectCauseRequest $request): JsonResponse
    {
        $this->authorize('create',$this->model_name);

        $data = $request->only([
            'title','status','type'
        ]);
        $rejectCause = $this->rejectCause->store($data);
        return response()->json(['id' => $rejectCause->id,'message' => 'reject cause created successfully'],200);
    }

    /**
     * Update the specified resource in storage.
     * @throws AuthorizationException
     */
    public function update(RejectCauseRequest $request, string $id): JsonResponse
    {
        $this->authorize('update',$this->model_name);

        $data = $request->only([
            'title','status','type'
        ]);
        if($request->ids){
            $this->rejectCause->updateAllByIds($request->ids,$data);
        }else{
            $this->rejectCause->update($id,$data);
        }
        return response()->json(['message' => 'reject cause updated successfully'],200);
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
            $this->rejectCause->destroyAllSelected($request->ids);
            return response()->json(['message' => 'reject cause deleted!'],200);
        }catch (Exception $e) {
            return response()->json(['message' => 'reject cause not found!'], 422);
        }
    }
}
