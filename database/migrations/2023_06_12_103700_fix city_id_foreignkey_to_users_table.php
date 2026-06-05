<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('api_users')->where('city_id', '=', 0)->update(['city_id' => null]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {

    }

};
