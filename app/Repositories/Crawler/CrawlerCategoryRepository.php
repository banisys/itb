<?php

namespace App\Repositories\Crawler;

use App\Interfaces\Repositories\Crawler\CrawlerCategoryRepositoryInterface;
use App\Models\Crawler\CrawlerCategory;
use App\Repositories\BaseRepository;

class CrawlerCategoryRepository extends BaseRepository implements CrawlerCategoryRepositoryInterface
{
    public function __construct()
    {
        parent::__construct(CrawlerCategory::class);
    }
}
