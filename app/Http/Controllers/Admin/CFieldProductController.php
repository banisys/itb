<?php

namespace App\Http\Controllers\Admin;

use App\Models\CfieldGCfield;
use App\Models\CFieldProduct;
use App\Models\CFieldValue;
use App\Http\Controllers\AdminController;
use App\Lib\Traits\ElasticTrait;
use App\Models\Product;
use Elastic\Elasticsearch\Exception\AuthenticationException;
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
class CFieldProductController extends AdminController
{
    protected $model = 'App\Models\Product'; //authorize with (Unit)

    use ElasticTrait;

    /**
     * @param $g_cfield_id
     * @param $cfield_id
     * @param $product_id
     * @return mixed
     */
    static function getModel($g_cfield_id, $cfield_id, $product_id): mixed
    {
        return CFieldProduct::
        where('g_cfield_id', $g_cfield_id)->
        where('product_id', $product_id)->
        where('cfield_id', $cfield_id);
    }

    /**
     * @param $values
     * @param $c_field_product
     * @return void
     */
    private function uValue($values, $c_field_product): void
    {
        if ($values['unit_value'] === null) {
            return;
        }
        if ($values['unit_value']) {
            $unit_value = (float)$values['unit_value'];
        } else {
            $unit_value = 0;
        }
        $c_field_product->update([
            'unit_id' => $values['unit_id'],
            'unit_value' => $unit_value
        ]);
        //return response(['message' => 'done!']);
    }

    /**
     * @param $values
     * @param $c_field_product
     * @param $type
     * @return void
     * @throws AuthenticationException
     */
    private function cValue($values, $c_field_product, $type): void
    {
        $str_len = strlen($values['string_value']);
        if ($str_len > 256) {
            $msg1 = 'حداکثر تعداد کاراکتر های مجاز برای مقدار دهی 256 کاراکتر است!';
        }
        function is_c_field_value_ids_required($type, $string_value): bool
        {
            if ($type === 'JD') {
                return true;
            } else {
                if (!$string_value) {
                    return true;
                }
            }
            return false;
        }

        function is_string_value_required($type): bool
        {
            if ($type === 'JG') {
                return true;
            }
            return false;
        }

        if (is_c_field_value_ids_required($type, $values['string_value'])) {
            if (!$values['c_field_value_ids']) {
                $msg2 = 'مقدار دهی به اتریبیوت اجباری است!';
            }
        }
        if (is_string_value_required($type)) {
            $msg2 = 'مقدار دهی به اتریبیوت اجباری است!';
        }
        if (isset($msg2) || isset($msg1)) {
            //return response(['message' => ($msg1 ?? '') . ($msg2 ?? '')], 403);
        }

        if (isset($values['c_field_value_ids']) && is_array($values['c_field_value_ids'])) {
            $this->updateProductAttrs('string', $values, $c_field_product);
            $c_field_product->cFieldValues()->sync(CFieldValue::whereIn('id', $values['c_field_value_ids'])->get());
        }
        $c_field_product->update([
//            'type' => 'string',
            'string_value' => $values['string_value'], //<= here
            'string_value_rtl' => $values['rtl'],
            'unit_id' => null,
            'unit_value' => null,
            'boolean_status' => null,
        ]);

    }

    /**
     * @param $values
     * @param $c_field_product
     * @return void
     */
    private function bStatus($values, $c_field_product): void
    {
        $c_field_product->cFieldValues()->sync([]);
        $c_field_product->update([
//            'type' => 'boolean',
            'string_value' => null,
            'unit_id' => null,
            'unit_value' => null,
            'boolean_status' => $values['boolean_status'],
        ]);
    }

    //<=========================================

    /**
     * @param Request $request
     * @return Application|ResponseFactory|Response
     * @throws AuthenticationException
     */
    public function store(Request $request): Response|Application|ResponseFactory
    {
        $product_id = $request->product_id;
        $c_field_g_c_field_id = $request->c_field_g_c_field_id;
        $values = $request->values;
        if (!$product_id || !$c_field_g_c_field_id || !count($values)) {
            return response(['message' => 'اطلاعات ناقص است!'], 403);
        }
        $c_field_g_c_field = CfieldGCfield::findOrFail($c_field_g_c_field_id);
        function cfp($c_field_g_c_field, $product_id)
        {
            return CFieldProduct::
            where('g_cfield_id', $c_field_g_c_field->g_cfield_id)->
            where('product_id', $product_id)->
            where('cfield_id', $c_field_g_c_field->cfield_id);
        }

        $c_field_product = cfp($c_field_g_c_field, $product_id);
        if (!$c_field_product->exists()) {
            CFieldProduct::create
            ([
//                'type' => 'temp',
                'string_value' => null,
                'unit_id' => null,
                'unit_value' => null,
                'boolean_status' => null,
                'value' => null,
                'cfield_id' => $c_field_g_c_field->cfield_id,
                'g_cfield_id' => $c_field_g_c_field->g_cfield_id,
                'product_id' => $product_id,
            ]);
            $c_field_product = cfp($c_field_g_c_field, $product_id);
        }

        foreach ($values as $value) {
            ////////<=============new
            if ($value['name'] === 'numeric') {
                if ($c_field_g_c_field->type !== 'numeric') {
                    return response(['message' => 'نوع اتریبیوت تغییر یافته است!'], 403);
                }
                if (isset($value['value']['unit_id']) && $value['value']['unit_id']) {
                    $this->updateProductAttrs($value['name'], $value['value'], $c_field_product);
                    $this->uValue($value['value'], $c_field_product);
                }
            }
            if ($value['name'] === 'string') {
                if ($c_field_g_c_field->type !== 'string') {
                    return response(['message' => 'نوع اتریبیوت تغییر یافته است!'], 403);
                }
                $this->cValue($value['value'], $c_field_product->first(), $c_field_g_c_field->type);
            }
            if ($value['name'] === 'boolean') {
                if ($c_field_g_c_field->type !== 'boolean') {
                    return response(['message' => 'نوع اتریبیوت تغییر یافته است!'], 403);
                }
                if (isset($value['value']['boolean_status']) && gettype($value['value']['boolean_status'] == "integer" && $value['value']['boolean_status'] <= 1 && $value['value']['boolean_status'] >= 0)) {
                    $this->bStatus($value['value'], $c_field_product->first());
                    //<==
                    $this->updateProductAttrs($value['name'], $value['value'], $c_field_product);
                    //<==
                }
            }
            ////////<=============old
            if ($value['name'] === 'value') {
                $c_field_product->update([
                    'value' => str_replace('ـ', '', $value['value']['value']),
                    'value_rtl' => $value['value']['rtl'],
                ]);
            }
            if ($value['name'] === 'shortvalue') {
                $c_field_product->update([
                    'shortvalue' => str_replace('ـ', '', $value['value']['value']),
                    'shortvalue_rtl' => $value['value']['rtl'],
                ]);
            }
            /***********************/

        }
        Product::where('id', $product_id)->update(['updated_by' => auth()->user()->id]);
        return response(['message' => 'done!']);
    }

    /**
     * @param Request $request
     * @return Application|ResponseFactory|Response
     * @throws AuthenticationException
     * @throws ValidationException
     */
    public function destroy(Request $request): Response|Application|ResponseFactory
    {
        Validator::make($request->all(), [
            'c_field_g_c_field_id' => 'required',
            'product_id' => 'required',
        ])->validate();
        $c_field_g_c_field = CfieldGCfield::findOrFail($request->c_field_g_c_field_id);
        $this->destroyProductAttrs($request->product_id, $c_field_g_c_field->id);
        $c_field_product = CFieldProduct::
        where('g_cfield_id', $c_field_g_c_field->g_cfield_id)->
        where('cfield_id', $c_field_g_c_field->cfield_id)->
        where('product_id', $request->product_id)->first();
        if ($c_field_product) {
            $c_field_product->cFieldValues()->sync([]);
            $c_field_product->delete();
        }
        return response(['message' => 'done!']);
    }
    //<=========================================
}
