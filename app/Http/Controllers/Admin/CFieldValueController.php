<?php

namespace App\Http\Controllers\Admin;

use App\Models\CFieldValue;
use App\Models\CFieldValueGroup;
use App\Http\Controllers\AdminController;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\Routing\ResponseFactory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

/**
 * Class UnitController
 * @package App\Http\Controllers\Admin
 */
class CFieldValueController extends AdminController
{
    protected $model = 'App\Models\Unit'; //authorize with (Unit)

    /**
     * @param Request $request
     * @return View|Response|ResponseFactory
     * @throws AuthorizationException
     */
    public function index(Request $request): View|Response|ResponseFactory
    {
        $this->authorize('_list', $this->model);
        if ($request->wantsJson()) {
            list($col, $dir) = explode('|', $request->input('sort', 'id|asc'));
            $values = CFieldValue::with(['groups'])->orderBy($col, $dir)->where(function ($query) use ($request) {
                if ($request->q) {
                    $query->where('value', 'LIKE', '%' . $request->q . '%');
                }
                if ($request->c_field_value_group_id) {
                    $query->whereHas('groups', function ($query) use ($request) {
                        $query->where('c_field_value_group_id', $request->c_field_value_group_id);
                    });
                }
            });
            if ($request->all) {
                $values = $values->get();
            } else {
                $values = $values->paginate(50);
            }
            if ($request->res_format && $request->res_format === 'with-groups') {
                $groups = CFieldValueGroup::orderBy('id', 'DESC')->get();
                return response([
                    'groups' => $groups,
                    'values' => $values
                ], 200);
            } else {
                return response($values, 200);
            }
        }
        $groups = CFieldValueGroup::orderBy('id', 'DESC')->get();
        $user = Auth::user();
        return view('admin.c-field-values.index', compact('user', 'groups'));
    }

    /**
     * @param Request $request
     * @return Application|ResponseFactory|Response
     * @throws AuthorizationException
     */
    public function store(Request $request): Response|Application|ResponseFactory
    {
        $this->authorize('create', $this->model);
        $request->validate(['value' => 'max:60|required|unique:api_c_field_values']);
        $groups = CFieldValueGroup::whereIn('id', $request->c_field_value_group_ids)->get();
        $c_field_value = CFieldValue::create([
            'value' => $request->value,
            'rtl' => $request->rtl
        ]);
        $c_field_value->groups()->sync($groups);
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
        $related = CFieldValue::findOrFail($id);
        $validator = Validator::make($request->all(), [
            'value' => ['max:60', 'required'],
        ]);
        $validator->sometimes('value', 'unique:api_c_field_values', function ($input) use ($related) {
            if (strtolower($input->value) != strtolower($related->value)) {
                return true;
            } else {
                return false;
            }
        });
        $validator->validate();
        $related = CFieldValue::findOrFail($id);
        $groups = CFieldValueGroup::whereIn('id', $request->c_field_value_group_ids)->get();
        $related->groups()->sync($groups);
        $related->update(
            [
                'value' => $request->value,
                'rtl' => $request->rtl
            ]);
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
        $count1 = DB::table('api_c_field_value_c_field_product')->where('c_field_value_id', $id)->count();
        $count2 = DB::table('api_cfield_g_cfield_cfiled_value')->where('c_field_value_id', $id)->count();
        $msg1 = ' ';
        $msg2 = ' ';
        if ($count1) {
            $msg1 = $count1 . ' محصول مقدار دهی شده است. ';
        }
        if ($count2) {
            $msg2 = $count2 . ' اتریبیوت در دسته بندی ها مقدار دهی شده است. ';
        }
        if ($count1 || $count2) {
            $msg = 'حذف اعمال نشد. دلایل: ' . $msg1 . $msg2;
            return response(['message' => $msg], 403);
        }
        CFieldValue::findOrFail($id)->delete();
        return response(['message' => 'آیتم با موفقیت حذف شد!'], 200);
    }
}
