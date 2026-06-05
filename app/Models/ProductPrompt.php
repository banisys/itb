<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductPrompt extends Model
{
    protected $table = 'api_product_prompts';
    protected $fillable = ['all_categories', 'section', 'text', 'ordering'];

    public function categories()
    {
        return $this->belongsToMany(Category::class, 'api_category_product_prompt');
    }
}
