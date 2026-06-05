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
        if (!Schema::connection('mysql')->hasTable('api_searches')) {
            return;
        }
        Schema::connection('mysql_log')->create('searches', function (Blueprint $table) {
            $table->engine = 'MyISAM';
            $table->bigIncrements('id');
            $table->string('searched_string', 256);
            $table->string('available_columns', 256)->nullable();
            $table->boolean('accuracy')->default(0);
            $table->boolean('word_type')->default(1);
            $table->integer('repetitions_count')->unsigned()->default(0);
            $table->integer('multiple_repetitions_count')->unsigned()->default(0);
            $table->tinyInteger('characters_count')->unsigned()->default(0);
            $table->bigInteger('parent_id')->unsigned()->nullable();
            $table->foreign('parent_id')->references('id')->on('api_searches')->onDelete('cascade')->onUpdate('cascade');
            $table->timestamp('updated_at')->default(DB::raw('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'));
            $table->timestamp('created_at')->useCurrent();
            $table->index('accuracy');
            $table->index('word_type');
            $table->index('characters_count');
        });

        $log_db = \Illuminate\Support\Facades\Config::get('database.connections.mysql_log.database');
        $main_db = \Illuminate\Support\Facades\Config::get('database.connections.mysql.database');
        $main_db_prefix = \Illuminate\Support\Facades\Config::get('database.connections.mysql.prefix');
        DB::statement('INSERT' . ' INTO `' . $log_db . '`.`searches` ( searched_string,available_columns,accuracy,word_type,repetitions_count, ' .
            'multiple_repetitions_count,characters_count,parent_id,updated_at,created_at ) ' .
            'SELECT' . ' searched_string,available_columns,accuracy,word_type,repetitions_count, ' .
            'multiple_repetitions_count,characters_count,parent_id,updated_at,created_at FROM `' . $main_db . '`.`' . $main_db_prefix . 'api_searches`');
        Schema::connection('mysql')->dropIfExists('api_searches');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {

    }
};
