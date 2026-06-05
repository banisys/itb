<?php

use App\Models\CField;
use App\Models\CfieldGCfield;
use App\Models\CFieldProduct;
use App\Models\Product;
use Illuminate\Database\Migrations\Migration;

class AttrCamera extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        function generateData($type, $names)
        {
            $r_cfield1 = CField::where('name', 'gsmarena_' . $type . '_final_camera_result')->first();
            $r_cfield2 = CField::where('name', 'gsmarena_' . $type . '_final_camera_count')->first();
            if (!$r_cfield1) {
                $c_id_1 = CField::create([
                    'label' => 'دوربین',
                    'name' => 'gsmarena_' . $type . '_final_camera_result',
                    'type' => 'text',
                    'unit' => '',
                    'values' => '[]',
                    'status' => 'p'
                ])->id;
            } else {
                $c_id_1 = $r_cfield1->id;
            }
            if (!$r_cfield2) {
                $c_id_2 = CField::create([
                    'label' => 'تعداد دوربین',
                    'name' => 'gsmarena_' . $type . '_final_camera_count',
                    'type' => 'text',
                    'unit' => '',
                    'values' => '[]',
                    'status' => 'p'
                ])->id;
            } else {
                $c_id_2 = $r_cfield2->id;
            }
            $gsmarena_related_camera_c_field_ids = CField::
            whereIn('name', $names)->
            pluck('id')->
            toArray();
            $gsmarena_related_camera_g_c_field_ids = CfieldGCfield::
            whereIn('cfield_id', $gsmarena_related_camera_c_field_ids)->
            pluck('g_cfield_id')->toArray();
            foreach ($gsmarena_related_camera_g_c_field_ids as $g_id) {
                if (!CfieldGCfield::where('cfield_id', $c_id_1)->where('g_cfield_id', $g_id)->exists()) {
                    CfieldGCfield::create([
                        'cfield_id' => $c_id_1,
                        'g_cfield_id' => $g_id,
                        'shortname' => 'دوربین'
                    ]);
                }
                if (!CfieldGCfield::where('cfield_id', $c_id_2)->where('g_cfield_id', $g_id)->exists()) {
                    CfieldGCfield::create([
                        'cfield_id' => $c_id_2,
                        'g_cfield_id' => $g_id,
                    ]);
                }
                $related_c_field_products = CFieldProduct::
                whereNotNull('value')->
                whereIn('cfield_id', $gsmarena_related_camera_c_field_ids)->
                get();
                foreach ($related_c_field_products as $related_c_field_product) {
                    if (!Product::find($related_c_field_product->product_id)) {
                        continue;
                    }
                    $related_product_c_field_name = CField::find($related_c_field_product->cfield_id)->name;
                    $arr = explode('_', $related_product_c_field_name);
                    $str_count = end($arr);
                    $count = 0;
                    switch ($str_count) {
                        case "single":
                            $count = 1;
                            break;
                        case "dual":
                            $count = 2;
                            break;
                        case "triple":
                            $count = 3;
                            break;
                        case "quad":
                            $count = 4;
                            break;
                        case "five":
                            $count = 5;
                            break;
                    }
                    $c_field_product2 =
                        CFieldProduct::
                        where('cfield_id', $c_id_2)->
                        where('g_cfield_id', $related_c_field_product->g_cfield_id)->
                        where('product_id', $related_c_field_product->product_id)->
                        first();
                    if (
                        !$c_field_product2
                    ) {
                        CFieldProduct::create([
                            'value' => $count,//$related_c_field_product->value,
                            'cfield_id' => $c_id_2,
                            'g_cfield_id' => $related_c_field_product->g_cfield_id,
                            'product_id' => $related_c_field_product->product_id,
                        ]);
                    } else {
                        $c_field_product2->update([
                            'value' => $count,
                        ]);
                    }
                    $c_field_product1 =
                        CFieldProduct::
                        where('cfield_id', $c_id_1)->
                        where('g_cfield_id', $related_c_field_product->g_cfield_id)->
                        where('product_id', $related_c_field_product->product_id)->
                        first();
                    if (
                        !$c_field_product1
                    ) {
                        CFieldProduct::create([
                            'value' => $related_c_field_product->value,
                            'shortvalue' => $related_c_field_product->shortvalue,
                            'shortvalue_rtl' => $related_c_field_product->shortvalue_rtl,
                            'cfield_id' => $c_id_1,
                            'g_cfield_id' => $related_c_field_product->g_cfield_id,
                            'product_id' => $related_c_field_product->product_id,
                        ]);
                    } else {
                        $c_field_product1->update([
                            'value' => $related_c_field_product->value,
                        ]);
                    }
                    $related_c_field_product->cFieldValues()->sync([]);
                    $related_c_field_product->delete();
                }
            }
        }
        generateData('main', ['main_camera_single', 'main_camera_dual', 'main_camera_triple', 'main_camera_quad', 'main_camera_five']);
        generateData('selfie', ['selfie_camera_single', 'selfie_camera_dual', 'selfie_camera_triple', 'selfie_camera_features', 'selfie_camera_five']);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        //
    }
}
