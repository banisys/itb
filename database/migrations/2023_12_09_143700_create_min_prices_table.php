<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('api_min_prices', function (Blueprint $table) {
            $table->engine = "MyISAM";
            $table->id();
            $table->unsignedInteger('product_id');
            $table->unsignedInteger('category_id');
            $table->integer('sellers_count')->default(0);
            $table->unsignedInteger('min_price_id')->nullable();
            $table->bigInteger('min_price_amount_asc');
            $table->bigInteger('min_price_amount_desc');
            $table->dateTime('min_price_updated_at')->nullable();

            // index
            $table->index('product_id');
            $table->index('category_id');
            $table->index('sellers_count');
            $table->index('min_price_amount_asc');
            $table->index('min_price_amount_desc');
            $table->index('min_price_updated_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('api_min_prices');
    }
};
