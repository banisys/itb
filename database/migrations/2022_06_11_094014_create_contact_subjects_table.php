<?php

use Carbon\Carbon;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateContactSubjectsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('api_contact_subjects', function (Blueprint $table) {
            $table->increments('id');
            $table->string('title');
            $table->boolean('status')->default(false);
            $table->timestamps();
        });
        $this->populate();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('api_contact_subjects');
    }

    /**
     * @return void
     */
    protected function populate(): void
    {
        $now = Carbon::now();
        // Insert some stuff
        DB::table('api_contact_subjects')->insert([
            [
                'id' => 1,
                'title' => 'ربات سایت خوان',
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 2,
                'title' => 'پیگیری مشکل سایت',
                'status' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}
