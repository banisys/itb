<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_orders', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('user_id');
            $table->string('order_num', 6);
            $table->unsignedInteger('product_orderable_id');
            $table->string('product_orderable_type'); // App\Membership, App\Banner
            $table->unsignedInteger('service_orderable_id')->nullable();
            $table->string('service_orderable_type'); // App\MembershipService, App\BannerService
            $table->unsignedInteger('amount');
            $table->string('description', '350')->nullable();
            $table->string('order_status', 10); // created, paid
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('api_users');


            // Index
            $table->index('order_num');
            $table->index('product_orderable_type');
            $table->index('service_orderable_type');
            $table->index('amount');
            $table->index('order_status');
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
        Schema::dropIfExists('api_orders');
    }
}
