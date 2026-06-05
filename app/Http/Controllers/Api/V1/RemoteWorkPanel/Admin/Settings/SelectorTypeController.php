<?php

namespace App\Http\Controllers\Api\V1\RemoteWorkPanel\Admin\Settings;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RemoteWorkPanel\SelectorTypeRequest;
use App\Repositories\Admin\SelectorTypeRepository;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Exception;

class SelectorTypeController extends Controller
{
    /**
     * @var SelectorTypeRepository
     */
    private SelectorTypeRepository $selectorType;

    /**
     * @var string
     */
    private string $model_name = 'App\Models\SelectorType';

    public function __construct(SelectorTypeRepository $selectorType)
    {
        $this->selectorType = $selectorType;
    }

    /**
     * Display a listing of the resource.
     * @throws AuthorizationException
     */
    public function index(Request $request): JsonResponse
    {
        $this->authorize('_list',$this->model_name);

        $filters = [
            ['title' => 'status','type' => 'select']
        ];
        $selectorTypes = $this->selectorType;

        $query = $request->all();
        $query['page_number'] = $request->page_number + 1;

        $selectorTypes = $selectorTypes->getPaginate($request->page_count ? $request->page_count : 10);
        $data = ['results' => $selectorTypes->toArray(),'query' => $query];
        if(!$request->only_data) {
            $data['filters'] = $filters;
        }
        return response()->json($data,200);
    }

    /**
     * Store a newly created resource in storage.
     * @throws AuthorizationException
     */
    public function store(SelectorTypeRequest $request): JsonResponse
    {
        $this->authorize('create',$this->model_name);

        $data = $request->only([
            'title','status','fa_title','is_int','check_currency'
        ]);
        $selectorType = $this->selectorType->store($data);
        return response()->json(['id' => $selectorType->id,'message' => 'selector type created successfully'],200);
    }

    /**
     * Display the specified resource.
     * @throws AuthorizationException
     */
    public function show(Request $request,string $id): JsonResponse
    {
        $this->authorize('view',$this->model_name);
        $selectorType = (object) [
            'title' => '',
            'fa_title' => '',
            'status' => false,
            'is_int' => false,
            'check_currency' => false
        ];
        if($id > 0){
            $selectorType = $this->selectorType->getById($id);
        }

        return response()->json([
            'selector_type' => $selectorType
        ],200);
    }

    /**
     * Update the specified resource in storage.
     * @throws AuthorizationException
     */
    public function update(SelectorTypeRequest $request, string $id): JsonResponse
    {
        $this->authorize('update',$this->model_name);

        $data = $request->only([
            'title','status','fa_title','check_currency','is_int'
        ]);
        if($request->ids){
            $this->selectorType->updateAllByIds($request->ids,$data);
        }else{
            $this->selectorType->update($id,$data);
        }
        return response()->json(['message' => 'selector type updated successfully'],200);
    }

    /**
     * Remove the specified resource from storage.
     * @throws AuthorizationException
     */
    public function destroy(string $id): JsonResponse
    {
        $this->authorize('delete',$this->model_name);

        try {
            $this->selectorType->destroy($id);
            return response()->json(['message' => 'selector type deleted!'],200);
        }catch (Exception $e) {
            return response()->json(['message' => 'selector type not found!'], 422);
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
            $this->selectorType->destroyAllSelected($request->ids);
            return response()->json(['message' => 'selector type deleted!'],200);
        }catch (Exception $e) {
            return response()->json(['message' => 'selector type not found!'], 422);
        }
    }
}
