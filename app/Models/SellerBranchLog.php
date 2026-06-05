<?php

namespace App\Models;

use App\Lib\Traits\ModelDateTrait;
use Illuminate\Database\Eloquent\Model;

class SellerBranchLog extends Model
{
    use ModelDateTrait;
    protected $table = 'api_seller_branch_logs';
    protected $fillable = ['id', 'title', 'lat', 'lon', 'zoom', 'status', 'seller_branch_id'];
}
