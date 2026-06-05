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
        Schema::create('api_python_bot_reject_histories', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('reject_cause_id')->nullable();
            $table->foreign('reject_cause_id')->references('id')->on('api_python_bot_reject_causes')->onDelete('cascade');
            $table->unsignedInteger('python_product_id')->nullable();
            $table->foreign('python_product_id')->references('id')->on('api_python_bot_products')->onDelete('cascade');
            $table->unsignedInteger('user_id')->nullable();
            $table->foreign('user_id')->references('id')->on('api_users')->onDelete('cascade');
            $table->text('comment')->nullable();
            $table->timestamps();

            $table->engine = "MyISAM";
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('api_python_bot_reject_histories');
    }
};
