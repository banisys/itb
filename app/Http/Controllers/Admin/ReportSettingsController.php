<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ReportSetting;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ReportSettingsController extends Controller
{
    protected string $model = 'App\Models\ReportSetting';

    /**
     * Display a listing of the resource.
     *
     * @param Request $request
     * @return JsonResponse|View
     * @throws AuthorizationException
     */
    public function index(Request $request): JsonResponse|View
    {
        // check authorization
        $this->authorize('_list', $this->model);
        if ($request->ctrl === 'ajax') {
            $query = ReportSetting::filter();
            $selectionSettings = $query->get();
            if ($request->id){
                $settings = $query->where('id', $request->id)->get();
            }else{
                $settings = $selectionSettings;
            }

            // return json data
            return response()->json(['settings' => $settings,'selectionSettings' => $selectionSettings], 200);
        }
        return view('admin.reports.report-settings.index', ['user' => Auth::user()]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function store(Request $request): JsonResponse
    {
        $this->authorize('create', $this->model);
        $request->validate([
            'title' => 'required',
            'label' => 'required',
            'type' => 'required',
            'unit' => 'required'
        ]);

        ReportSetting::create($request->all());
        return response()->json([], 200);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request $request
     * @param int $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $this->authorize('update', $this->model);
        $setting = ReportSetting::find($id);
        if (!$setting){
            return response()->json(['message' => 'شناسه تنظیمات مورد نظر وجود ندارد!'], 404);
        }
        $request->validate([
            'title' => 'required',
            'label' => 'required',
            'type' => 'required',
            'unit' => 'required'
        ]);
        unset($request->_method);
        unset($request->value_objects);
        $setting->update($request->all());
        return response()->json($request->all(), 200);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function destroy(int $id): JsonResponse
    {
        $this->authorize('delete', $this->model);
        $setting = ReportSetting::find($id);
        if ($setting){
            $setting->delete();
            return response()->json(['message' => "تنظیمات مورد نظر با موفقیت حذف شد"], 200);
        }else{
            return response()->json(['message' => 'شناسه تنظیمات مورد نظر وجود ندارد!'], 404);
        }
    }
}
