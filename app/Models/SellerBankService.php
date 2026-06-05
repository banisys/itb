<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SellerBankService extends Model
{
    protected $table = 'api_seller_bank_services';

    protected $fillable = [
        'title','number','bank','name','status'
    ];
}
