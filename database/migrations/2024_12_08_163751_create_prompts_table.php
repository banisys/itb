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
        Schema::create('api_product_prompts', function (Blueprint $table) {
            $table->id();
            $table->boolean('all_categories')->default(0);
            $table->string('section')->nullable();
            $table->text('text');
            $table->unsignedTinyInteger('ordering');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('api_product_prompts');
    }
};
