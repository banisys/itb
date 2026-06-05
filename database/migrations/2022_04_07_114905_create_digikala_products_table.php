<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDigikalaProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_digikala_products', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('digi_id');
            $table->string('title_fa');
            $table->string('title_en');
            $table->string('url');
            $table->jsonb('json_data');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('api_digikala_products');
    }
}
