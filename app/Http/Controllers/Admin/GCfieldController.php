<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\AdminController;
use App\Http\Requests\Admin\GCfieldRequest;
use App\Models\Category;
use App\Models\CField;
use App\Models\CfieldGCfield;
use App\Models\GCfield;
use App\Models\Product;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Class GCfieldController
 * @package App\Http\Controllers\Admin
 */
class GCfieldController extends AdminController
{
    protected $model = 'App\Models\GCfield';

    /**
     * @param Request $request
     * @return LengthAwarePaginator|View
     * @throws AuthorizationException
     */
    public function index(Request $request): LengthAwarePaginator|View
    {
        // Check authorization
        $this->authorize('_list', $this->model);

        if ($request->wantsJson()) {
            $category_id = $request->input('category_id', null);
            return GCfield::select(['id', 'label', 'ordering', 'category_id', 'nickname'])
                ->where('category_id', $category_id)
                ->orderBy('ordering', 'ASC')
                ->paginate(100);
        }

        return view('admin.category-g-cfields.index',
            [
                'user' => Auth::user(),
            ]);
    }

    /**
     * @param GCfieldRequest $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function store(GCfieldRequest $request): JsonResponse
    {
        // Check authorization
        $this->authorize('create', $this->model);

        // Get request data
        $data = $request->only('category_id', 'label', 'ordering', 'nickname');

        $category = Category::findOrFail($data['category_id']);

        $gCfield = new GCfield($data);
        $category->gCfields()->save($gCfield);

        return response()->json(['message' => 'ذخیره شد!'], 200);
    }

    /**
     * @param GCfieldRequest $request
     * @param $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function update(GCfieldRequest $request, $id): JsonResponse
    {
        // Check authorization
        $this->authorize('update', $this->model);

        // Get request data
        $data = $request->only('label', 'ordering', 'nickname');

        $gCfield = GCfield::findOrFail($id);

        $gCfield->update($data);

        return response()->json(['message' => 'بروزرسانی شد!'], 200);
    }

    /**
     * @param Request $request
     * @param $id
     * @return mixed
     */
    public function cfields(Request $request, $id): mixed
    {
        list($col, $dir) = explode('|', $request->input('sort', 'ordering|asc'));
        return CfieldGCfield::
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
            ->where('g_cfield_id', $id)
            ->orderBy($col, $dir)
            ->paginate(100);
    }

    /**
     * @param Request $request
     * @param $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function saveCfield(Request $request, $id): JsonResponse
    {
        // Check authorization
        $this->authorize('update', $this->model);
        $cfield_id = $request->input('cfield_id', null);
        $data = $request->only(['ordering', 'icon', 'shortname', 'value_rtl', 'shortvalue_rtl', 'filter_status']);
        $c_field_g_c_field = CfieldGCfield::where('g_cfield_id', $id)
            ->where('cfield_id', $cfield_id);
        if (isset($data['value_rtl']) && !is_numeric($data['value_rtl'])) {
            unset($data['value_rtl']);
        }

        if (isset($data['shortvalue_rtl']) && !is_numeric($data['shortvalue_rtl'])) {
            unset($data['shortvalue_rtl']);
        }


        if (isset($data['filter_status']) && !is_numeric($data['filter_status'])) {
            unset($data['filter_status']);
        } elseif (isset($data['filter_status']) && $data['filter_status']) {
            foreach ($c_field_g_c_field->first()->unitGroups()->get() as $unitGroup) {
                if (!$unitGroup->indicator_unit_id || !$unitGroup->unit_show_type) {
                    return response()->json(['message' => 'انتخاب نوع نمایش واحد یا واحد شاخص الزامی است!'],403);
                }
            }
        }

        if (isset($data['ordering']) && !is_numeric($data['ordering'])) {
            unset($data['ordering']);
        }

        if (isset($data['icon']) && !$data['icon']) {
            unset($data['icon']);
        }

        if (isset($data['shortname']) && !$data['shortname']) {
            unset($data['shortname']);
        }

        CfieldGCfield::where('g_cfield_id', $id)
            ->where('cfield_id', $cfield_id)
            ->update($data);

        return response()->json([], 200);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function attachCfield(Request $request): JsonResponse
    {
        // Check authorization
        $this->authorize('attach-cfield', $this->model);

        $ids = $request->input('ids', []);
        $category_id = (int)$request->input('category_id', null);
        $g_cfield_id = (int)$request->input('g_cfield_id', null);

        $g_cfield = GCfield::findOrFail($g_cfield_id);

        if ($category_id) {
            foreach ($ids as $cfield_id) {
                if (!DB::table('api_cfield_g_cfield')
                    ->where('cfield_id', $cfield_id)
                    ->where('g_cfield_id', $g_cfield->id)->count()) {

                    $lastItem = $g_cfield->cfields()->orderBy('ordering', 'desc')->first();
                    $ordering = 0;
                    if ($lastItem) {
                        $ordering = $lastItem->pivot->ordering + 1;
                    }

                    if (!DB::table('api_cfield_g_cfield')
                        ->leftJoin('api_g_cfields', 'api_g_cfields.id', '=', 'api_cfield_g_cfield.g_cfield_id')
                        ->where('api_cfield_g_cfield.cfield_id', $cfield_id)
                        ->where('api_g_cfields.category_id', $category_id)
                        ->where('api_g_cfields.nickname', $g_cfield->nickname)
                        ->count()) {

                        DB::table('api_cfield_g_cfield')->insert([
                            'cfield_id' => $cfield_id,
                            'g_cfield_id' => $g_cfield->id,
                            'ordering' => $ordering,
                        ]);
                    }
                }
            }

            return response()->json(['message' => 'افزوده شد!'], 200);
        }


        return response()->json(['message' => 'خطا!'], 500);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function detachCfield(Request $request): JsonResponse
    {
        // Check authorization
        $this->authorize('detach-cfield', $this->model);

        $cfield_id = (int)$request->input('cfield_id', null);
        $g_cfield_id = (int)$request->input('g_cfield_id', null);

        $g_cfield = GCfield::findOrFail($g_cfield_id);

        $count = DB::table('api_cfield_product')
            ->where('g_cfield_id', $g_cfield_id)
            ->where('cfield_id', $cfield_id)
            ->count();

        if (!$count) {
            $c_field_g_c_field = CfieldGCfield::
            where('cfield_id', $cfield_id)->
            where('g_cfield_id', $g_cfield->id)->
            first();
            //units ranges
            $c_field_g_c_field->values()->sync([]);
            foreach ($c_field_g_c_field->unitGroups()->get() as $unit_group) {
                $unit_group->units()->sync([]);
                $unit_group->ranges()->delete();
            }
            $c_field_g_c_field->unitGroups()->delete();
            $c_field_g_c_field->delete();
            //values
        } else {
            return response()->json(['message' => 'این اتریبیوت در ' . $count .
                ' کالا استفاده شده و قابل حذف از این گروه نیست!'], 500);
        }

        return response()->json(['message' => 'حذف شد!'], 200);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function mergeCfield(Request $request): JsonResponse
    {
        // Check authorization
        $this->authorize('merge-cfield', $this->model);

        $src_gid = (int)$request->input('src_gid', null);
        $src_cid = (int)$request->input('src_cid', null);
        $dst_gid = (int)$request->input('dst_gid', null);
        $dst_cid = (int)$request->input('dst_cid', null);
        $now = now();


        if ($src_gid === $dst_gid && $src_cid === $dst_cid) {
            return response()->json(['message' => 'ادغام انجام نشد. مبدا و مقصد یکسان است!'], 500);
        }

        $src_g = GCfield::find($src_gid);
        $src_c = CField::find($src_cid);
        $dst_g = GCfield::find($dst_gid);
        $dst_c = CField::find($dst_cid);

        $access1 = false;
        $related_c_field_g_c_field = CfieldGCfield::where('cfield_id', $src_cid)->where('g_cfield_id', $src_gid)->first();
        if ($related_c_field_g_c_field) {
            if ($related_c_field_g_c_field->type === 'string' && $related_c_field_g_c_field->string_values_type === 'JG') {
                $access1 = true;
            }
        }
        $access2 = false;
        $related_c_field_g_c_field = CfieldGCfield::where('cfield_id', $dst_cid)->where('g_cfield_id', $dst_gid)->first();
        if ($related_c_field_g_c_field) {
            if ($related_c_field_g_c_field->type === 'string' && $related_c_field_g_c_field->string_values_type === 'JG') {
                $access2 = true;
            }
        }

        if (!$access1 || !$access2) {
            return response()->json(['message' => 'ادغام انجام نشد. نوع اتریبیوت مبدا یا مقصد تنها می تواند رشته ای و فقط آزاد باشد!'], 500);
        }

        if (!$src_g) {
            return response()->json(['message' => 'ادغام انجام نشد. گروه مبدا یافت نشد!'], 500);
        }

        if (!$src_c) {
            return response()->json(['message' => 'ادغام انجام نشد. اتریبیوت مبدا یافت نشد!'], 500);
        }

        if (!$dst_g) {
            return response()->json(['message' => 'ادغام انجام نشد. گروه مقصد یافت نشد!'], 500);
        }

        if (!$dst_c) {
            return response()->json(['message' => 'ادغام انجام نشد. اتریبیوت مقصد یافت نشد!'], 500);
        }


        $items = DB::table('api_cfield_product as CP')->
        select([
            'CP.product_id',
            'CP.cfield_id as src_cfield_id',
            'CP.g_cfield_id as src_g_cfield_id',
            'CP.value as src_value',
            'CP.shortvalue as src_shortvalue',
            'CP.value_rtl as src_value_rtl',
            'CP.shortvalue_rtl as src_shortvalue_rtl',

            'CP.string_value as src_string_value'
        ])
            ->selectRaw('(SELECT value FROM wp_api_cfield_product WHERE product_id = wp_CP.product_id AND g_cfield_id = ' .
                $dst_g->id . ' AND cfield_id = ' . $dst_c->id . ') AS dst_value')
            ->selectRaw('(SELECT shortvalue FROM wp_api_cfield_product WHERE product_id = wp_CP.product_id AND g_cfield_id = ' .
                $dst_g->id . ' AND cfield_id = ' . $dst_c->id . ') AS dst_shortvalue')
            ->selectRaw('(SELECT string_value FROM wp_api_cfield_product WHERE product_id = wp_CP.product_id AND g_cfield_id = ' .
                $dst_g->id . ' AND cfield_id = ' . $dst_c->id . ') AS dst_string_value')
            ->selectRaw('(SELECT value_rtl FROM wp_api_cfield_product WHERE product_id = wp_CP.product_id AND g_cfield_id = ' .
                $dst_g->id . ' AND cfield_id = ' . $dst_c->id . ') AS dst_value_rtl')
            ->selectRaw('(SELECT shortvalue_rtl FROM wp_api_cfield_product WHERE product_id = wp_CP.product_id AND g_cfield_id = ' .
                $dst_g->id . ' AND cfield_id = ' . $dst_c->id . ') AS dst_shortvalue_rtl')
            ->where('CP.g_cfield_id', $src_g->id)
            ->where('CP.cfield_id', $src_c->id)
            ->get();

        foreach ($items as $item) {
            if (!$item->dst_value) {
                $cnt = DB::table('api_cfield_product')
                    ->where('cfield_id', $dst_c->id)
                    ->where('g_cfield_id', $dst_g->id)
                    ->where('product_id', $item->product_id)
                    ->count();

                if ($cnt) {
                    DB::table('api_cfield_product')
                        ->where('cfield_id', $dst_c->id)
                        ->where('g_cfield_id', $dst_g->id)
                        ->where('product_id', $item->product_id)
                        ->update([
                            'value' => $item->src_value,
                            'shortvalue' => $item->src_shortvalue,
                            'string_value' => $item->src_string_value,
                            'value_rtl' => $item->src_value_rtl,
                            'shortvalue_rtl' => $item->src_shortvalue_rtl,
                            'updated_at' => $now->format('Y-m-d H:i:s'),
                        ]);
                } else {
                    DB::table('api_cfield_product')->insert([
                        'cfield_id' => $dst_c->id,
                        'g_cfield_id' => $dst_g->id,
                        'product_id' => $item->product_id,
                        'value' => $item->src_value,
                        'shortvalue' => $item->src_shortvalue,
                        'string_value' => $item->src_string_value,
                        'value_rtl' => $item->src_value_rtl,
                        'shortvalue_rtl' => $item->src_shortvalue_rtl,
                        'created_at' => $now->format('Y-m-d H:i:s'),
                        'updated_at' => $now->format('Y-m-d H:i:s'),
                    ]);
                }
            }

            DB::table('api_cfield_product')
                ->where('cfield_id', $src_c->id)
                ->where('g_cfield_id', $src_g->id)
                ->where('product_id', $item->product_id)
                ->delete();
        }


        DB::table('api_cfield_g_cfield')
            ->where('cfield_id', $src_c->id)
            ->where('g_cfield_id', $src_g->id)
            ->delete();


        return response()->json(['message' => 'ادغام اتریبیوت ها با موفقیت انجام شد.'], 200);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function moveCfield(Request $request): JsonResponse
    {
        // Check authorization
        $this->authorize('move-cfield', $this->model);

        $cfield_id = (int)$request->input('cfield_id', null);
        $from = (int)$request->input('from', null);
        $to = (int)$request->input('to', null);
        $now = now();

        if (!$cfield_id) {
            return response()->json(['message' => 'انتقال انجام نشد. اتریبیوت یافت نشد!'], 500);
        }

        if ($from === $to) {
            return response()->json(['message' => 'انتقال انجام نشد. مبدا و مقصد یکسان است!'], 500);
        }

        if (!DB::table('api_cfield_g_cfield')->where('g_cfield_id', $to)->where('cfield_id', $cfield_id)->count()) {
            // wp_api_cfield_g_cfield
            DB::table('api_cfield_g_cfield')
                ->where('g_cfield_id', $from)
                ->where('cfield_id', $cfield_id)
                ->update(['g_cfield_id' => $to]);
        }

        // wp_api_cfield_product
        DB::table('api_cfield_product')
            ->where('cfield_id', $cfield_id)
            ->where('g_cfield_id', $from)
            ->update(['g_cfield_id' => $to, 'updated_at' => $now->format('Y-m-d H:i:s')]);

        return response()->json(['message' => 'انتقال با موفقیت انجام شد.'], 200);
    }

    /**
     * @param Request $request
     * @param $id
     * @return LengthAwarePaginator
     */
    public function productCfields(Request $request, $id): LengthAwarePaginator
    {
        $product_id = $request->input('product_id', null);
        $id = (int)$id;

        return CfieldGCfield::
        with([
            'unitGroups' => function ($query) {
                $query->with(['units', 'ranges']);
            },
        ])->
        with([
            'values' => function ($query) {
                $query->
                select('id', 'value', 'rtl');
            },
        ])->
        select(
            [
                'id',
                'type AS c_type',
                'g_cfield_id',
                'cfield_id',
                'ordering',
                'icon',
                'shortname',
                'string_multiple',
                'boolean_zero_equal',
                'boolean_one_equal',
                'string_values_type',
                DB::raw('(SELECT value FROM wp_api_cfield_product WHERE cfield_id = wp_api_cfield_g_cfield.cfield_id
                AND product_id = ' . $product_id . ' AND g_cfield_id = ' . $id . ') AS value'),

                DB::raw('(SELECT shortvalue FROM wp_api_cfield_product WHERE cfield_id = wp_api_cfield_g_cfield.cfield_id
                AND product_id = ' . $product_id . ' AND g_cfield_id = ' . $id . ') AS shortvalue'),

                DB::raw('(SELECT value_rtl FROM wp_api_cfield_product WHERE cfield_id = wp_api_cfield_g_cfield.cfield_id
                AND product_id = ' . $product_id . ' AND g_cfield_id = ' . $id . ') AS value_rtl'),

                DB::raw('(SELECT shortvalue_rtl FROM wp_api_cfield_product WHERE cfield_id = wp_api_cfield_g_cfield.cfield_id
                AND product_id = ' . $product_id . ' AND g_cfield_id = ' . $id . ') AS shortvalue_rtl'),

                DB::raw('(SELECT unit_id FROM wp_api_cfield_product WHERE cfield_id = wp_api_cfield_g_cfield.cfield_id
                AND product_id = ' . $product_id . ' AND g_cfield_id = ' . $id . ') AS unit_id'),

                DB::raw('(SELECT unit_value FROM wp_api_cfield_product WHERE cfield_id = wp_api_cfield_g_cfield.cfield_id
                AND product_id = ' . $product_id . ' AND g_cfield_id = ' . $id . ') AS unit_value'),

                DB::raw('(SELECT GROUP_CONCAT( wp_api_c_field_value_c_field_product.c_field_value_id ) FROM
	         	wp_api_c_field_value_c_field_product
		        LEFT JOIN wp_api_cfield_product ON wp_api_c_field_value_c_field_product.c_field_product_id =
		        wp_api_cfield_product.id WHERE wp_api_cfield_product.cfield_id = wp_api_cfield_g_cfield.cfield_id  AND
		        wp_api_cfield_product.product_id = ' . $product_id . ' AND wp_api_cfield_product.g_cfield_id =  ' . $id . ')
		        AS c_field_value_ids'),

                DB::raw('(SELECT string_value FROM wp_api_cfield_product WHERE cfield_id = wp_api_cfield_g_cfield.cfield_id
                AND product_id = ' . $product_id . ' AND g_cfield_id = ' . $id . ') AS string_value'),

                DB::raw('(SELECT boolean_status FROM wp_api_cfield_product WHERE cfield_id = wp_api_cfield_g_cfield.cfield_id
                AND product_id = ' . $product_id . ' AND g_cfield_id = ' . $id . ') AS boolean_status'),

                DB::raw('(SELECT boolean_status FROM wp_api_cfield_product WHERE cfield_id = wp_api_cfield_g_cfield.cfield_id
                AND product_id = ' . $product_id . ' AND g_cfield_id = ' . $id . ') AS boolean_status'),

                DB::raw('(SELECT string_value_rtl FROM wp_api_cfield_product WHERE cfield_id = wp_api_cfield_g_cfield.cfield_id
                AND product_id = ' . $product_id . ' AND g_cfield_id = ' . $id . ') AS string_value_rtl'),
            ])
            ->with([
                'cfield' => function ($query) {
                    $query->select(['id', 'label', 'name']);
                },
            ])
            ->where('g_cfield_id', $id)
            ->orderBy('ordering', 'asc')
            ->paginate(100);
    }

    /**
     * @param Request $request
     * @param $id
     * @return JsonResponse
     */
    public function saveProductCfield(Request $request, $id): JsonResponse
    {

        $id = (int)$id;

        $data = $request->only('value', 'shortvalue', 'product_id', 'cfield_id', 'value_rtl', 'shortvalue_rtl');
        $data['g_cfield_id'] = $id;

        if (isset($data['value'])) {
            $data['value'] = str_replace('ـ', '', $data['value']);
        }

        if (isset($data['shortvalue'])) {
            $data['shortvalue'] = str_replace('ـ', '', $data['shortvalue']);
        }

        if (isset($data['value_rtl']) && !is_numeric($data['value_rtl'])) {
            unset($data['value_rtl']);
        }

        if (isset($data['shortvalue_rtl']) && !is_numeric($data['shortvalue_rtl'])) {
            unset($data['shortvalue_rtl']);
        }

        $product = Product::findOrFail($data['product_id']);

        $gcfield = GCfield::findOrFail($id);
        $cfield = CField::findOrFail($data['cfield_id']);

        $product->saveAttribute($gcfield, $cfield, $data);

        return response()->json([], 200);
    }

    /**
     * @param $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function destroy($id): JsonResponse
    {
        // Check authorization
        $this->authorize('delete', $this->model);

        try {
            $g_cfield = GCfield::findOrFail($id);
            $g_cfield->delete();
        } catch (\Exception $e) {
            return response()->json(['message' => ' لطفا ابتدا اتریبیوت های این گروه را حذف کنید!'], 500);
        }

        return response()->json(['message' => 'حذف شد!'], 200);
    }

}
