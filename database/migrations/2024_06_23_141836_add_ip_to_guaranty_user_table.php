<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('api_guaranty_user', function (Blueprint $table) {
//            $table->dropPrimary(['guaranty_id', 'user_id']);
            $table->string('ip', 15)->nullable();
            $table->unsignedInteger('user_id')->nullable()->change();
            $table->index('ip');
            $table->unique(['ip', 'guaranty_id']);
            $table->unique(['user_id', 'guaranty_id']);
        });
        DB::statement('ALTER TABLE `wp_api_guaranty_user` MODIFY `user_id` INTEGER UNSIGNED NULL;');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('api_guaranty_user', function (Blueprint $table) {
//            $table->primary(['guaranty_id', 'user_id']);
            $table->dropIndex(config()->get('database.connections.mysql.prefix').'api_guaranty_user_ip_guaranty_id_unique');
            $table->dropIndex(config()->get('database.connections.mysql.prefix').'api_guaranty_user_user_id_guaranty_id_unique');
            $table->dropColumn('ip');
        });
    }
};