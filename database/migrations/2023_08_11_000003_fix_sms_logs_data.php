<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use App\Models\SmsLog;

return new class extends Migration {

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        SmsLog::orderBy('id', 'asc')
            ->chunk(1000, function ($chunk) {
                foreach ($chunk as $row) {
                    if (!is_array($row->response)) {
                        if (!$row->response) {
                            $row->response = null;
                        }
                        $row->response = json_decode($row->response, true);
                        $row->timestamps = false;
                        $row->save();
                    }
                }
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {

    }

};
