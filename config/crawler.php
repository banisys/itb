<?php

return [
    'host' => env('CRAWLER_HOST', '192.168.1.28:8001'),
    'price_uri' => '/price',
    'product_uri' => '/product',
    'category_uri' => '/category',
    'scrap_categories_products_uri' => '/scrapy/categories/products',
    'scrapydo_categories_products_uri' => '/scrapydo/categories/products',
    'get_crawled_products_by_categories_uri' => '/crawled/category/products',
    'get_crawled_products_bot_uri' => '/request/products',
    'token' => 'wadwadacaqwq',
    'waited_min_for_crawl' => env('WAITED_MIN_FOR_CRAWL', 30)
];
