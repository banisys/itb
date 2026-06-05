<?php

namespace App\Http\Controllers\Api\V1\RemoteWorkPanel\Admin\Settings;

use App\Http\Controllers\Controller;
use App\Repositories\Admin\SettingRepository;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Exception;

class SettingController extends Controller
{
    /**
     * @var SettingRepository
     */
    private SettingRepository $setting;

    /**
     * @var string
     */
    private string $model_name = 'App\Models\Setting';

    public function __construct(SettingRepository $settingRepository)
    {
        $this->setting = $settingRepository;
    }

    /**
     * Display a listing of the resource.
     * @throws AuthorizationException
     */
    public function index(Request $request): JsonResponse
    {
        $this->authorize('_list',$this->model_name);

        $filters = [
            ['title' => 'name','type' => 'input'],
            ['title' => 'label','type' => 'input']
        ];
        $settings = $this->setting;

        $query = $request->all();
        $query['page_number'] = $request->page_number;

        $settings = $settings->getPaginate($request->page_count ? $request->page_count : 10);
        $data = ['results' => $settings->toArray(),'query' => $query];
        if(!$request->only_data) {
            $data['filters'] = $filters;
        }
        return response()->json($data,200);
    }

    /**
     * Update the specified resource in storage.
     * @throws AuthorizationException
     */
    public function update(Request $request, string $id): JsonResponse
    {
        $this->authorize('update',$this->model_name);

        $data = $request->only([
            'value'
        ]);
        if($request->ids){
            $this->setting->updateAllByIds($request->ids,$data);
        }else{
            $this->setting->update($id,$data);
        }
        return response()->json(['message' => 'setting updated successfully'],200);
    }
}
