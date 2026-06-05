<?php

namespace App\Providers;

use Illuminate\Support\Facades\App;
use Illuminate\Support\ServiceProvider;
use App\Repositories\Crawler\CrawlerCategoryRepository;
use App\Interfaces\Repositories\Crawler\CrawlerCategoryRepositoryInterface;

class CrawlerServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        App::bind(CrawlerCategoryRepositoryInterface::class, CrawlerCategoryRepository::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
