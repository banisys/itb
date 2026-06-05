<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::connection('mysql')->hasTable('api_behavior_search')) {
            return;
        }
        Schema::connection('mysql_log')->create('behavior_search', function (Blueprint $table) {
            $table->engine = 'MyISAM';
            $table->bigInteger('search_id')->unsigned();
            $table->foreign('search_id')->references('id')->on('api_searches')->onDelete('cascade')->onUpdate('cascade');
            $table->bigInteger('behavior_id')->unsigned();
            $table->foreign('behavior_id')->references('id')->on('api_behaviors')->onDelete('cascade')->onUpdate('cascade');
        });
        $log_db = \Illuminate\Support\Facades\Config::get('database.connections.mysql_log.database');
        $main_db = \Illuminate\Support\Facades\Config::get('database.connections.mysql.database');
        $main_db_prefix = \Illuminate\Support\Facades\Config::get('database.connections.mysql.prefix');
        DB::statement('INSERT' . ' INTO `' . $log_db . '`.`behavior_search` (search_id, behavior_id) ' .
            'SELECT' . ' search_id, behavior_id FROM `' . $main_db . '`.`' . $main_db_prefix . 'api_behavior_search`');
        Schema::connection('mysql')->dropIfExists('api_behavior_search');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {

    }

};
