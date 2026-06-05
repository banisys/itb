<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use App\Models\SmsLog;

return new class extends Migration {

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::connection('mysql')->hasTable('api_sms_logs')) {
            return;
        }
        Schema::connection('mysql_log')->create('sms_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('user_id');
            $table->string('mobile', 15)->nullable();
            $table->string('template', 20)->nullable();
            $table->text('tokens')->nullable();
            $table->boolean('status')->default(false);
            $table->text('response')->nullable();
            $table->timestamps();
        });

        DB::table('api_sms_logs')->orderBy('id', 'asc')->chunk(1000, function ($chunk) {
            foreach ($chunk as $row) {
                SmsLog::create([
                    'user_id' => $row->user_id,
                    'mobile' => $row->mobile,
                    'template' => $row->template,
                    'tokens' => ['token' => $row->tokens],
                    'status' => $row->status,
                    'response' => $row->response,
                    'created_at' => $row->created_at,
                    'updated_at' => $row->updated_at,
                ]);
            }
        });

        Schema::table('api_sms_logs', function (Blueprint $table) {
            $table->dropIfExists();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
//        Schema::connection('mysql_log')->table('sms_logs', function (Blueprint $table) {
//            $table->dropIfExists();
//        });
    }

};
