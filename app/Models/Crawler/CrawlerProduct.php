<?php

namespace App\Models\Crawler;

use App\Helpers\Helper;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CrawlerProduct extends Model
{
    use HasFactory;

    protected $table = 'api_crawler_products';
    protected $connection = 'mysql';
    protected $fillable = [
        'crawler_bot_id',
        'crawler_category_id',
        'product_id',
        'link',
        'title',
        'image',
        'stage',
        'status',
        'seller_requested_at',
        'approved_at',
        'creator_id',
    ];

    public function category()
    {
        return $this->belongsTo(CrawlerCategory::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
    
    public function creator()
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function getCreatedAtAttribute()
    {
        return Helper::toJalali($this->attributes['created_at']);
    }

    public function getSellerRequestedAtAttribute()
    {
        return Helper::toJalali($this->attributes['created_at']);
    }
}
