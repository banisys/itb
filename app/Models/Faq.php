<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Faq extends Model
{

    protected $table = 'api_faqs';
    protected $fillable = ['product_id', 'answer', 'question', 'category_id'];

    public function scopeFilter($query)
    {
        $queryString = request('query');
        if (isset($queryString) && trim($queryString) != '') {
            $query->where(function ($q) use ($queryString) {
                $q->where('question', 'like', '%' . $queryString . '%')
                    ->orWhere('answer', 'like', '%' . $queryString . '%');
            });
        }
        $productId = request('product_id');
        if (isset($productId) && trim($productId) != ''){
            $query->where('product_id', $productId);
        }


        $categoryId = request('category_id');
        if (isset($categoryId) && trim($categoryId) != ''){
            $query->where('category_id', $categoryId);
        }

    }
    public function scopeSort($query)
    {
        $sort = request('sort_field');

        $direction = request('sort_direction') ?? 'desc';
        if(isset($sort) && trim($sort) != ''){
            if (in_array($sort,['id','status','created_by','created_at','name','clicks','comments_count'])){
                $query->orderBy($sort,$direction);

            }
        }
    }
        /**
     * @return BelongsTo
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * @param $value
     * @return void
     */
    public function setAnswerAttribute($value): void
    {
        $this->attributes['answer'] = str_replace("\n", '<br />', $value);
    }

    /**
     * @return void
     */
    public function correctAnswer(): void
    {
        $this->attributes['answer'] = str_replace('<br />', "\n", $this->attributes['answer']);
    }
}
