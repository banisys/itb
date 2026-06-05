<?php

namespace App\Interfaces\Repositories\Search;

interface SearchRepositoryInterface
{
    public function search(string $query);
    public function autocomplete(string $query);
}