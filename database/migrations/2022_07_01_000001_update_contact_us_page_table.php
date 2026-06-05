<?php

use App\Models\Page;
use Illuminate\Database\Migrations\Migration;

class UpdateContactUsPageTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $contact_us_page = Page::where('route_uri','_21.aspx')->with('modules')->first();
        if ($contact_us_page){
            $contact_us_page->route_uri = 'contact-us';
            $contact_us_page->save();
            $faq_page = Page::create([
                'name' => 'پرسش و پاسخ متداول',
                'label' => 'پرسش و پاسخ متداول',
                'title' => 'پرسش و پاسخ متداول',
                'route_uri' => 'faqs',
                'route_name' => 'site-faqs',
                'type' => 'page',
                'page_title' => 'پرسش و پاسخ متداول',
                'meta_keywords' => 'پرسش و پاسخ متداول',
                'meta_description' => 'پرسش و پاسخ متداول',
                'css_class' => 'contact1',
                'status' => 'p',
                '_lft' => 30,
                '_rgt' => 31,
                'parent_id' => 1
            ]);
            foreach ($contact_us_page->modules as $module){
                $faq_page->modules()->attach($module->id);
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
        Page::where('route_uri','contact-us')->update(['route_uri' => '_21.aspx']);
        Page::where('route_uri','faqs')->delete();
    }
}
