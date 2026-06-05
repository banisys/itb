<?php

namespace App\Console\Commands;

use App\Models\Category;
use App\Helpers\Helper;
use App\Lib\Traits\SearchTrait;
use App\Models\Product;
use App\Models\Stop_word;
use App\Models\Unit;
use Carbon\Carbon;
use Elastic\Elasticsearch\Client;
use Illuminate\Console\Command;
use JetBrains\PhpStorm\ArrayShape;

/**
 * Class UnifyElasticSearchEngine
 * @package App\Console\Commands
 */
class UnifyElasticSearchEngine extends Command
{

    use SearchTrait;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'unify:elastic-search-engine';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'unify elastic search engine with the database';
    protected int $indexed_count = 0;

    /**
     * @param $product
     * @return array
     */
    #[ArrayShape(['amount' => "mixed", 'sellers_count' => "mixed", 'existence' => "int"])] private function
    priceDetails($product): array
    {
        $prices = $product->pricesAll()->get();
        $unexpired_prices = $prices->where('updated_at', '>=', Carbon::now()->subDays(config('price.days_limit_for_unexpired_prices')));
        $min_price = $unexpired_prices->where('last_updated_by', 'BOT')->min('amount');
        if (!$min_price) {
            $min_price = $unexpired_prices->min('amount');
        }
        return [
            'amount' => $min_price,
            'sellers_count' => $prices->count(),
            'existence' => $min_price ? 1 : 0,
        ];
    }

    public function handle(): void
    {
        $stop_words = Stop_word::all()->pluck('word')->toArray();
        $units = Unit::with('unitGroup')->get();
        ini_set('memory_limit', '2048M');
        $client = Helper::elastic();
        $params = ['index' => 'products'];
        if ($client->indices()->exists($params)->asBool()) {
            $client->indices()->delete($params);
        }
        $params = [
            'index' => 'products',
            'body' => [
                "mappings" => [
                    "properties" => [
                        "suggest" => [
                            "type" => "completion",
                            "analyzer" => "autocomplete_analyzer",
                            "search_analyzer" => "autocomplete_search_analyzer",
                        ],
                        "meta_description" => [
                            "type" => "text",
                            "analyzer" => "my_custom_analyzer"
                        ],
                        "meta_keywords" => [
                            "type" => "text",
                            "analyzer" => "my_custom_analyzer"
                        ],
                        "name" => [
                            "type" => "text",
                            "analyzer" => "my_custom_analyzer"
                        ],
                        "page_title" => [
                            "type" => "text",
                            "analyzer" => "my_custom_analyzer"
                        ],
                        "title" => [
                            "type" => "text",
                            "analyzer" => "my_custom_analyzer"
                        ],
                        "attrs" => [
                            "properties" => [
                                "boolean" => [
                                    "type" => "nested"
                                ],
                                "numeric" => [
                                    "properties" => [
                                        "units" => [
                                            "type" => "nested"
                                        ],
                                        "indicators" => [
                                            "type" => "nested"
                                        ]
                                    ]
                                ],
                                "string" => [
                                    "type" => "nested"
                                ]
                            ]
                        ]
                    ],
                ],
                "settings" => [
                    "analysis" => [
                        "filter" => [
                            [
                                "type" => "shingle",
                                "max_shingle_size" => 3,
                            ],
                            "my_stopwords" => [
                                "type" => "stop",
                                "stopwords" => $stop_words
                            ],
                            "my_persian_stemmer" => [
                                "type" => "pattern_replace",
                                "pattern" => '"""(?<=\S{2,})({1,2}ی|ترین|تر|ان|ات|ها)((?=\s|$))"""',
                                "replacement" => ""
                            ],
                            "my_lowecase_filter" => [
                                "type" => "lowercase"
                            ],
                            /*
                            "autocomplete_edge_ngram_long" => [
                                "type" => "edge_ngram",
                                "min_gram" => 1,
                                "max_gram" => 25
                            ],
                            "autocomplete_edge_ngram" => [
                                "type" => "edge_ngram",
                                "min_gram" => 1,
                                "max_gram" => 5
                            ],
                            */
                            "word_delimiter_filter" => [
                                "type" => "word_delimiter",
                                "preserve_original" => true,
                                "split_on_case_change" => true,
                                "split_on_numerics" => true,
                                "generate_word_parts" => true,
                                "generate_number_parts" => true,
                            ]
                        ],
                        "char_filter" => [
                            "arabic_to_persian_normalizer" => [
                                "type" => "mapping",
                                "mappings" => [
                                    "ك => ک",
                                    "دِ => د",
                                    "بِ => ب",
                                    "زِ => ز",
                                    "ذِ => ذ",
                                    "شِ => ش",
                                    "سِ => س",
                                    "ى => ی",
                                    "ي => ی",
                                    "آ => ا",
                                    "٠ => 0",
                                    "١ => 1",
                                    "٢ => 2",
                                    "٣ => 3",
                                    "٤ => 4",
                                    "٥ => 5",
                                    "٦ => 6",
                                    "٧ => 7",
                                    "٨ => 8",
                                    "٩ => 9",
                                    " ۰ =>0",
                                    " ۱ =>1",
                                    " ۲ =>2",
                                    " ۳ =>3",
                                    " ۴ =>4",
                                    " ۵ =>5",
                                    " ۶ =>6",
                                    " ۷ =>7",
                                    " ۸ =>8",
                                    " ۹ =>9"
                                ]
                            ],
                        ],
                        "analyzer" => [
                            "my_custom_analyzer" => [
                                "tokenizer" => "whitespace",
                                "filter" => [
                                    "my_stopwords",
                                    "my_persian_stemmer",
                                    "my_lowecase_filter",
                                    "word_delimiter_filter"
                                ],
                                "char_filter" => [
                                    "arabic_to_persian_normalizer",
                                    "html_strip"
                                ]
                            ],
                            "autocomplete_analyzer" => [
                                "tokenizer" => "whitespace",
                                "filter" => [
                                    //"autocomplete_edge_ngram",
                                    "my_stopwords",
                                    "my_persian_stemmer",
                                    "my_lowecase_filter",
                                    "word_delimiter_filter"
                                ]
                            ],
                            "autocomplete_search_analyzer" => [
                                "tokenizer" => "standard",
                                "filter" => [
                                    "my_stopwords",
                                    "my_persian_stemmer",
                                    "my_lowecase_filter",
                                    "word_delimiter_filter"
                                ]
                            ],
                        ],
                    ],
                ],
            ]
        ];
        $client->indices()->create($params);
        $count = Category::count();
        $bar = $this->output->createProgressBar($count);
        $bar->setMaxSteps($count);
        $bar->setFormat(' %current%/%max% [%bar%] %percent:3s%% %elapsed:s%');
        Category::
        whereNotNull('parent_id')->
        orderBy('id')->
        where('status', 'p')->
        chunk(1, function ($categories) use ($bar, $client, $units) {
            $category = $categories[0];
            $bar->advance();
            Product::
            where('category_id', $category->id)->
            groupBy(['api_products.id'])->
            selectRaw('wp_api_products.id,' . 'wp_api_products.robots,' . 'wp_api_products.part_number,'. 'wp_api_products.created_by,' . 'wp_api_products.clicks_per_date,' . 'wp_api_products.name,' . 'wp_api_products.category_id,' . 'wp_api_products.brand_id,' . 'wp_api_products.title,' . 'wp_api_products.page_title,' . 'wp_api_products.meta_keywords,' . 'wp_api_products.meta_description,' . 'wp_api_products.status')->
            groupBy(['api_products.id'])->
            orderBy('api_products.id', 'desc')->
            chunk(1000, function ($products) use ($client, $units, $category) {
                $params = [];
                foreach ($products as $product) {
                    $price_details = $this->priceDetails($product);
                    $user_ids = [];
                    if ($product['user_ids']) {
                        $user_ids = array_unique(explode(',', $products[0]->user_ids));
                    }
                    $params['body'][] = [
                        'index' => [
                            '_index' => 'products',
                            '_id' => $product->id
                        ]
                    ];

                    $suggest_input = [
                        $category->name,
                        $product->name,
                        $product->title
                    ];

                    $suggest_input = array_merge($suggest_input, explode(',', $product->meta_keywords));
                    $params['body'][] = [
                        'id' => $product->id,
                        'robots' => $product->robots,
                        'part_number' => $product->part_number,
                        'created_by' => $product->created_by,
                        'clicks' => $product->clicks_per_date,
                        'status' => $product->status,
                        'category_id' => $product->category_id,
                        'category_name' => $category->name,
                        'suggest' => [
                            'input' => $suggest_input,
                            'weight' => $product->clicks_per_date
                        ],
                        'brand_id' => $product->brand_id,
                        'name' => $product->name,
                        'user_ids' => $user_ids,
                        'title' => $product->title,
                        'amount' => $price_details['amount'],
                        'sellers_count' => $price_details['sellers_count'],
                        'page_title' => $product->page_title,
                        'meta_keywords' => $product->meta_keywords,
                        'meta_description' => $product->meta_description,
                        'existence' => $price_details['existence'],
                        'attrs' => $product->elasticAttrs($units),
                    ];
                }
                if (isset($params['body'])) {
                    $this->indexed_count += count($params['body']) / 2;
                    echo('-' . $this->indexed_count);
                    $client->bulk($params);
                }
            });
        });
        $bar->finish();
        echo 'indexed count:' . $this->indexed_count;
    }
}
