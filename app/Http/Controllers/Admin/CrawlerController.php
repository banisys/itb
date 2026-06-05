<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\AdminController;
use App\Models\Crawler\CrawlerBot;
use App\Models\Crawler\CrawlerCategory;
use App\Models\SbBot;
use App\Models\User;

class CrawlerController extends AdminController
{
    public function bots()
    {
        return view(
            'admin.crawler.bots',
            [
                'user' => auth()->user()->load(['role'])
            ]
        );
    }

    public function categories(SbBot $bot)
    {
        $this->authorize('_list', CrawlerCategory::class);

        return view(
            'admin.crawler.categories',
            [
                'user' => auth()->user()->load(['role']),
                'bot' => $bot->load(['user.seller'])
            ]
        );
    }

    public function products(CrawlerBot $bot)
    {

        $contentCreator = User::whereHas('role', function ($q) {
            $q->where('name', 'اپراتور دورکار');
        })->get();

        return view(
            'admin.crawler.products',
            [
                'user' => auth()->user()->load(['role']),
                'bot' => $bot->load(['seller']),
                'creators' => $contentCreator
            ]
        );
    }
}
