<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Class AddCleanUpToBotsTable
 */
class AddCleanUpToBotsTable extends Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('api_bots', function (Blueprint $table) {
            $table->boolean('clean_up')->default(true);
        });

        $datas = [
            ['id' => 11, 'selector' => '.product-info-box .woocommerce-Price-amount bdi'],
            ['id' => 726, 'selector' => '.product-price-container  .product-price span'],
            ['id' => 549, 'selector' => '.product-price span'],
            ['id' => 217, 'selector' => 'section .woocommerce-Price-amount bdi'],
            ['id' => 704, 'selector' => '.product-price-raw'],
            ['id' => 369, 'selector' => '.price-item .price'],
            ['id' => 602, 'selector' => '.current-price .price'],
            ['id' => 18, 'selector' => '.col-md-7 .product-price .product-price'],
            ['id' => 220, 'selector' => '.finalprice span 0'],
            ['id' => 23, 'selector' => '.product-price span'],
            ['id' => 658, 'selector' => '.c-product__seller-price-real .js-price-value'],
            ['id' => 123, 'selector' => '.product-price span'],
            ['id' => 408, 'selector' => '.km-product-prices .km-base-product-price1 span 0'],
            ['id' => 43, 'selector' => '.product-price-wrap .product-price span'],
            ['id' => 404, 'selector' => '#lblCurrentPrice b'],
            ['id' => 152, 'selector' => '.km-product-prices .km-price .km-value 1'],
            ['id' => 557, 'selector' => '.pull-right.price-color'],
            ['id' => 69, 'selector' => '.mainPrice .sep-price'],
            ['id' => 802, 'selector' => '.product-price span'],
            ['id' => 492, 'selector' => '.kala_nerkh.col_k1 span'],
            ['id' => 623, 'selector' => '.image-box .w-100 .price'],
            ['id' => 608, 'selector' => '.ProductViewPriceClass .value'],
            ['id' => 670, 'selector' => '.product-price span'],
            ['id' => 711, 'selector' => '.product-info-buy .product-price span'],
            ['id' => 190, 'selector' => '.product-price-container .woocommerce-Price-amount'],
            ['id' => 806, 'selector' => '.Pric-co span'],
            ['id' => 709, 'selector' => '.current-price .price'],
            ['id' => 674, 'selector' => '.kala_nerkh span'],
            ['id' => 797, 'selector' => '.product-price .product-price'],
        ];

        foreach ($datas as $data) {
            $id = $data['id'];
            unset($data['id']);

            DB::table('api_bots')
                ->where('id', $id)
                ->update($data);
        }

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('api_bots', function (Blueprint $table) {
            $table->dropColumn('clean_up');
        });
    }

}


