<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateApiTransactionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_transactions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->boolean('verified')->default(0);
            $table->string('bank')->nullable();
            $table->integer('bank_status')->nullable();
            $table->string('bank_message')->nullable();
            $table->unsignedInteger('user_id');
            $table->unsignedBigInteger('ad_id')->nullable();
            $table->unsignedInteger('order_id')->nullable();
            // ... other X_id will be added here if needed.
            $table->string('transaction_reference_id')->nullable();
            $table->string('trace_number')->nullable();
            $table->string('reference_number')->nullable();
            $table->bigInteger('cost');
            $table->bigInteger('cost_paid')->default(0);
            $table->text('description')->nullable();
            $table->timestamp('requested_at')->nullable(); // created_at
            $table->timestamp('paid_at')->nullable(); // updated_at

            $table->foreign('user_id')->references('id')->on('api_users');
            $table->foreign('ad_id')->references('id')->on('api_ads');
            $table->foreign('order_id')->references('id')->on('api_orders');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('api_transactions');
    }
}
