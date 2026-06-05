<?php

namespace App\Http\Controllers\Admin;

use App\Models\CfieldGCfield;
use App\Models\CFieldProduct;
use App\Models\CFieldValue;
use App\Models\CGCFieldUnitGroup;
use App\Helpers\Helper;
use App\Http\Controllers\AdminController;
use App\Rules\IndicatorUnitId;
use App\Rules\SelectedUnits;
use App\Rules\UnitGroupId;
use App\Rules\UnitRanges;
use App\Rules\UnitShowType;
use App\Models\Unit;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Routing\ResponseFactory;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

/**
 * Class UnitController
 * @package App\Http\Controllers\Admin
 */
class CFieldGCFieldController extends AdminController
{
    protected $model = 'App\Models\GCfield'; //authorize with (GCField)

    /**************************relations*************************/
    static function attrLogs($logs, $from, $to): bool|string
    {
        $log = [
            'from' => $from,
            'to' => $to
        ];
        if ($logs) {
            $logs = json_decode($logs, true);
            $logs[] = $log;
        } else {
            $logs = [$log];
        }
        return json_encode($logs);
    }


    /**
     * @param Request $request
     * @return ResponseFactory|Response|void
     * @throws AuthorizationException
     * @throws ValidationException
     */
    public function migrations(Request $request)
    {
        $this->authorize('update', $this->model);
        $c_field_g_c_field = CfieldGCfield::findOrFail($request->c_field_g_c_field_id);
        if ($request->type === 'numeric') {
            $validator = Validator::make($request->all(), [
                'string_equivalent' => ['max:60', 'required'],
                'unit_id' => ['max:60', 'required'],
            ]);
            if (!$c_field_g_c_field->units()->find($request->unit_id)) {
                return response(['message' => 'عدم تطبیق اطلاعات!'], 403);
            }
            $unit = Unit::findOrFail($request->unit_id);
            $validator->validate();
            $products = CFieldProduct::where('cfield_id', $c_field_g_c_field->cfield_id)->
            where('g_cfield_id', $c_field_g_c_field->g_cfield_id)->
            whereNotNull('shortvalue')->get();
            foreach ($products as $product) {
                $short_value = Helper::arabicToPersian($product['shortvalue']);
                $string_equivalent = preg_replace('/\s+/', '', Helper::arabicToPersian($request->string_equivalent));
                $main_value = (float)filter_var($short_value);
                $unit_name = preg_replace('/\s+/', '', str_replace($main_value, '', $short_value));
                if ($string_equivalent === $unit_name) {
                    $product->update
                    ([
                        'unit_id' => $request->unit_id,
                        'unit_value' => $main_value
                    ]);
                }
            }
            $c_field_g_c_field->update
            ([
                'attr_logs' => $this->attrLogs($c_field_g_c_field->attr_logs, $request->string_equivalent, $unit->name . ' ' . '(' . $unit->symbol . ')'),
            ]);
            return response(['message' => 'done!'], 200);
        } elseif ($request->type === 'string') {
            $products = CFieldProduct::where('cfield_id', $c_field_g_c_field->cfield_id)->
            where('g_cfield_id', $c_field_g_c_field->g_cfield_id)->
            whereNotNull('shortvalue')->get();
            $related_values = $c_field_g_c_field->values()->select('id', 'value')->get()->toArray();
            foreach ($products as $product) {
                if ($c_field_g_c_field->string_values_type === 'JG') {
                    $product->update(['string_value' => $product->shortvalue]);
                    dd($product);
                } else {
                    $related_key = array_search(strtolower($product->shortvalue), array_map('strtolower', array_column($related_values, 'value')));
                    if ($related_key !== false) {
                        $related_value = $related_values[$related_key];
                        $product->update
                        ([
                            'c_field_value_id' => $related_value['id'],
                        ]);
                    } elseif ($c_field_g_c_field->string_values_type !== 'JD') {
                        $product->update(['string_value' => $product->shortvalue]);
                    }
                }
            }
            if ($c_field_g_c_field->string_values_type === 'JG') {
                $str_type = 'فقط آزاد';
            } elseif ($c_field_g_c_field->string_values_type === 'D&G') {
                $str_type = 'آزاد و پیشفرض';
            } else {
                $str_type = 'فقط پیشفرض';
            }
            $c_field_g_c_field->update
            ([
                'attr_logs' => $this->attrLogs($c_field_g_c_field->attr_logs, 'مقدار قبلی', $str_type),
            ]);
            return response(['message' => 'done!'], 200);
        }
        if ($request->type === 'boolean') {
            $products = CFieldProduct::where('cfield_id', $c_field_g_c_field->cfield_id)->
            where('g_cfield_id', $c_field_g_c_field->g_cfield_id)->
            whereNotNull('shortvalue')->get();
            $one_equal = Helper::arabicToPersian($c_field_g_c_field->boolean_one_equal);
            $zero_equal = Helper::arabicToPersian($c_field_g_c_field->boolean_zero_equal);
            foreach ($products as $product) {
                $short_value = Helper::arabicToPersian($product['shortvalue']);
                if (strtolower($short_value) === strtolower($one_equal)) {
                    $product->update
                    ([
                        'boolean_status' => 1,
                    ]);
                } elseif (strtolower($short_value) === strtolower($zero_equal)) {
                    $product->update
                    ([
                        'boolean_status' => 0,
                    ]);
                }
            }
            $str_type = ' بولین ' . $one_equal . '/' . $zero_equal;
            $c_field_g_c_field->update
            ([
                'attr_logs' => $this->attrLogs($c_field_g_c_field->attr_logs, 'مقدار قبلی', $str_type),
            ]);
            return response(['message' => 'done!'], 200);
        }
    }
    /**************************relations*************************/
    /**
     * @param $id
     * @return void
     */
    static function dBEqual($id): void
    {
        CfieldGCfield::findOrFail($id)->update([
            'boolean_zero_equal' => null,
            'boolean_one_equal' => null,
        ]);
    }

    /**
     * @param $id
     * @return void
     */
    static function dVRelations($id): void
    {
        $c_field_g_c_field = CfieldGCfield::findOrFail($id);
        $c_field_g_c_field->values()->sync([]);
        $c_field_g_c_field->update(['string_values_type' => 'JG']);
    }

    /**
     * @param $id
     * @return void
     */
    static function dURelations($id): void
    {
        $c_field_g_c_field = CfieldGCfield::findOrFail($id);
        foreach ($c_field_g_c_field->unitGroups()->get() as $unit_group) {
            $unit_group->ranges()->delete();
            $unit_group->units()->sync([]);
        }
        $c_field_g_c_field->unitGroups()->delete();
    }

    /**
     * @param $model
     * @param $changed
     * @return array|false
     */
    static function checkProducts($model, $changed): bool|array
    {
        if ($model->type === 'numeric' && $changed !== 'numeric') {
            $unit_ids = [];
            foreach ($model->unitGroups()->get() as $group) {
                $unit_ids = array_merge($group->units()->pluck('id')->toArray(), $unit_ids);
            }
            $products_count = CFieldProduct::whereIn('unit_id', $unit_ids)->
            where('cfield_id', $model->cfield_id)->
            where('g_cfield_id', $model->g_cfield_id)->
            count();
            if ($products_count) {
                $message = ' تغییر اعمال نشد ' . $products_count . 'محصول توسط نوع اتریبیوت عددی مقداردهی شده است!';
                return ['message' => $message, 'status' => 403];
            }
        } else if ($model->type === 'string' && $changed !== 'string') {
            $values_ids = $model->values()->pluck('id')->toArray();
            $products_count = DB::table('api_c_field_value_c_field_product')->whereIn('c_field_value_id', $values_ids)->count();
            if ($products_count) {
                $message = ' تغییر اعمال نشد ' . $products_count . ' محصول توسط نوع اتریبیوت رشته ای مقداردهی شده است!';
                return ['message' => $message, 'status' => 403];
            }
        }
        return false;
    }
    /**************************relations*************************/

    public function boolean(Request $request)
    {
        $this->authorize('update', $this->model);
        $validator = Validator::make($request->all(), [
            'boolean_zero_equal' => ['max:60', 'required'],
            'boolean_one_equal' => ['max:60', 'required'],
            'cfield_g_cfield_id' => ['required']
        ]);
        $validator->validate();
        $c_field_g_c_field = CfieldGCfield::findOrFail($request->cfield_g_cfield_id);
        //check products
        $res = $this->checkProducts($c_field_g_c_field, 'boolean');
        if ($res && $res['status'] == '403') {
            return response(['message' => $res['message']], 403);
        }
        //check products
        $c_field_g_c_field->update([
            'boolean_zero_equal' => $request->boolean_zero_equal,
            'boolean_one_equal' => $request->boolean_one_equal,
            'type' => 'boolean',
        ]);
        $this->dVRelations($request->cfield_g_cfield_id);
        $this->dURelations($request->cfield_g_cfield_id);
    }


    /**
     * @param Request $request
     * @return ResponseFactory|Response
     * @throws AuthorizationException
     * @throws ValidationException
     */
    public function vRelations(Request $request): Response|ResponseFactory
    {
        $this->authorize('update', $this->model);
        $validator = Validator::make($request->all(), [
            'values_ids' => 'nullable',
            'string_values_type' => 'in:JD,D&G,JG',
            'c_field_g_c_field_id' => 'required',
            'string_multiple' => 'boolean',
        ]);
        $validator->sometimes('values_ids', 'required', function ($input) {
            if ($input->string_values_type !== 'JG') {
                return true;
            } else {
                return false;
            }
        });
        $validator->validate();
        $c_field_g_c_field = CfieldGCfield::findOrFail($request->c_field_g_c_field_id);
        //check products
        $res = $this->checkProducts($c_field_g_c_field, 'string');
        if ($res && $res['status'] == '403') {
            return response(['message' => $res['message']], 403);
        }
        //check products
        /*********************************************/
        if (!$request->values_ids || $request->string_values_type === 'JG') {
            $values_ids = [];
        } else {
            $values_ids = $request->values_ids;
        }
        $selected_values = $c_field_g_c_field->values()->pluck('id')->toArray();
        $deleted_values_ids = [];
        foreach ($selected_values as $i) {
            if (!in_array($i, $values_ids)) {
                $deleted_values_ids[] = $i;
            }
        }
        /*********************************************/
        $related_deleted_values_products_count =
            CFieldProduct::where('cfield_id', $c_field_g_c_field->cfield_id)->
            where('g_cfield_id', $c_field_g_c_field->g_cfield_id)->
            whereHas('cFieldValues', function ($query) use ($deleted_values_ids) {
                $query->whereIn('c_field_value_id', $deleted_values_ids);
            })->
            count();
        if ($related_deleted_values_products_count) {
            if (!count($values_ids)) {
                $msg = ' امکان تغییر نوع اتریبیوت رشته ای به تنها آزاد وجود ندارد! ' . $related_deleted_values_products_count . ' محصول با مقادیر پیشفرض مقداردهی شده است! ';
            } else {
                $msg = ' امکان حذف مقادیری که توسط یک محصول خاص در دسته بندی فوق برای اتریبیوت فوق انتخاب شده وجود ندارد! ' . $related_deleted_values_products_count . '  محصول با مقادیر انتخاب شده مقداردهی شده است! ';
            }
            return response([
                'message' => $msg
            ], 403);
        }
        /*********************************************/
        if (!$request->string_multiple && $c_field_g_c_field->string_multiple) {
            $related_multiple_values_products_count = CFieldProduct::withCount('cFieldValues')->
            where('cfield_id', $c_field_g_c_field->cfield_id)->
            where('g_cfield_id', $c_field_g_c_field->g_cfield_id)->get()->
            where('c_field_values_count', '>', 1)->count();
            if ($related_multiple_values_products_count) {
                return response([
                    'message' => 'تغییر اعمال نشد، ' . $related_multiple_values_products_count . ' محصول به صورت چندگانه مقدار دهی شده است!'
                ], 403);
            }
        }
        /*********************************************/
        $c_values = CFieldValue::whereIn('id', $values_ids)->get();
        $c_field_g_c_field->values()->sync($c_values);
        //////////////////
        $c_field_g_c_field->update
        ([
            'type' => 'string',
            'string_values_type' => $request->string_values_type,
            'string_multiple' => $request->string_multiple,
        ]);
        $this->dURelations($request->c_field_g_c_field_id);
        $this->dBEqual($request->c_field_g_c_field_id);
        return response(['message' => 'done!']);
    }

    /**
     * @param Request $request
     * @return ResponseFactory|Response
     * @throws AuthorizationException
     */
    public function uRelations(Request $request): Response|ResponseFactory
    {
        $this->authorize('update', $this->model);
        if (!count($request->all()['data'])) {
            return response(['message' => 'دیتا ناقص است!'], 403);
        }
        $validator = Validator::make($request->all(), [
            "data.*.unit_group_id" => ['required', new UnitGroupId,],
            "data.*.unit_with_space" => ["boolean",],
            "data.*.unit_zero_equal" => ["max:60"],
            "data.*.unit_show_type" => [new UnitShowType,],
            "data.*.indicator_unit_id" => [new IndicatorUnitId,],
            "data.*.selected_units" => ['required',],
            "data.*.selected_units.*.id" => [new SelectedUnits,],
            "data.*.ranges" => [new UnitRanges],
            "data.filter_status" => ['boolean',],
        ]);
        if (!$validator->passes()) {
            $messages = [];
            $errors = $validator->errors()->all();
            $words = require base_path('/resources/lang/fa/validation.php');
            foreach ($validator->errors()->keys() as $err_key) {
                try {
                    $data_key = explode('.', $err_key)[1];
                    $name = explode('.', $err_key)[2];
                    $translate = $words['attributes'][$name] ?? $name;
                    $unit_group_id = $request['data'][$data_key]['unit_group_id'];
                    $messages[$unit_group_id][] = str_replace($err_key, $translate, $validator->errors()->get($err_key)[0]);
                } catch (\Exception $e) {
                }
            }
            return response($messages, 422);
        }
        function setData($unit_group, $item): void
        {
            $selected_unit_ids = collect($item['selected_units'])->pluck('id')->toArray();
            $unit_group->units()->sync(Unit::whereIn('id', $selected_unit_ids)->get());
            if ($item['unit_show_type'] === 'multiple') {
                $unit_group->ranges()->delete();
                foreach ($item['ranges'] as $range) {
                    $unit_group->ranges()->create([
                        'unit_id' => $range['unit_id'],
                        'ordering' => $range['ordering'],
                        'min' => $range['min'],
                        'max' => $range['max'],
                    ]);
                }
            }
        }

        $messages = [];
        $c_field_g_c_field = CfieldGCfield::findOrFail($request->c_field_g_c_field_id);
        $current_group_ids = $c_field_g_c_field->unitGroups()->pluck('unit_group_id')->toArray();
        $selected_group_ids = [];
        foreach ($request->all()['data'] as $item) {
            $selected_group_ids[] = $item['unit_group_id'];
            $unit_group = $c_field_g_c_field->
            unitGroups()->
            where('unit_group_id', $item['unit_group_id'])->
            first();
            if ($unit_group) {
                $current_ids = $unit_group->units()->pluck('id')->toArray();
                $selected_unit_ids = collect($item['selected_units'])->pluck('id')->toArray();
                $deleted_unit_ids = [];
                foreach ($current_ids as $current_id) {
                    if (!in_array($current_id, $selected_unit_ids)) {
                        $deleted_unit_ids[] = $current_id;
                    }
                }
                $related_deleted_units_products_count = CFieldProduct::where('cfield_id', $c_field_g_c_field->cfield_id)->
                where('g_cfield_id', $c_field_g_c_field->g_cfield_id)->
                whereIn('unit_id', $deleted_unit_ids)->count();
                if ($related_deleted_units_products_count) {
                    //dd('here');
                    $message = 'امکان حذف واحد هایی که توسط یک محصول خاص در دسته بندی فوق برای اتریبیوت فوق انتخاب شده وجود ندارد! ' . $related_deleted_units_products_count . ' محصول با واحد های حذف شده مقداردهی شده است! ';
                    if (!in_array($message, $messages)) {
                        $messages[] = $message;
                    }
                    continue;
                }
                $unit_group->update([
                    'indicator_unit_id' => $item['indicator_unit_id'],
                    'unit_show_type' => $item['unit_show_type'],
                    'unit_zero_equal' => $item['unit_zero_equal'],
                    'unit_with_space' => $item['unit_with_space'],
                ]);
            } else {
                $unit_group = $c_field_g_c_field->unitGroups()->create([
                    'unit_group_id' => $item['unit_group_id'],
                    'indicator_unit_id' => $item['indicator_unit_id'],
                    'unit_show_type' => $item['unit_show_type'],
                    'unit_zero_equal' => $item['unit_zero_equal'],
                    'unit_with_space' => $item['unit_with_space'],
                ]);
            }
            setData($unit_group, $item);
        }
        $c_field_g_c_field->update([
            'type' => 'numeric',
            'filter_status' => $request->filter_status
        ]);
        $messages = $this->checkDeletedUnitGroups($messages, $current_group_ids, $selected_group_ids, $c_field_g_c_field);
        $this->dVRelations($request->c_field_g_c_field_id);
        $this->dBEqual($request->c_field_g_c_field_id);
        return response(['message' => 'اطلاعات با موفقیت ویرایش شد!', 'errors' => implode(" ", $messages)], 200);
    }
    //<=============================================

    /**
     * @param $messages
     * @param $current_group_ids
     * @param $selected_group_ids
     * @param $c_field_g_c_field
     * @return mixed
     */
    public function checkDeletedUnitGroups($messages, $current_group_ids, $selected_group_ids, $c_field_g_c_field): mixed
    {
        $deleted_group_ids = [];
        foreach ($current_group_ids as $current_group_id) {
            if (!in_array($current_group_id, $selected_group_ids)) {
                $deleted_group_ids[] = $current_group_id;
            }
        }
        foreach ($deleted_group_ids as $deleted_group_id) {
            $related_group = CGCFieldUnitGroup::where('unit_group_id', $deleted_group_id)->where('cfield_g_cfield_id', $c_field_g_c_field->id)->first();
            if ($related_group) {
                $deleted_unit_ids = $related_group->units()->pluck('id')->toArray();
                $related_deleted_units_products_count = CFieldProduct::where('cfield_id', $c_field_g_c_field->cfield_id)->
                where('g_cfield_id', $c_field_g_c_field->g_cfield_id)->
                whereIn('unit_id', $deleted_unit_ids)->count();
                if ($related_deleted_units_products_count) {
                    $message = 'امکان حذف گروه هایی که واحد های آن توسط یک محصول خاص در دسته بندی فوق برای اتریبیوت فوق انتخاب شده وجود ندارد! ' . $related_deleted_units_products_count . ' محصول با واحد های حذف شده مقداردهی شده است! ';
                    if (!in_array($message, $messages)) {
                        $messages[] = $message;
                    }
                    continue;
                }
                $related_group->units()->sync([]);
                $related_group->delete();
            }
        }
        return $messages;
    }
}
