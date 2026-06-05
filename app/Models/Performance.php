<?php

namespace App\Models;

use App\Helpers\Helper;
use Illuminate\Database\Eloquent\Model;

class Performance extends Model
{

    protected $table = 'api_performances';
    protected $fillable = ['expert_id', 'date', 'value'];

    public function getDateAttribute(): ?string
    {
        if (!isset($this->attributes['date'])) {
            return null;
        }

        return mb_substr(Helper::toJalali($this->attributes['date']), 0, 10);
    }

}
