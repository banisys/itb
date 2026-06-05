<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::connection('mysql_log')->create('prices_snapshots', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('product_id')->index();
            $table->integer('max');
            $table->integer('min');
            $table->integer('avg');
            $table->date('date')->index();

            $table->timestamps();

            $table->foreign('product_id')->references('id')->on('api_products');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('mysql_log')->table('prices_snapshots', function (Blueprint $table) {
            $table->dropIfExists();
        });
    }

};
