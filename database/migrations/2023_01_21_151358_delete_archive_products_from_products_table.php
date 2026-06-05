<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DeleteArchiveProductsFromProductsTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $archiveProducts = DB::table('api_products')
            ->select('id')
            ->where('status','a')
            ->get();
        foreach($archiveProducts->chunk(100) as $rows){
            foreach($rows as $product){
                // start prices table
                foreach(DB::table('api_prices')->where('product_id',$product->id)->get() as $price){
                    DB::table('api_violations')->where('price_id',$price->id)->delete();
                    DB::table('api_user_reports')->where('price_id',$price->id)->delete();
                }
                DB::table('api_prices')->where('product_id',$product->id)->delete();
                // end prices table

                DB::table('api_prices_snapshots')->where('product_id',$product->id)->delete();

                // start ads table
                foreach(DB::table('api_ads')->where('product_id',$product->id)->get() as $item){
                    DB::table('api_ad_tag')->where('ad_id',$item->id)->delete();
                    DB::table('api_ad_cfield')->where('ad_id',$item->id)->delete();
                    DB::table('api_transactions')->where('ad_id',$item->id)->delete();
                }
                DB::table('api_ads')->where('product_id',$product->id)->delete();
                // end ads table

                // start behaviors table
                foreach (DB::table('api_behaviors')->where('product_id',$product->id)->get() as $item){
                    DB::table('api_behavior_search')->where('product_id',$item->id)->delete();
                }
                DB::table('api_behaviors')->where('product_id',$product->id)->delete();
                // end behaviors table

                DB::table('api_faqs')->where('product_id',$product->id)->delete();
                DB::table('api_sellers_products')->where('product_id',$product->id)->delete();
                DB::table('api_favorites')->where('product_id',$product->id)->delete();
                DB::table('api_products_backup-description-2022-09-24')->where('product_id',$product->id)->delete();
                DB::table('api_temp_mobiles_ex')->where('product_id',$product->id)->delete();
                DB::table('api_temp_intelcpus_ex')->where('product_id',$product->id)->delete();
                DB::table('api_temp_lenses_ex')->where('product_id',$product->id)->delete();
                DB::table('api_temp_cameras_ex')->where('product_id',$product->id)->delete();
                DB::table('api_temp_amdcpus_ex')->where('product_id',$product->id)->delete();
                DB::table('api_pros_and_cons')->where('product_id',$product->id)->delete();

                // start sb_products table
                foreach(DB::table('api_sb_products')
                        ->select('product_id','id')
                        ->where('product_id',$product->id)
                        ->get() as $sbProduct){
                    DB::table('api_sb_category_product')
                        ->where('sb_product_id',$sbProduct->id)->delete();
                    DB::table('api_sb_reject_causes')
                        ->where('sb_product_id',$sbProduct->id)->delete();
                }
                DB::table('api_sb_products')->where('product_id',$product->id)->delete();
                // end sb_products table

                DB::table('api_product_descriptions')->where('product_id',$product->id)->delete();

                // start cfield_product table
                foreach(DB::table('api_cfield_product')
                            ->where('product_id',$product->id)
                        ->get() as $item){
                    DB::table('api_c_field_value_c_field_product')
                        ->where('c_field_product_id',$item->id)->delete();
                }
                DB::table('api_cfield_product')
                    ->where('product_id',$product->id)
                    ->delete();
                // end cfield_product table

                DB::table('api_user_actions')
                    ->where('actionable_type','product')
                    ->where('actionable_id',$product->id)
                    ->delete();
                DB::table('api_files')
                    ->where('fileable_type','product')
                    ->where('fileable_id',$product->id)
                    ->delete();
                DB::table('api_products')->where('id',$product->id)->delete();
            }
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {

    }
}
