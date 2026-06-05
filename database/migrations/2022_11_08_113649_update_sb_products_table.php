<?php

use App\Models\SbProduct;
use Illuminate\Database\Migrations\Migration;

class UpdateSbProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        $sbProducts = SbProduct::select('id','categories')
            ->where('categories','like','%"[%')->get();
        foreach($sbProducts as $sbProduct){
            $sbProduct->categories = json_decode($sbProduct->categories);
            $sbProduct->custom_fields = json_decode($sbProduct->custom_fields);
            $sbProduct->attributes = json_decode($sbProduct->attributes);
            $sbProduct->variations = json_decode($sbProduct->variations);
            $sbProduct->images = json_decode($sbProduct->images);
            $sbProduct->save();
        }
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
