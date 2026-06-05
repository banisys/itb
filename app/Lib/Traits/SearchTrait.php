<?php

namespace App\Lib\Traits;

use App\Models\Brand;
use App\Models\Category;
use App\Models\CfieldGCfield;
use App\Models\CFieldProduct;
use App\Helpers\Helper;
use App\Models\Product;
use App\Models\Search;
use App\Models\Unit;
use Carbon\Carbon;
use Elastic\Elasticsearch\Exception\AuthenticationException;
use Elastic\Elasticsearch\Exception\ClientResponseException;
use Elastic\Elasticsearch\Exception\ServerResponseException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;

/**
 * Trait SearchTrait
 * @package App\Lib\Traits
 */
trait SearchTrait
{

    /**
     * Get all subcategories ids from given subcategories
     * @param $subcategories
     * @param $subcategories_ids
     * @param $layer_count
     * @return mixed
     * return array
     */
    private function getRelatedIdsOne($subcategories, $subcategories_ids, $layer_count): mixed
    {
        $related_ids = $subcategories->pluck('id')->toArray();
        if ($related_ids != []) {
            $subcategories_ids = array_merge($subcategories_ids, $related_ids);
        }
        foreach ($subcategories as $key => $child) {
            if ($child->children->toArray() != []) {
                $layer_count++;
                $subcategories_ids = array_merge($subcategories_ids, $this->getRelatedIdsOne($child->children, $subcategories_ids, $layer_count));
            } else {
                if (count($subcategories) === $key + 1) {
                    return $subcategories_ids;
                }
            }
        }
        return $subcategories_ids;
    }

    /**
     * Get all subcategories ids from given category id
     * @param $category_id
     * @return array
     * return array
     */
    private function getSubcategoriesIds($category_id): array
    {
        if ($category_id) {
            $category = Category::find($category_id);
            $subcategories_ids = [$category->id];
            $subcategories_ids = $this->getRelatedIdsOne($category->children, $subcategories_ids, 0);
            return array_values(array_unique($subcategories_ids));
        }
        return [];
    }

    /**
     * Returns stored searched ids
     * @param $q
     * @return array
     * return array
     */
    private function getSearchedIds($q): array
    {
        $searched_string = $q;
        if ($searched_string) {
            $searched_attr = explode(" ", $searched_string);
            $searched_attr[] = $searched_string;
            $searched_attr = array_unique($searched_attr);
            $searchedIds = Search::whereIn('searched_string', $searched_attr)->pluck('id')->toArray();
        } else {
            $searchedIds = [];
        }
        return $searchedIds;
    }

    /**
     * @param $received_string
     * @param $word_type
     * @return array
     * Checks if a given string was saved, increases the number of repetitions count by one otherwise it first checks the accuracy of the given string and then builds it
     * If the string is correct, it will attach mistakes to it, otherwise suggestions
     */
    private function dataReview($received_string, $word_type): array
    {
        $prefix = Config::get('database.connections.mysql.prefix');
        $related_ids = [];
        $characters_count = mb_strlen($received_string, 'utf8');
        $available_row = Search::where('searched_string', $received_string)->first();
        /*******/
        $string_existence = false;
        $available_columns = null;
        $sql = "
            SELECT IF ( EXISTS ( SELECT `name` FROM `" . $prefix . "api_searchable_products` WHERE `name` LIKE ? ), 'name', '' ) AS 'name', 0 as 'value' UNION
            SELECT IF ( EXISTS ( SELECT `title` FROM `" . $prefix . "api_searchable_products` WHERE `title` LIKE ? ), 'title', '' ) AS 'name', 0 as 'value' UNION
            SELECT IF ( EXISTS ( SELECT `page_title` FROM `" . $prefix . "api_searchable_products` WHERE `page_title` LIKE ? ), 'page_title', '' ) AS 'name', 0 as 'value' UNION
            SELECT IF ( EXISTS ( SELECT `meta_keywords` FROM `" . $prefix . "api_searchable_products` WHERE `meta_keywords` LIKE ? ), 'meta_keywords', '' ) AS 'name', 0 as 'value' UNION
            SELECT IF ( EXISTS ( SELECT `meta_description` FROM `" . $prefix . "api_searchable_products` WHERE `meta_description` LIKE ? ), 'meta_description', '' ) AS 'name', 0 as 'value'
                 ";
        $fs = "SELECT * FROM (";
        $ts = ") AS t1 WHERE t1.name <> '';";
        $final_sql = $fs . $sql . $ts;
        $received_string = '%' . $received_string . '%';
        $results = DB::select($final_sql, [$received_string, $received_string, $received_string, $received_string, $received_string]);
        if (count($results)) {
            $string_existence = true;
            foreach ($results as $key => $result) {
                $results[$key] = $result->name;
            }
            $available_columns = implode(',', $results);
        }
        /*******/
        if ($available_row) {
            $available_row->update
            (
                [
                    'repetitions_count' => $available_row->repetitions_count += 1,
                    'available_columns' => $available_columns,
                    'accuracy' => $string_existence,
                ]
            );
            $related_ids[] = $available_row->id;
        } else {
            $searched = Search::create
            ([
                'characters_count' => $characters_count,
                'searched_string' => str_replace("%", "", $received_string),
                'available_columns' => $available_columns,
                'accuracy' => $string_existence,
                'word_type' => $word_type,
                'repetitions_count' => 1,
                'parent_id' => null,
            ]);
            $related_ids[] = $searched->id;
            if (!$string_existence) {
                //$suggestions = Search::where('accuracy', true)->where('characters_count','>=', $characters_count+1)->orWhere('characters_count','<=', $characters_count-1)->whereRaw("SOUNDEX(`searched_string`) SOUNDS LIKE SOUNDEX(" . "'" . $received_string . "'" . ")")->get();
                $suggestions = Search::where('accuracy', true)->where('characters_count', $characters_count)->whereRaw("SOUNDEX(`searched_string`) SOUNDS LIKE SOUNDEX(?)", $received_string)->get();
                $searched->suggestions()->syncWithoutDetaching($suggestions);
            } else {
                $mistakes = Search::where('accuracy', false)->where('characters_count', $characters_count)->whereRaw("SOUNDEX(`searched_string`) SOUNDS LIKE SOUNDEX(?)", $received_string)->get();
                $searched->mistakes()->syncWithoutDetaching($mistakes);
            }
        }
        return $related_ids;
    }


    /**
     * @param $query
     * @param $user_id
     * @return mixed
     */
    private function addPricesToQuery($query, $user_id = null): mixed
    {
        $related_table = $query->getQuery()->from;
        $date = now();
        $date->subDays(config('price.days_limit_for_valid_prices'))->format('Y-m-d H:i:s');
        $query->select
        ([
            $related_table . '.id',
            DB::raw('IF(MIN(wp_price_all.amount) IS NULL, 0, 1) AS p_exists'),
            DB::raw('IF(MIN(wp_price_bot.amount) IS NULL, MIN(wp_price_all.amount), MIN(wp_price_bot.amount)) AS amount'),
            DB::raw('COUNT(DISTINCT wp_price_all.id) AS sellers_count'),
            DB::raw('GROUP_CONCAT(wp_price_all.user_id separator ",") AS user_ids'),
        ])->
        leftJoin('api_prices AS price_bot', function ($join) use ($date, $related_table) {
            $join
                ->on('price_bot.product_id', '=', $related_table . '.id')
                ->where('price_bot.status', 'p')
                ->where('price_bot.updated_at', '>=', $date)
                ->where('price_bot.last_updated_by', 'BOT');
        })->
        leftJoin('api_prices AS price_all', function ($join) use ($date, $related_table) {
            $join
                ->on('price_all.product_id', '=', $related_table . '.id')
                ->where('price_all.status', '=', 'p')
                ->where('price_all.updated_at', '>=', $date);
        });
        return $query;
    }

    /**
     * @param $request
     * @param array $filters
     * @return array
     */
    private function getElasticParams($request, array $filters = []): array
    {
        $params = [
            'index' => 'products',
            'body' => []
        ];
        /*-----------------------query--------------------*/
        if ($request->q) {
            $params['body']['query'] = [
                "function_score" => [
                    "query" => [
                        'bool' => [
                            'must' => [
                                [
                                    'multi_match' => [
                                        'minimum_should_match' => '95%',
                                        'query' => $request->q,
                                        'fields' => ["name^3", "title^3", "page_title^2", "meta_keywords^2"],
                                        'type' => match (count(explode(' ', preg_replace('/\s+/', ' ', $request->q)))) {
                                            1 => 'bool_prefix',
                                            2 => 'best_fields',
                                            default => 'cross_fields',
                                        },
                                        "auto_generate_synonyms_phrase_query" => false,
                                        "zero_terms_query" => "all",
                                        "analyzer" => "my_custom_analyzer",
                                        "operator" => in_array($request->sorting_side, ['panel_base']) ? "or" : "and",//'admin_base',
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
                    ]
                ]
            ];
        }
        /*-----------------------robots--------------------*/
        if ($filters === [] || in_array('robots', $filters)) {
            if (!empty($request->robots)) {
                $params['body']['query']["function_score"]['query']['bool']['filter'][] = [
                    'term' => [
                        'robots.keyword' => $request->robots,
                    ]
                ];
            }
        }
        /*-----------------------part_number--------------------*/
        if ($filters === [] || in_array('part_number', $filters)) {
            if (!empty($request->part_number)) {
                $params['body']['query']["function_score"]['query']['bool']['filter'][] = [
                    'term' => [
                        'part_number.keyword' => $request->part_number,
                    ]
                ];
            }
        }
        /*-----------------------created_by--------------------*/
        if ($filters === [] || in_array('created_by', $filters)) {
            if (!empty($request->created_by)) {
                $params['body']['query']["function_score"]['query']['bool']['filter'][] = [
                    'term' => [
                        'created_by' => (int)$request->created_by,
                    ]
                ];
            }
        }
        /*-----------------------category--------------------*/
        if ($filters === [] || in_array('category', $filters)) {
            $request->category_id ? $category_id = $request->category_id : $category_id = $request->parent_category_id;
            $subcategories_ids = $this->getSubcategoriesIds($category_id);
            if (count($subcategories_ids)) {
                $params['body']['query']["function_score"]['query']['bool']['filter'][] = [
                    'terms' => [
                        'category_id' => $subcategories_ids,
                    ]
                ];
            }
        }
        /*------------------------brand---------------------*/
        if ($filters === [] || in_array('brand', $filters)) {
            if (!empty($request->brand_id)) {
                $params['body']['query']['function_score']['query']['bool']['filter'][] = [
                    'term' => [
                        'brand_id' => $request->brand_id,
                    ],
                ];
            }
            if (!empty($request->brand_ids) && is_array($request->brand_ids)) {
                $params['body']['query']['function_score']['query']['bool']['filter'][] = [
                    'terms' => [
                        'brand_id' => $request->brand_ids,
                    ],
                ];
            }
        }
        /*------------------------status---------------------*/
        if ($filters === [] || in_array('status', $filters)) {
            $status = $request->status;
            if ($status) {
                $params['body']['query']["function_score"]['query']['bool']['filter'][] = [
                    'term' => [
                        'status' => $status,
                    ]
                ];
            }
        }
        /*-----------------------existence--------------------*/
        if ($filters === [] || in_array('existence', $filters) || in_array('non-existence', $filters)) {
            $existence = $request->existence === 'true';
            if ($existence || in_array('existence', $filters) || in_array('non-existence', $filters)) {
                if (in_array('existence', $filters)) {
                    $params['body']['query']["function_score"]['query']['bool']['filter'][] =
                        [
                            'term' => [
                                'existence' => 1,
                            ]
                        ];
                } else if (in_array('non-existence', $filters)) {
                    $params['body']['query']["function_score"]['query']['bool']['filter'][] =
                        [
                            'term' => [
                                'existence' => 0,
                            ]
                        ];
                } else {
                    if ($request->min_price && $request->max_price) {
                        $params['body']['query']["function_score"]['query']['bool']['must'][] = [
                            'range' => [
                                'amount' => [
                                    'gte' => (int)$request->min_price,
                                    'lte' => (int)$request->max_price,
                                ]
                            ]
                        ];
                    } else {
                        $params['body']['query']["function_score"]['query']['bool']['filter'][] =
                            [
                                'term' => [
                                    'existence' => !$existence ? 0 : 1,
                                ]
                            ];
                    }
                }
            }
        }
        /*-----------------------sorting--------------------*/
        if ($filters === [] || in_array('sorting', $filters)) {
            switch ($request->sorting_type) {
                case "newest":
                    $order_by = 'id';
                    $order_type = 'DESC';
                    break;
                case "oldest":
                    $order_by = 'id';
                    $order_type = 'ASC';
                    break;
                case "cheapest":
                    $order_by = 'amount';
                    $order_type = 'ASC';
                    break;
                case "costliest":
                    $order_by = 'amount';
                    $order_type = 'DESC';
                    break;
                case "sellers_count":
                    $order_by = 'sellers_count';
                    $order_type = 'DESC';
                    break;
                case "most_relevant":
                    $order_by = '_score';
                    $order_type = 'desc';
                    break;
                default:
                    $order_by = '_score';
                    $order_type = 'desc';
            }
            if (in_array($request->sorting_side, ['panel_base', 'admin_base'])) {
                if ($request->q) {
                    $params['body']['sort'] = [
                        [
                            '_score' => 'desc'
                        ],
                        [
                            $order_by => $order_type
                        ],
                    ];
                } else {
                    $params['body']['sort'] = [
//                        [
//                            'id' => 'desc'
//                        ],
                        [
                            $order_by => $order_type
                        ],
                    ];
                }
            } else {
                $params['body']['sort'] = [
                    [
                        'existence' => 'desc'
                    ],
                    [
                        $order_by => $order_type
                    ],
                ];
            }
        }
        /*-----------------------attribute--------------------*/
        if ($filters === [] || in_array('attribute', $filters)) {
            if (isset($request->all()['attributes']) && count($request->all()['attributes']) > 0) {
                $attributes = $request->all()['attributes'];
                foreach ($attributes as $attribute) {
                    //$attribute = json_decode($attribute, true);
                    $results = [];
                    $cgc = CfieldGCfield::find($attribute['cgc_id']);
                    if (!$cgc) {
                        continue;
                    }
                    if ($cgc->type === 'numeric') {
                        foreach ($attribute['value'] as $item) {
                            if (isset($item['unit_value']) && isset($item['unit_id'])) {
                                $cGCId = $attribute['cgc_id'];
                                $uId = $item['unit_id'];
                                $value = (float)$item['unit_value'];
                                $results[] = [
                                    'bool' => [
                                        'filter' => [
                                            [
                                                "bool" => [
                                                    "must" => [
                                                        "nested" => [
                                                            "path" => "attrs.numeric.units",
                                                            "query" => [
                                                                "bool" => [
                                                                    "must" => [
                                                                        [
                                                                            'term' => [
                                                                                'attrs.numeric.units.uId' => $uId,
                                                                            ]
                                                                        ],
                                                                        [
                                                                            'term' => [
                                                                                'attrs.numeric.units.cGCId' => $cGCId,
                                                                            ]
                                                                        ],
                                                                        [
                                                                            'term' => [
                                                                                'attrs.numeric.units.value' => $value,
                                                                            ]
                                                                        ],
                                                                    ]
                                                                ]
                                                            ]
                                                        ]
                                                    ]
                                                ]
                                            ]
                                        ]
                                    ]
                                ];
                            }
                            if (isset($item['unit_min_value']) || isset($item['unit_max_value']) && isset($item['unit_id'])) {
                                $unit = Unit::find($item['unit_id']);
                                if (!$unit) {
                                    continue;
                                }
                                $cGCId = $attribute['cgc_id'];
                                $uGId = $unit->unit_group_id;
                                $range = [];
                                if (!is_null($item['unit_min_value'])) {
                                    $range['gte'] = (float)$item['unit_min_value'] * $unit->factor;
                                }
                                if (!is_null($item['unit_max_value']) && $item['unit_max_value'] != 0) {
                                    $range['lte'] = (float)$item['unit_max_value'] * $unit->factor;
                                }
                                if (!count($range)) {
                                    continue;
                                }
                                $results[] = [
                                    'bool' => [
                                        'filter' => [

                                            [
                                                "bool" => [
                                                    "must" => [
                                                        "nested" => [
                                                            "path" => "attrs.numeric.indicators",
                                                            "query" => [
                                                                "bool" => [
                                                                    "must" => [
                                                                        [
                                                                            'term' => [
                                                                                'attrs.numeric.indicators.uGId' => $uGId,
                                                                            ]
                                                                        ],
                                                                        [
                                                                            'term' => [
                                                                                'attrs.numeric.indicators.cGCId' => $cGCId,
                                                                            ]
                                                                        ],
                                                                        [
                                                                            'range' => [
                                                                                'attrs.numeric.indicators.value' => $range
                                                                            ]
                                                                        ],
                                                                    ]
                                                                ]
                                                            ]
                                                        ]
                                                    ]
                                                ]
                                            ]
                                        ],
                                    ],
                                ];
                            }
                        }
                    }




                    else if ($cgc->type === 'string') {
                        $string_value_ids = $attribute['value'];
                        $cGCId = $attribute['cgc_id'];
                        if (!count($string_value_ids)) {
                            continue;
                        }
                        $key = array_search('others', $string_value_ids);
                        if ($key !== false) {
                            unset($string_value_ids[$key]);
                            $string_value_ids = array_values($string_value_ids);
                            $except_ids = array_values(array_diff($cgc->values()->pluck('id')->toArray(), $string_value_ids));
                        }
                        $result = ['bool' => []];
                        if (isset($except_ids) && count($except_ids)) {
                            $result['bool'] = array_merge($result['bool'], [
                                'filter' => [
                                    [
                                        "bool" => [
                                            "must_not" => [
                                                "nested" => [
                                                    "path" => "attrs.string",
                                                    "query" => [
                                                        "bool" => [
                                                            "must" => [
                                                                [
                                                                    'terms' => [
                                                                        'attrs.string.value' => $except_ids,
                                                                    ]
                                                                ],
                                                                [
                                                                    'term' => [
                                                                        'attrs.string.cGCId' => $cGCId,
                                                                    ]
                                                                ],
                                                            ]
                                                        ]
                                                    ]
                                                ]
                                            ]
                                        ]
                                    ]
                                ]
                            ]);
                        } else if (count($string_value_ids)) {
                            $result['bool'] = array_merge($result['bool'], [
                                'filter' => [
                                    [
                                        "bool" => [
                                            "must" => [
                                                "nested" => [
                                                    "path" => "attrs.string",
                                                    "query" => [
                                                        "bool" => [
                                                            "must" => [
                                                                [
                                                                    'terms' => [
                                                                        'attrs.string.value' => $string_value_ids,
                                                                    ]
                                                                ],
                                                                [
                                                                    'term' => [
                                                                        'attrs.string.cGCId' => $cGCId,
                                                                    ]
                                                                ]
                                                            ]
                                                        ]
                                                    ]
                                                ]
                                            ]
                                        ]
                                    ]
                                ],
                            ]);
                        }

                        $results[] = $result;
                    } else if ($cgc->type === 'boolean') {
                        if (!isset($attribute['value'][0])) {
                            continue;
                        }
                        $value = $attribute['value'][0] === 'zero' ? 0 : 1;
                        $cGCId = $attribute['cgc_id'];
                        $results[] = [
                            'bool' => [
                                'filter' => [
                                    'bool' => [
                                        'must' => [
                                            "nested" => [
                                                "path" => "attrs.boolean",
                                                "query" => [
                                                    "bool" => [
                                                        "must" => [
                                                            [
                                                                'term' => [
                                                                    'attrs.boolean.cGCId' => $cGCId,
                                                                ]
                                                            ],
                                                            [
                                                                'term' => [
                                                                    'attrs.boolean.value' => $value,
                                                                ]
                                                            ],
                                                        ]
                                                    ]
                                                ]
                                            ],

                                        ]
                                    ]
                                ],
                            ],
                        ];
                    } else {
                        continue;
                    }
                    if (!count($results)) {
                        continue;
                    }
                    $params['body']['query']["function_score"]['query']['bool']['filter'][] = [
                        'bool' => [
                            'should' => $results
                        ]
                    ];
                }
            }
        }
        /*-----------------------results--------------------*/
        if (isset($request->all()['just_not_priced']) && $request->all()['just_not_priced'] === 'true') {
            $user = auth()->user();
            if ($user) {
                $params['body']['query']["function_score"]['query']['bool']['must_not'][] =
                    [
                        'term' => [
                            'user_ids' => $user->id,
                        ]
                    ];
            }
        }
        /*-----------------------status--------------------*/
        if ($request->sorting_side !== 'admin_base') {
            $params['body']['query']["function_score"]['query']['bool']['filter'][] = [
                'term' => [
                    'status' => 'p',
                ]
            ];
        }
        return $params;
    }

    /**
     * @param $request
     * @return array
     * @throws ClientResponseException
     * @throws ServerResponseException
     * @throws AuthenticationException
     */
    private function getPriceRage($request): array
    {
        $params = $this->getElasticParams($request);
        $params['body']['aggs'] = [
            "min_amount" => ["min" => ["field" => "amount"]],
            "max_amount" => ["max" => ["field" => "amount"]]
        ];
        $client = Helper::elastic();
        $results = $client->search($params)->asArray();

        $min_price = $results['aggregations']['min_amount']['value'];
        $max_price = $results['aggregations']['max_amount']['value'];
        $existence = $request->existence === 'true';
        if ($existence && (int)$request->min_price >= $min_price && (int)$request->min_price <= $max_price && (int)$request->max_price >= $min_price && (int)$request->max_price <= $max_price) {
            return
                [
                    'minPrice' => $min_price,
                    'maxPrice' => $max_price,
                    'dMinPrice' => (int)$request->min_price,
                    'dMaxPrice' => (int)$request->max_price,
                ];
        }
        return
            [
                'minPrice' => $min_price,
                'maxPrice' => $max_price,
                'dMinPrice' => $min_price,
                'dMaxPrice' => $max_price,
            ];
    }

    private function getAttrs($request): mixed
    {
        function getCFP($request, $unit_group, $c_field_g_c_field, $dir)
        {
            return CFieldProduct::
            whereHas('product', function ($query) use ($request) {
                $query->where('status', 'p');
            })->
            whereNotNull('unit_id')->
            whereNotNull('unit_value')->
            where('unit_value', '!=', 0)->
            whereIn('unit_id', $unit_group->units()->pluck('unit_id')->toArray())->
            where('cfield_id', $c_field_g_c_field->cfield_id)->
            leftJoin('api_units', function ($join) use ($unit_group) {
                $join->on('api_cfield_product.unit_id', '=', 'api_units.id');
            })->
            where('g_cfield_id', $c_field_g_c_field->g_cfield_id)->
            groupBy('unit_value', 'unit_id')->
            select('unit_id', 'unit_value', 'symbol', 'factor')->
            orderBy('factor', $dir)->
            orderBy('unit_value', $dir);
        }
        $cache_key = 'filters_attribute_' . $request->category_id;
        return Cache::remember($cache_key, 1000, function () use ($cache_key, $request) {
            $c_field_g_c_fields = CfieldGCfield::with(['gCField', 'cfield'])->
            whereHas('gCField', function ($query) use ($request) {
                $query->where('category_id', $request->category_id);
            })->
            where('filter_status', 1)->
            with([
                'unitGroups' => function ($query) {
                    $query->with(['units', 'ranges']);
                },
            ])->
            with([
                'values' => function ($query) {
                    $query->
                    select('id', 'value', 'rtl');
                },
            ])->
            select(
                [
                    'id',
                    'type',
                    'cfield_id',
                    'g_cfield_id',
                    'ordering AS cgcOrdering',
                    'api_cfield_g_cfield.ordering AS gOrdering',
                    'icon',
                    'shortname',
                    'value_rtl',
                    'shortvalue_rtl',
                    'filter_status',
                    'boolean_zero_equal',
                    'boolean_one_equal',
                    'string_values_type',
                    'attr_logs',
                    'string_multiple',
                ])->
            orderBy('cgcOrdering', 'desc')->
            orderBy('gOrdering')->get();
            $attributes = [];
            $category = Category::find($request->category_id);
            foreach ($c_field_g_c_fields as $c_field_g_c_field) {
                $data = [
                    'cgcId' => $c_field_g_c_field->id,
                    'label' => $c_field_g_c_field->cfield->label,
                    'icon' => $c_field_g_c_field->icon,
                    'type' => $c_field_g_c_field->type,
                    'options' => []
                ];
                if ($c_field_g_c_field->type === 'numeric') {
                    $groups = [];
                    foreach ($c_field_g_c_field->unitGroups as $unit_group) {
                        $group['showType'] = $unit_group->unit_show_type;
                        $group['name'] = $unit_group->name;
                        $group['unitZeroEqual'] = $unit_group->unit_zero_equal;
                        $group['unitWithSpace'] = $unit_group->unit_with_space;
                        $group['indicatorUnitId'] = $unit_group->indicator_unit_id;
                        if (!$unit_group->indicator_unit_id) {
                            continue;
                        }
                        if (in_array($unit_group->unit_show_type, ['check_desc', 'range', 'check_asc'])) {
                            if ($unit_group->unit_show_type === 'check_desc' || $unit_group->unit_show_type === 'check_asc') {
                                $dir = 'asc';
                                if ($unit_group->unit_show_type == 'check_desc') {
                                    $dir = 'desc';
                                }
                                $group['values'] = getCFP($request, $unit_group, $c_field_g_c_field, $dir)->
                                get()->
                                toArray();
                            } else {
                                $values = getCFP($request, $unit_group, $c_field_g_c_field, 'asc')->
                                where('unit_value', '!=', 0)->
                                get();
                                if (!$values->count()) {
                                    continue;
                                }
                                $min = $values->first();
                                $max = $values->last();
                                $min = Helper::unitsConverter($unit_group->unit_group_id, $min->unit_id, $unit_group->indicator_unit_id) * $min->unit_value;
                                $max = Helper::unitsConverter($unit_group->unit_group_id, $max->unit_id, $unit_group->indicator_unit_id) * $max->unit_value;
                                $indicator = $unit_group->units->where('id', $unit_group->indicator_unit_id)->first();
                                $group['values'] = [
                                    'min' => $min,
                                    'max' => $max,
                                    'symbol' => $indicator->symbol,
                                    'unit_id' => $indicator->id,
                                ];
                            }
                        } else {
                            $group['values'] = [];
                            foreach ($unit_group->ranges->sortBy('ordering') as $range) {
                                $group['values'][] = [
                                    'min' => $range->min,
                                    'max' => $range->max,
                                    'symbol' => $unit_group->units->where('id', $range->unit_id)->first()->symbol,
                                    'unit_id' => $range->unit_id,
                                ];
                            }
                        }
                        $groups[] = $group;
                    }
                    $data['options'] = $groups;
                }
                if ($c_field_g_c_field->type === 'string') {
                    if ($c_field_g_c_field->string_values_type === 'D&G' || $c_field_g_c_field->string_values_type === 'JD') {
                        $data['options'] = array_values($c_field_g_c_field->values->sortBy('value')->toArray());
                    }
                }
                if ($c_field_g_c_field->type === 'boolean') {
                    $data['options'] = [
                        'boolean_zero_equal' => $c_field_g_c_field->boolean_zero_equal,
                        'boolean_one_equal' => $c_field_g_c_field->boolean_one_equal,
                    ];
                }
                if (count($data['options'])) {
                    if ($category->showing_group_base_filters) {
                        $key = array_search($c_field_g_c_field->gCField->id, array_column($attributes, 'gCFieldId'));
                        if ($key === false) {
                            $attributes[] = [
                                'gCFieldId' => $c_field_g_c_field->gCField->id,
                                'label' => $c_field_g_c_field->gCField->label . ' ' . $c_field_g_c_field->gCField->nickname,
                                'data' => [$data]
                            ];
                        } else {
                            $attributes[$key]['data'][] = $data;
                        }
                    } else {
                        $attributes[] = $data;
                    }
                }
            }
            return $attributes;
        });
    }


    /**
     * @param $request
     * @return array
     * @throws AuthenticationException
     * @throws ClientResponseException
     * @throws ServerResponseException
     */
    private function getFilters($request): array
    {
        $headers = $request->header();
        $application = false;
        if (isset($headers['api-type'][0]) && $headers['api-type'][0] === 'application') {
            $application = true;
        }
        /******************price*****************/
        if ($request->type === 'price' || $request->type === 'general') {
            $price = $this->getPriceRage($request);
        }
        /******************parent-category*****************/
        if ($request->type === 'parent-category' || $request->type === 'general' || $request->type === 'csb') {
            $cache_key = 'filters_category_' . $request->category_id;
            $categories = Cache::remember($cache_key, 1000, function () use ($cache_key, $request) {
                return Category::whereNull('parent_id')->select('name AS text', 'id AS value')->get();
            });
            $cache_key = 'filters_subcategory_' . $request->category_id;
            $subcategories = Cache::remember($cache_key, 1000, function () use ($cache_key, $request) {
                return Category::whereNotNull('parent_id')->select('name AS text', 'id AS value', 'parent_id')->get();
            });
        }
        /******************category*****************/
        if ($request->type === 'attribute' || $request->type === 'general' || $request->type === 'brand' || $request->type === 'csb') {
            if ($request->category_id) {
                $attributes = $this->getAttrs($request);
                $price = $this->getPriceRage($request);
            }
        }
        /******************brand*****************/
        if ($request->type === 'brand' || $request->type === 'general' || $request->type === 'csb') {
            if (!$application) {

                $cache_key = 'filters_brand';
                $brands = Cache::remember($cache_key, 1000, function () use ($cache_key, $request) {
                    return DB::table('api_brand_category')->
                    select(
                        'api_brands.id AS value',
                        'api_brand_category.category_id',
                        'api_brands.name',
                        'api_brands.page_title',
                        //'api_brands.page_title AS text'
                        DB::raw('CONCAT(wp_api_brands.page_title, " (", wp_api_brands.name, ")") AS text')
                    )->
                    leftJoin('api_brands', 'api_brands.id', '=', 'api_brand_category.brand_id')->
                    orderBy('api_brands.name')->
                    get();
                });
            } else {
                $brands = Brand::select(
                    'api_brands.id',
                    DB::raw('CONCAT(wp_api_brands.page_title, " (", wp_api_brands.name, ")") AS text')
                )->
                get();

                $brand_category = DB::table('api_brand_category')->get();
            }
        }
        return [
            'status' => true,
            'categories' => $categories ?? [],
            'subcategories' => $subcategories ?? [],
            'brands' => $brands ?? [],
            'brand_category' => $brand_category ?? [],
            'attributes' => $attributes ?? [],
            'price' => $price ?? []
        ];
    }


    /**
     * @param $request
     * @return array
     * @throws AuthenticationException
     * @throws ClientResponseException
     * @throws ServerResponseException
     */
    public function getProducts($request): array
    {
        $params = $this->getElasticParams($request);
        $limit = (int)$request->input('per_page', 24);
        $params['from'] = $limit * ((!(int)$request->page ? 1 : (int)$request->page) - 1);
        $params['size'] = $limit;
        if ($request->total && ($params['from'] + $params['size']) > (int)$request->total) {
            if ((int)$request->total - $params['from'] > 0) {
                $params['size'] = (int)$request->total - $params['from'];
            }
        }

        $client = Helper::elastic();
        $results = $client->search($params)->asArray();
        $total = $results['hits']['total']['value'];
        $data = collect($results['hits']['hits'])->pluck('_source');
        $user = auth('sanctum')->user();
        $now = Carbon::now();
        $items = [];
        foreach ($data as $key => $item) {
            $product = Product::find($item['id']);
            if (!$product) {
                continue;
            }
            $price = $product->prices()->where('amount', $item['amount'])->orderBy('id', 'desc')->first();
            $item['last_update'] = $price ? $now->diffInMinutes($price->updated_at) < 60 ? 'دقایقی پیش' : $price->updated_at->diffForHumans() : 'قیمتی یافت نشد!';
            $item['bookmarked'] = $user?->bookmarkedProducts()->where('id', $item['id'])->exists();
            $item['image'] = $product['image'];
            $item['users_score_average'] = $product->users_score_average;
            $items[] = $item;
        }
        $products = [
            'current_page' => (int)$request->page,
            'last_page' => ceil($total / $limit),
            'from' => ($limit * ($request->page - 1)) + 1,
            'data' => $items,
            'path' => "/",
            'first_page_url' => "/?page=1",
            'last_page_url' => "/?page=" . ceil($total / $limit),
            'next_page_url' => "/?page=" . ($request->page + 1),
            'prev_page_url' => ($request->page - 1) ? "/?page=" . ($request->page - 1) : null,
            'per_page' => $limit,
            'total' => $total,
        ];
        return [
            'products' => $products,
            'searchedIds' => $this->getSearchedIds($request->q)
        ];
    }

}
