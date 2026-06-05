<?php

namespace App\Http\Controllers\Admin;

use App\Models\CFieldProduct;
use App\Models\CGCFieldUnitGroup;
use App\Http\Controllers\AdminController;
use App\Rules\UnitsSensitiveULUnique;
use App\Models\Unit;
use App\Models\UnitGroup;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Illuminate\Http\Response;

/**
 * Class UnitController
 * @package App\Http\Controllers\Admin
 */
class UnitController extends AdminController
{
    protected $model = 'App\Models\Unit';
    protected $route = 'admin.units';

    /**
     * @return Response
     * @throws AuthorizationException
     */
    public function unitGroups(): Response
    {
        $this->authorize('_list', $this->model);
        $groups = UnitGroup::select('id', 'name')->with([
            'units' => function ($query) {
                $query->
                select('id', DB::raw('CONCAT(name, " (", symbol, ")") as name'), 'unit_group_id');
            }
        ])->get();
        return response($groups, 200);
    }

    /**
     * @return View
     * @throws AuthorizationException
     */
    public function index(): View
    {
        $this->authorize('_list', $this->model);
        $user = Auth::user();
        return view('admin.units.index', compact('user'));
    }

    /**
     * @param Request $request
     * @return Response
     * @throws AuthorizationException
     */
    public function unitsGroups(Request $request): Response
    {
        $this->authorize('_list', $this->model);
        list($col, $dir) = explode('|', $request->input('sort', 'id|asc'));
        $types = UnitGroup::
        where(function ($query) use ($request) {
            $q = $request->q;
            if ($q) {
                $query->where('name', 'like', '%' . $q . '%')->
                orWhereHas('units', function ($query) use ($q) {
                    $query
                        ->where('name', 'like', '%' . $q . '%');
                });
            }
        })->orderBy($col, $dir)->paginate(200);

        return response($types, 200);
    }

    /**
     * @param Request $request
     * @param $id
     * @return Response
     * @throws AuthorizationException
     */
    public function unitsGroupsItems(Request $request, $id): Response
    {
        $this->authorize('_list', $this->model);
        $type = UnitGroup::findOrFail($id);
        list($col, $dir) = explode('|', $request->input('sort', 'id|asc'));
        $units = $type->units()->orderBy($col, $dir)->paginate(200);
        return response($units, 200);
    }

    /**
     * @param Request $request
     * @return Response
     * @throws AuthorizationException
     */
    public function unitsGroupStore(Request $request): Response
    {
        $this->authorize('create', $this->model);
        $request->validate([
            'name' => 'max:60|required',
        ]);
        UnitGroup::create([
            'name' => $request->name
        ]);
        return response([], 200);
    }

    /**
     * @param Request $request
     * @return Response
     * @throws AuthorizationException
     */
    public function unitsGroupUpdate(Request $request): Response
    {
        $this->authorize('update', $this->model);
        $unit_group = UnitGroup::findOrFail($request->id);
        $request->validate([
            'name' => 'max:60|required',
        ]);
        $unit_group->update([
            'name' => $request->name
        ]);
        return response([], 200);
    }

    /**
     * @param Request $request
     * @return Response
     * @throws AuthorizationException|ValidationException
     */
    public function unitsGroupItemStore(Request $request): Response
    {
        $this->authorize('create', $this->model);
        $group = UnitGroup::findOrFail($request->unit_group_id);
        $validator = Validator::make($request->all(), [
            'name' => ['max:191', 'required'],
            'symbol' => ['max:60', 'required', new UnitsSensitiveULUnique($group)],
            //'indicator' => 'max:60|required',
            'factor' => ['required', 'numeric', 'min:0'],
            'unit_group_id' => ['required'],
        ]);
        $validator->validate();
        $group->units()->create([
            'name' => $request->name,
            'symbol' => $request->symbol,
            'factor' => $request->factor,
        ]);
        return response([], 200);
    }

    /**
     * @param Request $request
     * @return Response
     * @throws AuthorizationException
     * @throws ValidationException
     */
    public function unitsGroupItemUpdate(Request $request): Response
    {
        $this->authorize('update', $this->model);
        $unit = Unit::findOrFail($request->id);
        $group = UnitGroup::findOrFail($request->unit_group_id);
        $validator = Validator::make($request->all(), [
            'name' => 'max:191|required',
            'symbol' => 'max:60|required',
            //'indicator' => 'max:60|required',
            'factor' => 'required|numeric|min:0',
            'unit_group_id' => 'required',
        ]);
        $validator->sometimes('symbol', 'unique:api_units', function ($input) use ($group) {
            return $group->units()->whereRaw('BINARY  wp_api_units.symbol =' . '"' . $input['symbol'] . '"')->exists();
        });
        $validator->validate();
        if ($unit->indicator) {
            $factor = 1;
        } else {
            $factor = $request->factor;
        }
        $unit->update([
            'name' => $request->name,
            'symbol' => $request->symbol,
            'factor' => $factor,
        ]);
        return response([], 200);
    }

    /**
     * @param $unit_group_id
     * @param $unit_id
     * @return void
     * @throws AuthorizationException
     */
    public function unitsChangeGroupIndicator($unit_group_id, $unit_id): void
    {
        $this->authorize('update', $this->model);
        $type = UnitGroup::findOrFail($unit_group_id);
        $unit = Unit::findOrFail($unit_id);
        if ($type->units()->where('indicator', 1)->exists()) {
            $current_factor = $unit->factor;
            foreach ($type->units()->get() as $item) {
                $item->update(['factor' => $item->factor / $current_factor]);
            }
            $type->units()->update(['indicator' => 0]);
            $unit->update
            ([
                'factor' => 1,
                'indicator' => 1
            ]);
        } else {
            $type->units()->update(['indicator' => 0]);
            $unit->update(['indicator' => 1]);
        }
    }

    /**
     * @param Request $request
     * @return Response
     */
    public function unitsGroupDestroy(Request $request): Response
    {
        if (!$request->id) {
            abort(403);
        }
        $unit_group = UnitGroup::findOrFail($request->id);
        $units_ids = $unit_group->units()->pluck('id')->toArray();
        if (count($units_ids)) {
            $related_count_1 = CGCFieldUnitGroup::whereIn('indicator_unit_id', $units_ids)->count();
            $related_count_2 = CFieldProduct::whereIn('unit_id', $units_ids)->count();
            $related_count_3 = DB::table('api_cgcfield_unit_group_unit')->whereIn('unit_id', $units_ids)->count();
            if ($related_count_1 + $related_count_2 + $related_count_3 > 0) {
                $msg = '';
                if ($related_count_1 > 0 || $related_count_3 > 0) {
                    $msg = $msg . ' ' . 'زیر واحد های گروه انتخابی توسط اتریبیوت های برخی دسته بندی ها انتخاب شده است!';
                }
                if ($related_count_2 > 0) {
                    $msg = $msg . ' ' . 'زیر واحد های گروه انتخابی توسط برخی محصولات برای مقدار دهی اتریبیوت ها استفاده شده است!';
                }
                return response(['message' => $msg], 403);
            } else {
                $unit_group->units()->delete();
            }
        }
        $unit_group->delete();
        return response([], 200);
    }


    /**
     * @param Request $request
     * @return Response
     */
    public function unitsGroupItemDestroy(Request $request): Response
    {
        if (!$request->id) {
            abort(403);
        }
        $unit = Unit::findOrFail($request->id);
        if ($unit->indicator) {
            if ($unit->unitGroup->units()->count() > 1) {
                return response(['message' => 'امکان حذف واحد شاخص وجو ندارد!'], 403);
            }
        }
        $related_count_1 = CGCFieldUnitGroup::where('indicator_unit_id', $request->id)->count();
        $related_count_2 = CFieldProduct::where('unit_id', $request->id)->count();
        $related_count_3 = DB::table('api_cgcfield_unit_group_unit')->where('unit_id', $request->id)->count();
        if ($related_count_1 + $related_count_2 + $related_count_3 > 0) {
            $msg = '';
            if ($related_count_1 > 0 || $related_count_3 > 0) {
                $msg = $msg . ' ' . 'واحد انتخابی توسط اتریبیوت های برخی دسته بندی ها انتخاب شده است!';
            }
            if ($related_count_2 > 0) {
                $msg = $msg . ' ' . 'واحد انتخابی توسط برخی محصولات برای مقدار دهی اتریبیوت ها استفاده شده است!';
            }
            return response(['message' => $msg], 403);
        }
        $unit->delete();
        return response([], 200);
    }

}
