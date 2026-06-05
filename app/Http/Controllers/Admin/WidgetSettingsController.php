<?php

namespace App\Http\Controllers\Admin;

use App\Lib\Traits\DestroyWidgetSettingTrait;
use App\Lib\Traits\UpdateWidgetSettingTrait;
use App\Models\Category;
use App\Http\Controllers\AdminController;
use App\Lib\Traits\GetWidgetSettingTrait;
use App\Lib\Traits\FileTrait;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class WidgetSettingsController extends AdminController
{
    use FileTrait, UpdateWidgetSettingTrait, GetWidgetSettingTrait, DestroyWidgetSettingTrait;

    protected $model = 'App\Models\Setting';

    /**
     * @return LengthAwarePaginator|View
     * @throws AuthorizationException
     */
    public function index(): LengthAwarePaginator|View
    {
        $this->authorize('view', $this->model);
        $user = Auth::user();
        $subcategories = Category::whereNotNull('parent_id')->select('id', 'name')->get();
        $brands = DB::table('api_brand_category')
            ->select('api_brands.id AS value', 'api_brand_category.category_id', 'api_brands.name')
            ->leftJoin('api_brands', 'api_brands.id', '=', 'api_brand_category.brand_id')
            ->orderBy('api_brands.name')
            ->get();
        $data['user'] = $user;
        $data['brands'] = $brands;
        $data['subcategories'] = $subcategories;

        $allcategories = Category::select('id', 'name', 'parent_id', '_lft', '_rgt')->get()->toTree();

        return view('admin.widget-settings.index', compact('data', 'allcategories'));
    }

    /**
     * @param Request $request
     * @param $type
     * @return Response
     * @throws AuthorizationException
     * @throws ValidationException
     */
    public function update(Request $request, $type): Response
    {
        $type = 'widget.' . str_replace('-','.',$type);
        $this->authorize('update', $this->model);
        return $this->updateWidgetSetting($type, $request);
    }

    /**
     * @param $type
     * @return Response
     * @throws AuthorizationException
     */
    public function show($type): Response
    {
        $type = 'widget.' . str_replace('-','.',$type);
        $this->authorize('_list', $this->model);
        return response($this->getWidgetSetting($type)['value'], 200);
    }

    /**
     * @param Request $request
     * @param $type
     * @return void
     * @throws AuthorizationException
     */
    public function destroy(Request $request, $type): void
    {
        $type = 'widget.' . str_replace('-','.',$type);
        $this->authorize('delete', $this->model);
        $this->destroyWidgetSetting($type, $request);
    }
}
