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
        if (!Schema::connection('mysql')->hasTable('api_suggestion_mistake')) {
            return;
        }
        Schema::connection('mysql_log')->create('suggestion_mistake', function (Blueprint $table) {
            $table->bigInteger('suggestion_id')->unsigned()->nullable();
            $table->foreign('suggestion_id')->references('id')->on('api_searches')->onDelete('cascade')->onUpdate('cascade');
            $table->bigInteger('mistake_id')->unsigned()->nullable();
            $table->foreign('mistake_id')->references('id')->on('api_searches')->onDelete('cascade')->onUpdate('cascade');
            $table->engine = "MyISAM";
        });
        $log_db = \Illuminate\Support\Facades\Config::get('database.connections.mysql_log.database');
        $main_db = \Illuminate\Support\Facades\Config::get('database.connections.mysql.database');
        $main_db_prefix = \Illuminate\Support\Facades\Config::get('database.connections.mysql.prefix');
        DB::statement('INSERT' . ' INTO `' . $log_db . '`.`suggestion_mistake` (suggestion_id , mistake_id) ' .
            'SELECT' . ' suggestion_id, mistake_id FROM `' . $main_db . '`.`' . $main_db_prefix . 'api_suggestion_mistake`');
        Schema::connection('mysql')->dropIfExists('api_suggestion_mistake');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {

    }
};
