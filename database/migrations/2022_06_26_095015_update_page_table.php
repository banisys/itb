<?php

use App\Models\Page;
use Illuminate\Database\Migrations\Migration;

class UpdatePageTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Page::where('route_uri','_20.aspx')->update(['route_uri' => 'about']);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Page::where('route_uri','about')->update(['route_uri' => '_20.aspx']);
    }
}
