<?php

namespace App\Http\Controllers\Admin;

use App\Models\CategoryCField;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\AdminController;
use App\Models\Setting;
use Illuminate\Support\Facades\DB;

class CategoryCFieldController extends AdminController
{

    protected $model = 'App\Models\CategoryCField';
    protected $route = 'admin.category-c-fields';

    /**
     * @param Request $request
     * @return LengthAwarePaginator|void
     */
    public function index(Request $request)
    {
        list($col, $dir) = explode('|', $request->input('sort', 'ordering|asc'));
        $category_id = $request->input('category_id', null);
        $per_page = Setting::get('back.perpage', 20);

        if ($request->wantsJson()) {
            return CategoryCField::with(['cField'])
                ->where('category_id', $category_id)
                ->orderBy($col, $dir)
                ->paginate($per_page);
        }
    }

    /**
     * @param Request $request
     * @param $id
     * @return JsonResponse
     */
    public function update(Request $request, $id): JsonResponse
    {
        // Get request data
        $data = $request->only('category_id', 'ordering');

        DB::table('api_category_cfield')
            ->where('category_id', $data['category_id'])
            ->where('cfield_id', $id)
            ->update(['ordering' => $data['ordering']]);

        return response()->json([], 201);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        // Get request data
        $data = $request->only('category_id', 'ordering', 'cfield_id');

        DB::table('api_category_cfield')
            ->insert(
                [
                    'ordering' => $data['ordering'],
                    'cfield_id' => $data['cfield_id'],
                    'category_id' => $data['category_id'],
                ]
            );

        return response()->json([], 200);
    }


    /**
     * @param $id
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function destroy($id, Request $request): JsonResponse
    {
        $model = $this->model;

        // Check authorization
        $this->authorize('delete', $model);

        $category_id = $request->input('category_id', null);

        try {
            $model::where('cfield_id', $id)
                ->where('category_id', $category_id)
                ->delete();
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }

        return response()->json([], 200);
    }


}
