<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAdCfieldTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_ad_cfield', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedInteger('cfield_id');
            $table->unsignedBigInteger('ad_id');
            $table->string('value');

            $table->foreign('cfield_id')->references('id')->on('api_cfields');
            $table->foreign('ad_id')->references('id')->on('api_ads')->onDelete('cascade');
            $table->unique(['cfield_id', 'ad_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('api_ad_cfield');
    }
}
