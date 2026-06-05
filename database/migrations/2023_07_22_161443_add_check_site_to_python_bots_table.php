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
        Schema::table('api_python_bots', function (Blueprint $table) {
            $table->string('check_bot_status',1)->default('p'); // p => pending , r => rechecked , 'c' => 'checked'
            $table->tinyInteger('check_bot_count')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if(Schema::hasColumn('api_python_bots','check_bot_status')){
            Schema::table('api_python_bots', function (Blueprint $table)
            {
                $table->dropColumn('check_bot_status');
            });
        }

        if(Schema::hasColumn('api_python_bots','check_bot_count')){
            Schema::table('api_python_bots', function (Blueprint $table)
            {
                $table->dropColumn('check_bot_count');
            });
        }

    }
};
