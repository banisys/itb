<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('api_crawler_categories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('bot_id');
            $table->string('link');
            $table->string('title');
            $table->string('stage')->default('pending')->comment('pending, in_progress, finished, stopped');
            $table->string('status')->default('undecided')->comment('undecided, approved, reject');
            $table->tinyInteger('attempts')->default('0');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
//        Schema::table('api_crawler_categories', function (Blueprint $table) {
//            $table->dropIndex('idx_store_id_created_at');
//        });
        Schema::dropIfExists('api_crawler_categories');
    }
};
