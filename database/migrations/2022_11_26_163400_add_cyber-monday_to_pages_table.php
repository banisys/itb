<?php

use App\Models\Page;
use Illuminate\Database\Migrations\Migration;

/**
 * Class addCyberMondayToPagesTable
 */
class addCyberMondayToPagesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Page::create([
            'name' => 'سایبر ماندی',
            'label' => 'سایبر ماندی 2022',
            'title' => 'سایبر ماندی 2022',
            'route_uri' => 'events/cyber-monday',
            'route_name' => 'site.cyber-monday',
            'type' => 'page',
            'page_title' => 'سایبر ماندی 2022',
            'meta_keywords' => 'cyber-monday',
            'meta_description' => 'cyber-monday',
            'css_class' => 'cyber-monday',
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
        Page::where('route_uri', 'events/cyber-monday')->delete();
    }
}
