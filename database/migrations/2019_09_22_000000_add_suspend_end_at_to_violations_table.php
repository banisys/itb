<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddSuspendEndAtToViolationsTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('api_violations', function (Blueprint $table) {
            $table->dateTime('suspend_end_at')->nullable();
            $table->string('cause', 10)->nullable(); // fake, stoke, different

            $table->index('cause');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('api_violations', function (Blueprint $table) {
            $table->dropColumn('suspend_end_at');
            $table->dropColumn('cause');
        });
    }

}
