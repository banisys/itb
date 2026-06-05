<?php


use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;


/**
 * Class AddSlugToCategoriesTable
 */
class AddBadgesColumnsToSellersTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('api_sellers', function (Blueprint $table) {
            // n: null | p: pending | a: approved | r: rejected
            $table->string('agency', 1)->default('n');
            $table->string('national_card', 1)->default('n');
            $table->string('business_license', 1)->default('n');
            $table->string('address_document', 1)->default('n');

            $table->index('agency');
            $table->index('national_card');
            $table->index('business_license');
            $table->index('address_document');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('api_sellers', function (Blueprint $table) {
            $table->dropColumn('agency');
            $table->dropColumn('national_card');
            $table->dropColumn('business_license');
            $table->dropColumn('address_document');
        });
    }

}


