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
        Schema::create('api_seller_service_items', function (Blueprint $table) {
            $table->increments('id');
            $table->string('card_background')->nullable();
            $table->string('card_border_color')->nullable();
            $table->string('card_button_color')->nullable();
            $table->string('title');
            $table->integer('days_count');
            $table->unsignedInteger('prices_count');
            $table->unsignedInteger('price')->nullable();
            $table->boolean('show_amount')->default(false);
            $table->string('status',1)->default('p'); // p => pending, a => approved, s => suspend
            $table->unsignedInteger('seller_service_id');
            $table->foreign('seller_service_id')->references('id')->on('api_seller_services')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('api_seller_service_items');
    }
};
