<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ProductVariable extends Model
{
    protected $table = 'api_product_variable';
    protected $fillable = ['product_id', 'pvg_id', 'value', 'color'];

    /**
     * @return HasOne
     */
    public function product(): HasOne
    {
        return $this->hasOne(Product::class,'id','product_id');
    }
}
