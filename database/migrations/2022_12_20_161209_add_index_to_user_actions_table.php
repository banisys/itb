<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIndexToUserActionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('api_user_actions', function (Blueprint $table) {
            $table->index('actionable_id','idx_actionable_id');
            $table->index('actionable_type','idx_actionable_type');
            $table->index('action','idx_action');
            $table->index('created_at','idx_created_at');
            $table->index(['created_at', 'actionable_id','user_id','actionable_type'],'multi_index');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('api_user_actions', function (Blueprint $table) {
            $table->dropIndex('multi_index');
            $table->dropIndex('idx_actionable_id');
            $table->dropIndex('idx_created_at');
            $table->dropIndex('idx_actionable_type');
            $table->dropIndex('idx_action');
        });
    }
}
