<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class CreatePricesSnapshotsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_prices_snapshots', function (Blueprint $table) {
            $table->unsignedInteger('product_id')->index();
            $table->integer('max');
            $table->integer('min');
            $table->date('date')->index();

            $table->timestamps();

            $table->foreign('product_id')->references('id')->on('api_products');
            $table->primary(['product_id', 'date']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('api_prices_snapshots');
    }

}
