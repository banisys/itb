<?php

namespace App\Http\Controllers\Api\V1\RemoteWorkPanel\Admin\Settings;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RemoteWorkPanel\UserAgentRequest;
use App\Repositories\Admin\UserAgentRepository;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Exception;

class UserAgentController extends Controller
{
    /**
     * @var UserAgentRepository
     */
    private UserAgentRepository $userAgent;

    /**
     * @var string
     */
    private string $model_name = 'App\Models\UserAgent';

    public function __construct(UserAgentRepository $userAgentRepository)
    {
        $this->userAgent = $userAgentRepository;
    }

    /**
     * Display a listing of the resource.
     * @throws AuthorizationException
     */
    public function index(Request $request): JsonResponse
    {
        $this->authorize('_list',$this->model_name);

        $filters = [
            ['title' => 'title','type' => 'input'],
            ['title' => 'value','type' => 'input'],
            ['title' => 'status','type' => 'select']
        ];
        $userAgents = $this->userAgent;

        $query = $request->all();
        $query['page_number'] = $request->page_number + 1;

        $userAgents = $userAgents->getPaginate($request->page_count ? $request->page_count : 10);
        $data = ['results' => $userAgents->toArray(),'query' => $query];
        if(!$request->only_data) {
            $data['filters'] = $filters;
        }
        return response()->json($data,200);
    }

    /**
     * Store a newly created resource in storage.
     * @throws AuthorizationException
     */
    public function store(UserAgentRequest $request): JsonResponse
    {
        $this->authorize('create',$this->model_name);

        $data = $request->only([
            'title','status','value'
        ]);
        $userAgent = $this->userAgent->store($data);
        return response()->json(['id' => $userAgent->id,'message' => 'user agent created successfully'],200);
    }

    /**
     * Display the specified resource.
     * @throws AuthorizationException
     */
    public function show(Request $request,string $id): JsonResponse
    {
        $this->authorize('view',$this->model_name);
        $userAgent = (object) [
            'title' => '',
            'value' => '',
            'status' => false,
        ];
        if($id > 0){
            $userAgent = $this->userAgent->getById($id);
        }

        return response()->json([
            'user_agent' => $userAgent
        ],200);
    }

    /**
     * Update the specified resource in storage.
     * @throws AuthorizationException
     */
    public function update(UserAgentRequest $request, string $id): JsonResponse
    {
        $this->authorize('update',$this->model_name);

        $data = $request->only([
            'title','status','value'
        ]);
        if($request->ids){
            $this->userAgent->updateAllByIds($request->ids,$data);
        }else{
            $this->userAgent->update($id,$data);
        }
        return response()->json(['message' => 'user agent updated successfully'],200);
    }

    /**
     * Remove the specified resource from storage.
     * @throws AuthorizationException
     */
    public function destroy(string $id): JsonResponse
    {
        $this->authorize('delete',$this->model_name);

        try {
            $this->userAgent->destroy($id);
            return response()->json(['message' => 'user agent deleted!'],200);
        }catch (Exception $e) {
            return response()->json(['message' => 'user agent not found!'], 422);
        }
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
            $this->userAgent->destroyAllSelected($request->ids);
            return response()->json(['message' => 'user agent deleted!'],200);
        }catch (Exception $e) {
            return response()->json(['message' => 'user agent not found!'], 422);
        }
    }
}
