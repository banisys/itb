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
        Schema::create('api_discount_logs', function (Blueprint $table) {
            $table->id();
            $table->string('code',20);
            $table->unsignedInteger('discount_code_id')->nullable();
            $table->foreign('discount_code_id')->references('id')->on('api_discount_codes')->onDelete('set null');
            $table->unsignedInteger('user_id')->nullable();
            $table->foreign('user_id')->references('id')->on('api_users')->onDelete('cascade');
            $table->boolean('used')->default(false);
            $table->timestamps();

            $table->engine = "InnoDB";
            // index
            $table->index('code');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('api_discount_logs');
    }
};
