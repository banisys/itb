<?php

namespace App\Http\Controllers\Api\V1\Search;

use App\Http\Controllers\Controller;
use App\Services\Search\SearchService;

class SearchController extends Controller
{
    public function __construct(private SearchService $searchService)
    {
    }

    public function autocomplete()
    {
        $q= request()->input('q')??'';
        return $this->searchService->autocomplete($q);
    }

}
