<?php

namespace App\Http\Controllers\Admin;

use App\Models\CFieldValue;
use App\Models\CFieldValueGroup;
use App\Http\Controllers\AdminController;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\Routing\ResponseFactory;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

/**
 * Class UnitController
 * @package App\Http\Controllers\Admin
 */
class CFieldValueGroupController extends AdminController
{
    protected $model = 'App\Models\Unit'; //authorize with (Unit)

    /**
     * @param Request $request
     * @return Application|ResponseFactory|Response
     * @throws AuthorizationException
     */
    public function index(Request $request): Response|Application|ResponseFactory
    {
        $this->authorize('_list', $this->model);
        list($col, $dir) = explode('|', $request->input('sort', 'id|asc'));
        $values = CFieldValueGroup::orderBy($col, $dir)->where(function ($query) use ($request) {
            if ($request->q) {
                $query->where('name', 'LIKE', '%' . $request->q . '%');
            }
        });
        $values = $values->paginate(500);
        return response($values, 200);
    }

    /**
     * @param Request $request
     * @return Application|ResponseFactory|Response
     * @throws AuthorizationException
     */
    public function store(Request $request): Response|Application|ResponseFactory
    {
        $this->authorize('create', $this->model);
        $request->validate(['name' => 'max:191|required|unique:api_c_field_value_groups']);
        CFieldValueGroup::create(['name' => $request->name]);
        return response(['message' => 'done!']);
    }

    /**
     * @param Request $request
     * @param $id
     * @return Application|ResponseFactory|Response
     * @throws AuthorizationException
     * @throws ValidationException
     */
    public function update(Request $request, $id): Response|Application|ResponseFactory
    {
        $this->authorize('create', $this->model);
        $related = CFieldValueGroup::findOrFail($id);
        $validator = Validator::make($request->all(), [
            'name' => ['max:60', 'required'],
        ]);
        $validator->sometimes('name', 'unique:api_c_field_value_groups', function ($input) use ($related) {
            if ($input->value !== $related->value) {
                return true;
            } else {
                return false;
            }
        });
        $validator->validate();
        $related = CFieldValueGroup::findOrFail($id);
        $related->update(['name' => $request->name]);
        return response(['message' => 'done!']);
    }

    /**
     * @param $id
     * @return Application|ResponseFactory|Response
     * @throws AuthorizationException
     */
    public function destroy($id): Response|Application|ResponseFactory
    {
        $this->authorize('delete', $this->model);
        $group = CFieldValueGroup::findOrFail($id);
        CFieldValue::where('c_field_value_group_id', $group->id)->update([
            'c_field_value_group_id' => null
        ]);
        $group->delete();
        return response(['message' => 'آیتم با موفقیت حذف شد!'], 200);
    }
}
