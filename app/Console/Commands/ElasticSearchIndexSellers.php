<?php

namespace App\Console\Commands;

use App\Helpers\Helper;
use App\Models\Seller;
use App\Models\Stop_word;
use Illuminate\Console\Command;

/**
 * Class ElasticSearchIndexSellers
 * @package App\Console\Commands
 * November 13, 2023
 */
class ElasticSearchIndexSellers extends Command
{

    /**
     * @var string
     */
    protected $signature = 'z-elastic-search:index-sellers';

    /**
     * @var string
     */
    protected $description = 'Create sellers index into elastic search engine';

    /**
     * November 11, 2023
     */
    public function handle(): void
    {
        $start = microtime(true);

        $stop_words = Stop_word::all()->pluck('word')->toArray();
        $client = Helper::elastic();

        $params = ['index' => 'sellers'];
        if ($client->indices()->exists($params)->asBool()) {
            $client->indices()->delete($params);
        }
        $params = [
            'index' => 'sellers',
            'body' => [
                "mappings" => [
                    "properties" => [
                        "store_name" => [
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
                                "tokenizer" => "standard",
                                "filter" => [
                                    "my_stopwords",
                                    "my_persian_stemmer",
                                    "my_lowecase_filter"
                                ],
                                "char_filter" => [
                                    "arabic_to_persian_normalizer",
                                    "html_strip"
                                ]
                            ],
                        ],
                    ],
                ],
            ]
        ];

        $client->indices()->create($params);

        $count = 0;
        Seller::select(['id', 'user_id', 'store_name', 'store_name_official', 'manager_name', 'manager_national_code',
            'manager_email', 'website', 'tel', 'pre_tel', 'fax', 'pre_fax', 'address', 'telegram', 'linkedin',
            'instagram'])
            ->with([
                'user' => function ($query) {
                    $query->select(['id', 'name', 'email', 'mobile', 'national_code']);
                }
            ])
            ->chunk(100, function ($chunk) use ($client, &$count) {
                $params = [];

                foreach ($chunk as $seller) {
                    $params['body'][] = [
                        'index' => [
                            '_index' => 'sellers',
                            '_id' => $seller->id
                        ]
                    ];
                    $params['body'][] = [
                        'id' => $seller->id,
                        'store_name' => $seller->store_name,
                        'store_name_official' => $seller->store_name_official,
                        'manager_name' => $seller->manager_name,
                        'manager_email' => $seller->manager_email,
                        'website' => $seller->website,
                        'tel' => $seller->pre_tel . $seller->tel,
                        'fax' => $seller->pre_fax . $seller->fax,
                        'address' => $seller->address,
                        'telegram' => $seller->telegram,
                        'linkedin' => $seller->linkedin,
                        'instagram' => $seller->instagram,
                        'user_name' => $seller->user->name,
                        'user_email' => $seller->user->email,
                        'user_mobile' => $seller->user->mobile,
                    ];
                    $count++;
                }

                if (isset($params['body'])) {
                    $client->bulk($params);
                }
            });

        $end = microtime(true);

        $size = $client
            ->indices()
            ->diskUsage(['index' => 'sellers', 'run_expensive_tasks' => true])
            ->asArray()['sellers']['store_size'];

        $this->line($count . ' Items indexed in ' . ($end - $start) . ' seconds! size: '. $size);
    }

}
