<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePaymentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_payments', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('user_id');
            $table->unsignedInteger('order_id');
            $table->unsignedInteger('bank_id')->nullable();
            $table->string('description')->nullable();
            $table->unsignedInteger('amount');
            $table->string('method', 10); // online, bank
            $table->string('batchnum', 40);
            $table->date('pay_date');
            $table->string('status', 1)->default('p'); // p: pending, a: approved, r: rejected
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('api_users');
            $table->foreign('order_id')->references('id')->on('api_orders');
            $table->foreign('bank_id')->references('id')->on('api_banks');


            // Index
            $table->index('amount');
            $table->index('method');
            $table->index('batchnum');
            $table->index('pay_date');
            $table->index('status');
            $table->index('created_at');
            $table->index('updated_at');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('api_payments');
    }
}
