<?php

use App\Models\ProductAccessing;
use App\Models\Setting;
use Carbon\Carbon;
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
        Schema::connection('mysql_log')->create('product_accessing', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('product_id');
            $table->unsignedInteger('user_id');
            $table->dateTime('created_at');
        });

        $days = (int) Setting::get('product_updated_delay_days', 10);
        $date = Carbon::now()->subDays($days)->format('Y-m-d H:i:s');
        $products = DB::table('api_products')->where('created_at', '>=', $date)->get();

        foreach ($products as $product) {
            ProductAccessing::create([
                'product_id' => $product->id,
                'user_id' => $product->created_by,
                'created_at' => $product->created_at,
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('mysql_log')->table('product_accessing', function (Blueprint $table) {
            $table->dropIfExists();
        });
    }

};
