<?php

use App\Http\Controllers\Api\V1\SellerPanel\GeneralController;
use App\Lib\Routes\RouteWebSwagger;
use App\Models\CfieldGCfield;
use Illuminate\Support\Facades\Route;


RouteWebSwagger::init();
Route::get('financial/{code}', [GeneralController::class, 'getInvoiceFactor']);
Route::get('financial/print/{code}', [GeneralController::class, 'downloadInvoiceFactor']);
\App\Helpers\RouteSiteHelper::init();
\App\Helpers\RouteUserHelper::init();
\App\Helpers\RouteSellerHelper::init();
\App\Helpers\RouteAdminHelper::init();

// Authentication routes
\Illuminate\Support\Facades\Auth::routes();

Route::get('/test', function () {
    $category_id = 10;
    $this_attrs = [];
    $attrs = CfieldGCfield::
    whereHas('gCField', function ($query) use ($category_id) {
        $query->where('category_id', $category_id);
    })->
    with([
        'unitGroups' => function ($query) {
            $query->with(['units', 'ranges']);
        },
    ])->
    with([
        'values' => function ($query) {
            $query->
            select('id', 'value');
        },
    ])->
    select(
        [
            'id',
            'type',
            'cfield_id',
            'g_cfield_id',
            'ordering',
            'icon',
            'shortname',
            'value_rtl',
            'shortvalue_rtl',
            'filter_status',
            'boolean_zero_equal',
            'boolean_one_equal',
            'string_values_type',
            'attr_logs',
            'string_multiple',
        ])
        ->with(['cfield'])
        ->orderBy('ordering', 'asc')
        ->get();
    foreach ($attrs as $attr) {
        $groups = [];
        $values = [];
        if ($attr->type === 'numeric') {
            foreach ($attr->unitGroups as $unit_group) {
                $units = [];
                foreach ($unit_group->units as $unit) {
                    $units[] = [
                        'unit_id' => $unit->id,
                        'unit_name' => $unit->name,
                    ];
                }
                $groups[] = [
                    'units' => $units,
                    'group_name' => $unit_group->name,
                    'group_id' => $unit_group->id,
                ];
            }
        }
        foreach ($attr->values as $value) {
            $values[] = [
                'id' => $value->id,
                'value' => $value->value
            ];
        }

        $this_attrs[] = [
            'id' => $attr->id,
            'type' => $attr->type,
            'name' => $attr->cfield->label,
            'defaults' => $values,
            'groups' => $groups
        ];
    }
    return response($this_attrs);
});