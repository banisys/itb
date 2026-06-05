<?php


use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;


/**
 * Class AddCmsToBotsTable
 */
class AddCmsToBotsTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('api_bots', function (Blueprint $table) {
            $table->string('cms', 20)->after('selector')->default('other'); // Ex. wordpress, other

            // index
            $table->index('cms');
        });

        // update existing records
        DB::table('api_bots')->where('selector', '#itbazar')->update(['cms' => 'wordpress']);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('api_bots', function (Blueprint $table) {
            $table->dropColumn('cms');
        });
    }
}
