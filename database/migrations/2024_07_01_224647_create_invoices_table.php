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
        Schema::create('api_invoices', function (Blueprint $table) {
            $table->increments('id');
            $table->string('code',10);
            $table->unsignedInteger('discount_code_id')->nullable();
            $table->foreign('discount_code_id')->references('id')->on('api_discount_codes')->onDelete('set null');
            $table->unsignedInteger('user_id');
            $table->foreign('user_id')->references('id')->on('api_users')->onDelete('cascade');
            $table->text('items')->nullable();
            $table->bigInteger('amount')->default(0);
            $table->bigInteger('tax_amount')->default(0);
            $table->bigInteger('discount_amount')->default(0);
            $table->bigInteger('final_amount')->default(0);
            $table->string('status')->default('p'); //p => pending, r => rejected, a => approved
            $table->timestamps();

            $table->engine = "InnoDB";
            // index
            $table->index('status');
            $table->index('code');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('api_invoices');
    }
};
