<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Lib\Traits\ActivationCodeTrait;

class AuthController extends Controller
{
    use ActivationCodeTrait;

    public function __construct()
    {
        $this->middleware('throttle:20,1')->only(['checkUser', 'resetPassword']);
    }
}
