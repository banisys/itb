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
        Schema::rename('api_seller_category', 'api_category_seller');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::rename('api_category_seller', 'api_seller_category');
    }

};
