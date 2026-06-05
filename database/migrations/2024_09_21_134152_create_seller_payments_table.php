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
        Schema::create('api_seller_payments', function (Blueprint $table) {
            $table->increments('id');
            $table->bigInteger('amount')->default(0);
            $table->unsignedInteger('user_id');
            $table->foreign('user_id')->references('id')->on('api_users')->onDelete('cascade');
            $table->unsignedInteger('invoice_id');
            $table->foreign('invoice_id')->references('id')->on('api_invoices')->onDelete('cascade');
            $table->unsignedInteger('seller_bank_id')->nullable();
            $table->foreign('seller_bank_id')->references('id')->on('api_seller_bank_services')->onDelete('set null');
            $table->string('method')->nullable();
            $table->string('terminal')->nullable();
            $table->string('batchnum')->nullable();
            $table->string('payer_name')->nullable();
            $table->string('pay_number')->nullable();
            $table->string('reference_number')->nullable();
            $table->dateTime('pay_date')->nullable();
            $table->text('description')->nullable();
            $table->string('status', 1)->default('p');

            $table->timestamps();

            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('api_seller_payments');
    }
};
