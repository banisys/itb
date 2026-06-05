<?php

use App\Models\Page;
use Illuminate\Database\Migrations\Migration;

class addBalckFridayToPagesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Page::create([
            'name' => 'black-friday',
            'label' => 'black-friday',
            'title' => 'black-friday',
            'route_uri' => 'events/black-friday',
            'route_name' => 'site.black-friday',
            'type' => 'page',
            'page_title' => 'black-friday',
            'meta_keywords' => 'black-friday',
            'meta_description' => 'black-friday',
            'css_class' => 'black-friday',
            'status' => 'p',
            'parent_id' => 1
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
        Page::where('route_uri', 'events/black-friday')->delete();
    }
}
