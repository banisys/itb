<?php

namespace App\Providers;

use App\Interfaces\Repositories\Search\SearchRepositoryInterface;
use App\Repositories\Search\ElasticSearchRepository;
use Illuminate\Support\Facades\App;
use Illuminate\Support\ServiceProvider;

class SearchServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        App::bind(SearchRepositoryInterface::class, ElasticSearchRepository::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
