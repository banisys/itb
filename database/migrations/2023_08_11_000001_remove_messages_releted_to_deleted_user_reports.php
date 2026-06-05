<?php

use Illuminate\Database\Migrations\Migration;
use App\Models\Message;

return new class extends Migration
{

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $messages = Message::where('subject', 'like', 'گزارش تخلف' . '%')
            ->where('user_receiver_id', '3')
            ->whereDoesntHave('userReport')->get();

        foreach ($messages as $message) {
            $message->delete();
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {

    }

};
