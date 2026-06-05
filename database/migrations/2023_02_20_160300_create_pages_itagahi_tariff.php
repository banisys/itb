<?php

use Illuminate\Database\Migrations\Migration;
use App\Models\Page;

/**
 * Class CreatePagesItagahiTariff
 */
class CreatePagesItagahiTariff extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Page::create([
            'name' => 'تعرفه',
            'label' => 'تعرفه',
            'title' => 'تعرفه',
            'route_uri' => 'tariff',
            'route_name' => 'site.tariff',
            'type' => 'page',
            'page_title' => 'تعرفه',
            'meta_keywords' => 'تعرفه',
            'meta_description' => 'تعرفه',
            'description' => '...',
            'css_class' => 'tariff',
            'status' => 'p',
            'parent_id' => 1,
        ]);

        Page::create([
            'name' => 'آی تی آگهی',
            'label' => 'آی تی آگهی',
            'title' => 'آی تی آگهی',
            'route_uri' => 'itagahi',
            'route_name' => 'site.itagahi',
            'type' => 'page',
            'page_title' => 'آی تی آگهی',
            'meta_keywords' => 'آی تی آگهی',
            'meta_description' => 'آی تی آگهی',
            'description' => '...',
            'css_class' => 'itagahi',
            'status' => 'p',
            'parent_id' => 1,
        ]);

        Page::fixTree();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Page::whereIn('route_uri', ['tariff', 'itagahi'])->delete();
    }

}
