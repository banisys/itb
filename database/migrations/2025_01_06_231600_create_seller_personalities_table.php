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
        Schema::create('api_seller_personalities', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('user_id');
            $table->foreign('user_id')->references('id')->on('api_users')->onDelete('cascade');
            $table->string('code_melli');
            $table->string('call_number');
            $table->text('address');
            $table->string('postal_code');
            $table->enum('type',['legal','real'])->default('real');
            $table->string('status')->default('p');
            $table->timestamps();

            $table->engine = 'InnoDB';

            $table->index(['type']);
            $table->index(['status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('api_seller_personalities');
    }
};
