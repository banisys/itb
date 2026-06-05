<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\SellerController;
use App\Lib\Traits\VerifyTrait;

/**
 * Class VerifyController
 * @package App\Http\Controllers\Seller
 */
class VerifyController extends SellerController
{

    use VerifyTrait;

    public function __construct()
    {
        parent::__construct();

        $this->middleware('throttle:10,1')->only('verify', 'sendCode');
    }

}
