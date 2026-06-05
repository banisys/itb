<?php

namespace App\Services\Search;

use App\Helpers\Helper;
use App\Interfaces\Repositories\Search\SearchRepositoryInterface;

class SearchService
{
    public function __construct(private SearchRepositoryInterface $searchRepository)
    {
    }

    public function autocomplete(string $query)
    {
       return $this->searchRepository->autocomplete($query);
    }

}