<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Cache;

class Moduleposition extends Module
{

    protected $table = 'api_modulepositions';
    protected $fillable = ['name', 'label', 'capacity'];
    public $timestamps = false;

    /**
     * @return HasMany
     */
    public function modules(): HasMany
    {
        return $this->hasMany(Module::class);
    }

    /**
     * @param string $type : all, banner, widget
     * @return mixed
     */
    public static function get(string $type = 'all'): mixed
    {
        $operator = 'like';
        $q = '%بنر%';
        switch ($type) {
            case 'banner':
                break;
            case 'widget':
                $operator = 'not like';
                break;
            default:
                $q = null;
        }

        return Cache::remember('modulepositions.' . $type, 900, function () use ($operator, $q) {

            return Moduleposition::select('id', 'name', 'label', 'capacity', 'code')
                ->where(function ($query) use ($operator, $q) {
                    if ($q !== null) {
                        $query->where('label', $operator, $q);
                    }
                })
                ->get();
        });
    }

}





