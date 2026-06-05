<?php

namespace App\Repositories\Search;

use App\Helpers\Helper;
use App\Interfaces\Repositories\Search\SearchRepositoryInterface;
use App\Lib\Traits\SearchTrait;
use App\Models\Category;

class ElasticSearchRepository implements SearchRepositoryInterface
{
    use SearchTrait;

    public function __construct()
    {
        $this->elastic = Helper::elastic();
    }

    public function search(string $query)
    {
        // TODO: Implement search() method.
    }

    public function autocomplete(string $query)
    {
        $request = request();
        /*
        $autocompleteParams = $this->getAutoCompletionElasticParams($request);
        $autocompleteResults = $this->elastic->search($autocompleteParams);
        $suggestions = $autocompleteResults['suggest']['product-suggest'][0]['options'];
        $categories = collect($suggestions)->unique('_source.category_id')->take(3)->map(function ($option) {
            $categoryId = $option['_source']['category_id'];
            $category = Category::find($categoryId);
            return [
                'keyword' => $option['text'],
                'category' => [
                    'id' => $option['_source']['category_id'],
                    'parent_id' => $category->parent_id,
                    'name' => $option['_source']['category_name']
                ]
            ];

        });
        $suggestions = $autocompleteResults['suggest']['product-suggest'][0]['options'];
        $suggestions = collect($suggestions)->take(5)->map(function ($option) {
            return [
                'keyword' => $option['text']
            ];
        });
        if (empty($suggestions->count())) {
            $autocompleteParams = $this->getElasticParams($request);
            $autocompleteResults = $this->elastic->search($autocompleteParams);
            $suggestions_collection = collect($autocompleteResults['hits']['hits']);
            $suggestions = $suggestions_collection->unique('_source.name')->take(3)->map(function ($option) {
                return [
                    'keyword' => $option['_source']['name'],
                ];
            });
            if (empty($categories->count())) {
                $categories = $suggestions_collection->unique('_source.category_id')->take(3)->map(function ($hit) {
                    $categoryId = $hit['_source']['category_id'];
                    $category = Category::find($categoryId);
                    return [
                        'keyword' => $hit['_source']['name'],
                        'category' => [
                            'parent_id' => $category->parent_id,
                            'id' => $categoryId,
                            'name' => $hit['_source']['category_name'],
                        ],
                    ];
                });
            }
        }
        */
        $autocompleteParams = $this->getElasticParams($request);
        $autocompleteResults = $this->elastic->search($autocompleteParams);
        $suggestions_collection = collect($autocompleteResults['hits']['hits']);
        $suggestions = $suggestions_collection->unique('_source.name')->take(6)->map(function ($option) {
            return [
                'keyword' => $option['_source']['name'],
            ];
        });
        $categories = $suggestions_collection->unique('_source.category_id')->take(6)->map(function ($hit) {
            $categoryId = $hit['_source']['category_id'];
            $category = Category::find($categoryId);
            return [
                'keyword' => $hit['_source']['name'],
                'category' => [
                    'parent_id' => $category->parent_id,
                    'id' => $categoryId,
                    'name' => $hit['_source']['category_name'],
                ],
            ];
        });
        return response()->json([
            'status' => 200,
            'data' => [
                'categories' => $categories,
                'auto_complete' => $suggestions,

            ]
        ]);
    }

    private function getAutoCompletionElasticParams(mixed $request, $suggest = true)
    {
        $params = [
            'index' => 'products',
            'body' => []
        ];

        if ($request->q) {
            if ($suggest) {
                $params['body'] = [
                    'suggest' => [
                        'product-suggest' => [
                            'prefix' => $request->q,
                            'completion' => [
                                'field' => 'suggest',
                                'skip_duplicates' => true,
                                'size' => 10,
                                'analyzer' => 'autocomplete_analyzer',
                                'fuzzy' => [
                                    'fuzziness' => 'AUTO'
                                ]
                            ]
                        ]
                    ],
                ];


            }

            $params['body']['query'] = [
                "function_score" => [
                    "query" => [
                        'bool' => [
                            'must' => [
                                [
                                    'multi_match' => [
                                        'minimum_should_match' => '95%',
                                        'query' => $request->q,
                                        'fields' => ["name^2", "title^2", "meta_keywords",],
                                        'type' => match (count(explode(' ', preg_replace('/\s+/', ' ', $request->q)))) {
                                            1 => 'bool_prefix',
                                            2 => 'best_fields',
                                            default => 'cross_fields',
                                        },
                                        "auto_generate_synonyms_phrase_query" => false,
                                        "zero_terms_query" => "all",
                                        "analyzer" => "autocomplete_analyzer",
                                        "operator" => $request->sorting_side === 'panel_base' ? "or" : "and",
                                    ]
                                ]
                            ]
                        ]
                    ],
                    "field_value_factor" => [
                        "field" => "clicks",
                        "factor" => 0.01,
                        "modifier" => "none",
                        "missing" => 1
                    ],

                ]
            ];

        }

        return $params;
    }


}


