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
        Schema::table('api_bots', function (Blueprint $table) {
            $table->unsignedTinyInteger('fake_bot')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('api_bots', function (Blueprint $table) {
            $table->dropColumn('fake_bot');
        });
    }

};
