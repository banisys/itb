<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ProductTemp extends Model
{

    protected $table = 'api_products_temp';
    protected $fillable = ['name', 'title', 'description', 'status'];
    protected $appends = ['duplicates'];


    /**
     * @return Collection
     */
    public function getDuplicatesAttribute(): Collection
    {
        $name = $this->attributes['name'];

        $search = ['-', '_', '/'];
        $replace = ['', '', ''];

        $name = str_replace($search, $replace, $name);
        $name = strtolower($name);

        return Product::select('name', 'id')
            ->whereRaw('name', $name)
            ->get();
    }

}
