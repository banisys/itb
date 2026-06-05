<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/**
 * hadi
 * March 16, 2024
 * 17:17
 */
class TestController extends Controller
{

    /**
     * @param Request $request
     *
     * hadi
     * March 16, 2024
     * 17:17
     */
    public function index(Request $request): void
    {
        Log::info('page-speed-test: TestController@index' . (microtime(true) - LARAVEL_START));
    }

}
