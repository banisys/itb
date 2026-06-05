<?php

namespace App\Models;

use App\Helpers\Helper;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class ProductDescription
 * @package App
 */
class ProductDescription extends Model
{

    protected $table = 'api_product_descriptions';
    protected $fillable = ['product_id', 'description', 'pics_description',];

    public function scopeFilter($query)
    {
        $id = request('id');
        if (isset($id) && trim($id) != '' && $id != 'all'){
            $query->where('id',$id);
        }
        $notId = request('notId');
        if (isset($notId) && trim($notId) != '' && $notId != 'all'){
            $query->where('id','!=',$notId);
        }
    }

    /**
     * @return BelongsTo
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    /**
     * @param $val
     */
    public function setDescriptionAttribute($val)
    {
        $this->attributes['description'] = Helper::correctResponsiveImages($val, File::$sizes['content']);
    }


    /**
     * @param $val
     */
    public function setPicsDescriptionAttribute($val)
    {
        $this->attributes['pics_description'] = Helper::correctResponsiveImages($val, File::$sizes['content']);
    }

    /**
     * @return string
     */
    public function makeDescriptionAmp(): string
    {
        if (!isset($this->attributes['description'])) {
            return '';
        }

        if (!isset($this->attributes['description_amp'])) {
            $this->attributes['description_amp'] = Helper::correctAmpLinks($this->attributes['description']);
            $this->attributes['description_amp'] = Helper::correctAmpImages($this->attributes['description']);
        }

        return $this->attributes['description_amp'];
    }

    /**
     * @param $query
     * @param $q
     * @return mixed
     * October 30, 2023
     */
    public function scopeSearch($query, $q): mixed
    {
        if (null !== $q && 0 !== stripos($q, 'id:')) {
            $query->where('description', 'like', '%' . $q . '%');
        }

        return $query;
    }

}
