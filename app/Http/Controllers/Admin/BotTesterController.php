<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Lib\Crawler;
use Illuminate\Http\Request;

class BotTesterController extends Controller
{

    public function index(Request $request)
    {
        $data = $request->only('url', 'selector');

        $crawler = new Crawler();
        return $crawler->newTest([
            'url' => $data['url'],
            'selector' => $data['selector'],
        ]);
    }

}
