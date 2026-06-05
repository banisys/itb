<?php

namespace App\Models;


class CreateProduct extends SellerProduct
{

    protected $fillable = ['status'];

    /**
     * @return null
     */
    public function getPageTitleAttribute()
    {
        if ($this->product) {
            return $this->product->page_title;
        }

        return null;
    }

    /**
     * @return null
     */
    public function getMetaKeywordsAttribute()
    {
        if ($this->product) {
            return $this->product->meta_keywords;
        }

        return null;
    }

    /**
     * @return null
     */
    public function getMetaDescriptionAttribute()
    {
        if ($this->product) {
            return $this->product->meta_description;
        }

        return null;
    }

}
