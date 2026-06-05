<?php

use App\Models\Page;
use Illuminate\Database\Migrations\Migration;

class UpdatePageForCategoryModulesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        //  update category pages
        $category_page = Page::where('route_uri','sc_{category_id}.aspx')->with('modules')->first();
        $amp_category_page = Page::where('route_uri','amp/sc_{category_id}.aspx')->with('modules')->first();
        if ($amp_category_page && $category_page){
            foreach ($category_page->modules as $module){
                $amp_category_page->modules()->attach($module->id);
            }
        }


        //  update category-price-list pages
        $category_price_page = Page::where('route_uri','price-list_{category_id}_{category_alias}.aspx')->with('modules')->first();
        $amp_category_price_page = Page::where('route_uri','amp/price-list_{category_id}_{category_alias}.aspx')->with('modules')->first();
        if ($category_price_page && $amp_category_price_page){
            foreach ($category_price_page->modules as $module){
                $amp_category_price_page->modules()->attach($module->id);
            }
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        //  update category pages
        $amp_category_page = Page::where('route_uri','amp/sc_{category_id}.aspx')->with('modules')->first();
        if ($amp_category_page){
            foreach ($amp_category_page->modules as $module){
                $amp_category_page->modules()->detach($module->id);
            }
            $amp_category_page->delete();
        }
        //  update category-price-list pages
        $amp_category_price_page = Page::where('route_uri','amp/price-list_{category_id}_{category_alias}.aspx')->with('modules')->first();
        if ($amp_category_price_page){
            foreach ($amp_category_price_page->modules as $module){
                $amp_category_price_page->modules()->detach($module->id);
            }
            $amp_category_price_page->delete();
        }
    }
}
