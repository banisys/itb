<?php

namespace App\Models;

class ProductBot extends Module
{

    protected $table = 'api_product_bots';
    protected $fillable = ['domain', 'name_selector', 'title_selector', 'cfield_selector', 'utf8'];

    /**
     * @param $value
     * @return void
     */
    public function setDomainAttribute($value): void
    {
        $search = ['http://', 'https://', 'www.'];
        $replace = ['', '', ''];
        $this->attributes['domain'] = str_replace($search, $replace, $value);
    }


}
