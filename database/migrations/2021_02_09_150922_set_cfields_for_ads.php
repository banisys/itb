<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SetCfieldsForAds extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        DB::table('api_category_cfield')->update(['ad' => 0]);
        DB::table('api_category_cfield')
            ->where(function($query) {
                $query->where('category_id', 10)
                    ->whereIn('cfield_id', [30, 32, 40, 387]);
            })
            ->orWhere(function($query) {
                $query->where('category_id', 35)
                    ->whereIn('cfield_id', [82, 92, 405, 420]);
            })
            ->orWhere(function($query) {
                $query->where('category_id', 38)
                    ->whereIn('cfield_id', [138, 140]);
            })
            ->orWhere(function($query) {
                $query->where('category_id', 39)
                    ->whereIn('cfield_id', [140, 142, 143]);
            })
            ->orWhere(function($query) {
                $query->where('category_id', 40)
                    ->whereIn('cfield_id', [148, 149, 157, 160]);
            })
            ->orWhere(function($query) {
                $query->where('category_id', 46)
                    ->whereIn('cfield_id', [30, 31, 34, 33]);
            })
            ->orWhere(function($query) {
                $query->where('category_id', 59)
                    ->whereIn('cfield_id', [64, 68, 72, 76]);
            })
            ->orWhere(function($query) {
                $query->where('category_id', 64)
                    ->whereIn('cfield_id', [130, 133]);
            })
            ->orWhere(function($query) {
                $query->where('category_id', 66)
                    ->whereIn('cfield_id', [124, 126, 187, 192]);
            })
            ->orWhere(function($query) {
                $query->where('category_id', 67)
                    ->whereIn('cfield_id', [126, 187]);
            })
            ->orWhere(function($query) {
                $query->where('category_id', 71)
                    ->whereIn('cfield_id', [31, 33, 34, 181]);
            })
            ->orWhere(function($query) {
                $query->where('category_id', 73)
                    ->whereIn('cfield_id', [198, 199, 203]);
            })
            ->orWhere(function($query) {
                $query->where('category_id', 74)
                    ->whereIn('cfield_id', [205, 206]);
            })
            ->orWhere(function($query) {
                $query->where('category_id', 75)
                    ->whereIn('cfield_id', [198]);
            })
            ->orWhere(function($query) {
                $query->where('category_id', 85)
                    ->whereIn('cfield_id', [238, 330, 332, 334]);
            })
            ->orWhere(function($query) {
                $query->where('category_id', 182)
                    ->whereIn('cfield_id', [65, 84]);
            })
            ->orWhere(function($query) {
                $query->where('category_id', 234)
                    ->whereIn('cfield_id', [156, 269, 344]);
            })
            ->orWhere(function($query) {
                $query->where('category_id', 234)
                    ->whereIn('cfield_id', [156, 269, 344]);
            })
            ->orWhere(function($query) {
                $query->where('category_id', 283)
                    ->whereIn('cfield_id', [30, 248, 249, 251]);
            })
            ->orWhere(function($query) {
                $query->where('category_id', 338)
                    ->whereIn('cfield_id', [30, 31, 33, 34]);
            })
            ->orWhere(function($query) {
                $query->where('category_id', 371)
                    ->whereIn('cfield_id', [338]);
            })
            ->orWhere(function($query) {
                $query->where('category_id', 376)
                    ->whereIn('cfield_id', [254, 255]);
            })
            ->orWhere(function($query) {
                $query->where('category_id', 377)
                    ->whereIn('cfield_id', [99, 259, 267]);
            })
            ->orWhere(function($query) {
                $query->where('category_id', 378)
                    ->whereIn('cfield_id', [268, 269, 270]);
            })
            ->orWhere(function($query) {
                $query->where('category_id', 379)
                    ->whereIn('cfield_id', [65, 74, 278]);
            })
            ->orWhere(function($query) {
                $query->where('category_id', 379)
                    ->whereIn('cfield_id', [65, 74, 278]);
            })
            ->orWhere(function($query) {
                $query->where('category_id', 381)
                    ->whereIn('cfield_id', [295, 297, 299, 303]);
            })
            ->orWhere(function($query) {
                $query->where('category_id', 381)
                    ->whereIn('cfield_id', [295, 297, 299, 303]);
            })
            ->orWhere(function($query) {
                $query->where('category_id', 382)
                    ->whereIn('cfield_id', [309, 311, 312]);
            })
            ->orWhere(function($query) {
                $query->where('category_id', 386)
                    ->whereIn('cfield_id', [343, 338]);
            })
            ->orWhere(function($query) {
                $query->where('category_id', 387)
                    ->whereIn('cfield_id', [37, 156, 344, 345]);
            })
            ->orWhere(function($query) {
                $query->where('category_id', 389)
                    ->whereIn('cfield_id', [360, 362, 363, 364]);
            })
            ->orWhere(function($query) {
                $query->where('category_id', 390)
                    ->whereIn('cfield_id', [360, 362, 363]);
            })
            ->orWhere(function($query) {
                $query->where('category_id', 391)
                    ->whereIn('cfield_id', [37, 353, 355, 388]);
            })
            ->orWhere(function($query) {
                $query->where('category_id', 392)
                    ->whereIn('cfield_id', [374, 376, 377, 380]);
            })
            ->orWhere(function($query) {
                $query->where('category_id', 393)
                    ->whereIn('cfield_id', [360, 363, 383]);
            })
            ->orWhere(function($query) {
                $query->where('category_id', 401)
                    ->whereIn('cfield_id', [57, 76, 77, 389]);
            })
            ->orWhere(function($query) {
                $query->where('category_id', 402)
                    ->whereIn('cfield_id', [363, 392]);
            })
            ->orWhere(function($query) {
                $query->where('category_id', 403)
                    ->whereIn('cfield_id', [374, 375, 376, 377]);
            })
            ->orWhere(function($query) {
                $query->where('category_id', 404)
                    ->whereIn('cfield_id', [374, 375, 376, 377]);
            })
            ->update(['ad' => 1]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        DB::table('api_category_cfield')
            ->where(function($query) {
                $query->where('category_id', 10)
                    ->whereIn('cfield_id', [30, 32, 40, 387]);
            })
            ->orWhere(function($query) {
                $query->where('category_id', 35)
                    ->whereIn('cfield_id', [82, 92, 405, 420]);
            })
            ->orWhere(function($query) {
                $query->where('category_id', 38)
                    ->whereIn('cfield_id', [138, 140]);
            })
            ->orWhere(function($query) {
                $query->where('category_id', 39)
                    ->whereIn('cfield_id', [140, 142, 143]);
            })
            ->orWhere(function($query) {
                $query->where('category_id', 40)
                    ->whereIn('cfield_id', [148, 149, 157, 160]);
            })
            ->orWhere(function($query) {
                $query->where('category_id', 46)
                    ->whereIn('cfield_id', [30, 31, 34, 33]);
            })
            ->orWhere(function($query) {
                $query->where('category_id', 59)
                    ->whereIn('cfield_id', [64, 68, 72, 76]);
            })
            ->orWhere(function($query) {
                $query->where('category_id', 64)
                    ->whereIn('cfield_id', [130, 133]);
            })
            ->orWhere(function($query) {
                $query->where('category_id', 66)
                    ->whereIn('cfield_id', [124, 126, 187, 192]);
            })
            ->orWhere(function($query) {
                $query->where('category_id', 67)
                    ->whereIn('cfield_id', [126, 187]);
            })
            ->orWhere(function($query) {
                $query->where('category_id', 71)
                    ->whereIn('cfield_id', [31, 33, 34, 181]);
            })
            ->orWhere(function($query) {
                $query->where('category_id', 73)
                    ->whereIn('cfield_id', [198, 199, 203]);
            })
            ->orWhere(function($query) {
                $query->where('category_id', 74)
                    ->whereIn('cfield_id', [205, 206]);
            })
            ->orWhere(function($query) {
                $query->where('category_id', 75)
                    ->whereIn('cfield_id', [198]);
            })
            ->orWhere(function($query) {
                $query->where('category_id', 85)
                    ->whereIn('cfield_id', [238, 330, 332, 334]);
            })
            ->orWhere(function($query) {
                $query->where('category_id', 182)
                    ->whereIn('cfield_id', [65, 84]);
            })
            ->orWhere(function($query) {
                $query->where('category_id', 234)
                    ->whereIn('cfield_id', [156, 269, 344]);
            })
            ->orWhere(function($query) {
                $query->where('category_id', 234)
                    ->whereIn('cfield_id', [156, 269, 344]);
            })
            ->orWhere(function($query) {
                $query->where('category_id', 283)
                    ->whereIn('cfield_id', [30, 248, 249, 251]);
            })
            ->orWhere(function($query) {
                $query->where('category_id', 338)
                    ->whereIn('cfield_id', [30, 31, 33, 34]);
            })
            ->orWhere(function($query) {
                $query->where('category_id', 371)
                    ->whereIn('cfield_id', [338]);
            })
            ->orWhere(function($query) {
                $query->where('category_id', 376)
                    ->whereIn('cfield_id', [254, 255]);
            })
            ->orWhere(function($query) {
                $query->where('category_id', 377)
                    ->whereIn('cfield_id', [99, 259, 267]);
            })
            ->orWhere(function($query) {
                $query->where('category_id', 378)
                    ->whereIn('cfield_id', [268, 269, 270]);
            })
            ->orWhere(function($query) {
                $query->where('category_id', 379)
                    ->whereIn('cfield_id', [65, 74, 278]);
            })
            ->orWhere(function($query) {
                $query->where('category_id', 379)
                    ->whereIn('cfield_id', [65, 74, 278]);
            })
            ->orWhere(function($query) {
                $query->where('category_id', 381)
                    ->whereIn('cfield_id', [295, 297, 299, 303]);
            })
            ->orWhere(function($query) {
                $query->where('category_id', 381)
                    ->whereIn('cfield_id', [295, 297, 299, 303]);
            })
            ->orWhere(function($query) {
                $query->where('category_id', 382)
                    ->whereIn('cfield_id', [309, 311, 312]);
            })
            ->orWhere(function($query) {
                $query->where('category_id', 386)
                    ->whereIn('cfield_id', [343, 338]);
            })
            ->orWhere(function($query) {
                $query->where('category_id', 387)
                    ->whereIn('cfield_id', [37, 156, 344, 345]);
            })
            ->orWhere(function($query) {
                $query->where('category_id', 389)
                    ->whereIn('cfield_id', [360, 362, 363, 364]);
            })
            ->orWhere(function($query) {
                $query->where('category_id', 390)
                    ->whereIn('cfield_id', [360, 362, 363]);
            })
            ->orWhere(function($query) {
                $query->where('category_id', 391)
                    ->whereIn('cfield_id', [37, 353, 355, 388]);
            })
            ->orWhere(function($query) {
                $query->where('category_id', 392)
                    ->whereIn('cfield_id', [374, 376, 377, 380]);
            })
            ->orWhere(function($query) {
                $query->where('category_id', 393)
                    ->whereIn('cfield_id', [360, 363, 383]);
            })
            ->orWhere(function($query) {
                $query->where('category_id', 401)
                    ->whereIn('cfield_id', [57, 76, 77, 389]);
            })
            ->orWhere(function($query) {
                $query->where('category_id', 402)
                    ->whereIn('cfield_id', [363, 392]);
            })
            ->orWhere(function($query) {
                $query->where('category_id', 403)
                    ->whereIn('cfield_id', [374, 375, 376, 377]);
            })
            ->orWhere(function($query) {
                $query->where('category_id', 404)
                    ->whereIn('cfield_id', [374, 375, 376, 377]);
            })
            ->update(['ad' => 0]);
    }
}
