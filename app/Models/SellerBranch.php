<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SellerBranch extends Model
{
    protected $table = 'api_seller_branches';
    protected $fillable = ['id', 'title', 'parent_id', 'seller_id', 'lat', 'lon', 'zoom', 'status','checked_at'];

    public function document()
    {
        //return $this->documents()->latest()->first();
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class, 'seller_branch_id', 'id');
    }

    public function logs(): HasMany
    {
        return $this->hasMany(SellerBranchLog::class, 'seller_branch_id', 'id');
    }
}
