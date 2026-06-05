<?php

namespace App\Models;

use App\Helpers\Helper;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PythonBotRejectHistory extends Model
{
    protected $table = 'api_python_bot_reject_histories';
    protected $fillable = ['python_product_id', 'reject_cause_id', 'comment', 'user_id', 'old_status', 'new_status'];

    public function scopeFilter($query)
    {
        $queryString = request('query');
        if (isset($queryString) && trim($queryString) != '') {
            $query->where(function ($query) use ($queryString) {
                $query->where('comment', 'like', '%' . $queryString . '%')
                    ->orWhereHas('pythonProduct', function ($query) use ($queryString) {
                        $query->whereHas('product', function ($query) use ($queryString) {
                            $query->where('title', 'like', '%' . $queryString . '%')
                                ->orWhere('name', 'like', '%' . $queryString . '%');
                        });
                    })->orWhereHas('user', function ($query) use ($queryString) {
                        $query->where('name', 'like', '%' . $queryString . '%');
                    })->orWhereHas('rejectCause', function ($query) use ($queryString) {
                        $query->where('title', 'like', '%' . $queryString . '%');
                    });
            });
        }
    }

    public function scopeSort($query)
    {
        $sort = request('sort_field');
        $direction = request('sort_direction') ?? 'desc';
        if (in_array($sort, ['python_product_id', 'reject_cause_id', 'comment', 'user_id'])) {
            $query->orderBy($sort, $direction);
        }
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function pythonProduct(): BelongsTo
    {
        return $this->belongsTo(PythonBotProduct::class, 'python_product_id');
    }

    public function rejectCause(): BelongsTo
    {
        return $this->belongsTo(PythonBotRejectCause::class, 'reject_cause_id');
    }

    /**
     * @return string|null
     */
    public function getCreatedAtAttribute(): ?string
    {
        return Helper::toJalali($this->attributes['created_at']);
    }
}
