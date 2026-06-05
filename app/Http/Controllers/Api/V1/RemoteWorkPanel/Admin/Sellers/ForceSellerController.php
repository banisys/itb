<?php

namespace App\Http\Controllers\Api\V1\RemoteWorkPanel\Admin\Sellers;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RemoteWorkPanel\ForceSellerRequest;
use App\Lib\Traits\GetOptionsTrait;
use App\Repositories\Admin\ForceSellerRepository;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Exception;

class ForceSellerController extends Controller
{
    use GetOptionsTrait;
    /**
     * @var ForceSellerRepository
     */
    private ForceSellerRepository $forceSeller;

    /**
     * @var string
     */
    private string $model_name = 'App\Models\ForceSeller';

    public function __construct(ForceSellerRepository $forceSellerRepository)
    {
        $this->forceSeller = $forceSellerRepository;
    }

    /**
     * Display a listing of the resource.
     * @throws AuthorizationException
     */
    public function index(Request $request): JsonResponse
    {
        $this->authorize('_list',$this->model_name);

        $filters = [
            ['title' => 'seller_name', 'type' => 'input']
        ];
        $forceSellers = $this->forceSeller;

        $query = $request->all();
        $query['page_number'] = $request->page_number + 1;

        $forceSellers = $forceSellers->getPaginate($request->page_count ? $request->page_count : 10)->toArray();
        $data = ['results' => $forceSellers,'query' => $query];
        $sellerIds = [];
        $sellers = [];
        foreach ($forceSellers['data'] as $forceSeller){
            $sellerIds[] = $forceSeller['seller_id'];
        }
        if(count($sellerIds) > 0){
            request()->query->add(['seller_ids' => $sellerIds]);
            $sellers = $this->getSellers(true);
        }

        if(!$request->only_data) {
            $data['filters'] = $filters;
        }
        $data['sellers'] = $sellers;
        return response()->json($data,200);
    }

    /**
     * Store a newly created resource in storage.
     * @throws AuthorizationException
     */
    public function store(ForceSellerRequest $request): JsonResponse
    {
        $this->authorize('create',$this->model_name);

        $data = $request->only([
            'seller_id',
            'priority',
            'status'
        ]);
        $forceSeller = $this->forceSeller->store($data);
        $forceSeller = $this->forceSeller->getById($forceSeller->id,[
            'seller' => function($query){
                $query->select('website','store_name','id','user_id');
            },
            'seller.user' => function($query){
                $query->select('name','id','role_id');
            }]);
        return response()->json(['force_seller' => $forceSeller,'message' => 'force seller created successfully'],200);
    }

    /**
     * Display the specified resource.
     * @throws AuthorizationException
     */
    public function show(Request $request,string $id): JsonResponse
    {
        $this->authorize('view',$this->model_name);
        $forceSeller = (object) [
            'seller_id',
            'priority',
            'status'
        ];
        if($id > 0){
            $forceSeller = $this->forceSeller->getById($id);
        }
        if(isset($forceSeller->id)) request()->query->add(['id' => $forceSeller->bot_id]);

        return response()->json([
            'force_seller' => $forceSeller
        ],200);
    }

    /**
     * Update the specified resource in storage.
     * @throws AuthorizationException
     */
    public function update(ForceSellerRequest $request, string $id): JsonResponse
    {
        $this->authorize('update',$this->model_name);
        $data = $request->only([
            'seller_id',
            'priority',
            'status'
        ]);
        if($request->ids){
            $this->forceSeller->updateAllByIds($request->ids,$data);
        }else{
            $this->forceSeller->update($id,$data);
        }
        return response()->json(['message' => 'force sellers updated successfully'],200);
    }

    /**
     * Remove the specified resource from storage.
     * @throws AuthorizationException
     */
    public function destroy(string $id): JsonResponse
    {
        $this->authorize('delete',$this->model_name);

        try {
            $this->forceSeller->destroy($id);
            return response()->json(['message' => 'force seller deleted!'],200);
        }catch (Exception $e) {
            return response()->json(['message' => 'force seller not found!'], 422);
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
            $this->forceSeller->destroyAllSelected($request->ids);
            return response()->json(['message' => 'force seller deleted!'],200);
        }catch (Exception $e) {
            return response()->json(['message' => 'force seller not found!'], 422);
        }
    }
}
