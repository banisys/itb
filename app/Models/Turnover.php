<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Turnover extends Model
{

    protected $table = 'api_turnovers';
    protected $fillable = ['expert_id', 'year', 'month', 'target', 'turnover'];
    protected $appends = ['percent'];

    public function getPercentAttribute(): ?float
    {
        if (!isset($this->attributes['target']) || !isset($this->attributes['turnover'])) {
            return null;
        }

        if (!$this->attributes['target']) {
            return null;
        }

        return round(($this->attributes['turnover'] / $this->attributes['target']) * 100);
    }

}
