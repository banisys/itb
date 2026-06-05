<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\UserController;
use App\Lib\Traits\VerifyTrait;

/**
 * Class VerifyController
 * @package App\Http\Controllers\User
 */
class VerifyController extends UserController
{

    use VerifyTrait;

    public function __construct()
    {
        parent::__construct();

        $this->middleware('throttle:10,1')->only('verify', 'sendCode');
    }

}
