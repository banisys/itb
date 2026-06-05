<?php

namespace App\Observers;

use Elastic\Elasticsearch\Client;

class ElasticsearchObserver
{
    private Client $elasticsearchClient;

    public function __construct(Client $elasticsearchClient)
    {
        $this->elasticsearchClient = $elasticsearchClient;
        // ...
    }

    /**
     * @param $model
     * @return void
     */
    public function saved($model): void
    {
        $model->elasticSearchIndex($this->elasticsearchClient);
    }

    /**
     * @param $model
     * @return void
     */
    public function deleted($model): void
    {
        $model->elasticSearchDelete($this->elasticsearchClient);
    }
}