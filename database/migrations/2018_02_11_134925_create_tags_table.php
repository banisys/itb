<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTagsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_tags', function (Blueprint $table) {
            $table->increments('id');
            $table->string('text');
            $table->string('status', 1)->default('u'); // p, u, a, t
            $table->timestamps();


            // Index
            $table->index('text');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('api_tags');
    }
}
