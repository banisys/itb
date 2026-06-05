<?php

use App\Models\Seller;
use App\Models\Enamad;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class ConvertEnamadsColumnToEnamadIdInSellersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('api_sellers', function (Blueprint $table) {
            $table->unsignedBigInteger('enamad_id')->nullable();
            $table->foreign('enamad_id')->references('id')->on('api_enamads');
        });

        $sellers = Seller::select(['id', 'enamad_link', 'website', 'enamad'])
            ->whereHas('user.activeMembershipService')
            ->where('status', 'a')
            ->where('enamad', '!=', 'n')
            ->whereNotNull('enamad_link')
            ->get();

        $upData = [
            'owner' => '',
            'approvedate' => '',
            'approvedate_gregorian' => '',
            'expdate' => '',
            'expdate_gregorian' => '',
            'address' => '',
            'telephone' => '',
            'geo_point' => '[]',
            'email' => '',
            'answer_time' => '',
            'extra' => '[]',
            'more_extra' => '[]',
            'api_data' => '[]',
            'status' => 'n',
        ];

        foreach ($sellers as $seller) {
            $upData['domain'] = $seller->website;
            $upData['enamad'] = $seller->enamad_link;
            $upData['status'] = $seller->enamad;
            $enamad = Enamad::create($upData);

            $seller->enamad_id = $enamad->id;
            $seller->save();
        }

        Schema::table('api_sellers', function (Blueprint $table) {
            $table->dropColumn(['enamad', 'enamad_date', 'enamad_link']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        DB::statement("SET foreign_key_checks=0");

        Schema::table('api_sellers', function (Blueprint $table) {
            $table->string('enamad_link', 255)->nullable();
            $table->string('enamad', 1)->default('n'); //h: has, d: doesn't have, e: expired
            $table->date('enamad_date')->nullable();

            $table->index('enamad_link');
            $table->index('enamad');
            $table->index('enamad_date');
        });

        $enamads = Enamad::with('seller')->get();
        foreach($enamads as $enamad) {
            $enamad->seller->website = $enamad->domain;
            $enamad->seller->enamad_link = $enamad->enamad;
            $enamad->seller->enamad = $enamad->status;
            $enamad->seller->enamad_id = null;

            $enamad->seller->save();

            $enamad->delete();
        }

        Schema::table('api_sellers', function (Blueprint $table) {
            $table->dropForeign(DB::getTablePrefix().'api_sellers_enamad_id_foreign');
            $table->dropColumn('enamad_id');
        });
        DB::statement("SET foreign_key_checks=1");
    }

}
