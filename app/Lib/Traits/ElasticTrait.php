<?php

namespace App\Lib\Traits;

use App\Helpers\Helper;
use App\Models\Product;
use App\Models\SearchableProduct;
use App\Models\Unit;
use Elastic\Elasticsearch\Client;
use Elastic\Elasticsearch\Exception\AuthenticationException;
use Elastic\Elasticsearch\Exception\ClientResponseException;
use Elastic\Elasticsearch\Exception\MissingParameterException;
use Elastic\Elasticsearch\Exception\ServerResponseException;

/**
 * Trait SearchTrait
 * @package App\Lib\Traits
 */
trait ElasticTrait
{

    private Client $client;

    /**
     * @param $model
     * @param $type
     * @return void
     * @throws AuthenticationException
     */
    public static function deOrCrOrUpElasticProductPrice($model, $type): void
    {
        $amount = $model->product->minRealPrice();
        $client = Helper::elastic();
        $user = auth()->user();
        try {
            $params = [
                'index' => 'products',
                'id' => $model->product->id
            ];
            $_source = $client->get($params)->asArray()['_source'];
            $changes = [];
            if ($amount != $_source['amount']) {
                $changes['amount'] = $amount;
            }
            if (!$amount) {
                $changes['existence'] = 0;
            }
            $user_ids = array_map('intval', $_source['user_ids']);
            if ($type === 'de') {
                if (in_array($user->id, $user_ids)) {
                    unset($user_ids[$user->id]);
                    $changes['user_ids'] = $user_ids;
                }
            } else {
                if (!in_array($user->id, $user_ids)) {
                    $user_ids[] = $user->id;
                    $changes['user_ids'] = $user_ids;
                }
            }
            if (count($changes)) {
                $params = [
                    'index' => 'products',
                    'id' => $model->product->id,
                    'body' => [
                        'doc' => []
                    ]
                ];
                $params['body']['doc'] = array_merge($params['body']['doc'], $changes);
                $client->update($params);
            }
        } catch (\Exception $e) {
            echo $e->getMessage();
        }
    }

    /**
     * @param $product_id
     * @param $cgc_id
     * @return void
     * @throws AuthenticationException
     */
    public function destroyProductAttrs($product_id, $cgc_id): void
    {
        $client = Helper::elastic();
        try {
            $params = [
                'index' => 'products',
                'id' => $product_id
            ];
            $_source = $client->get($params)->asArray()['_source'];
            $attrs = $_source['attrs'];
            foreach ($attrs as $key => $attr) {
                if ($key === 'numeric') {
                    foreach ($attr as $key_one => $item) {
                        foreach ($item as $key_two => $sec) {
                            $sec_cdc_id = (explode('_', $key_two))[1];
                            if ($sec_cdc_id == $cgc_id) {
                                unset($attrs[$key][$key_one][$key_two]);
                            }
                        }
                    }
                } else if ($key === 'string' || $key === 'boolean') {
                    foreach ($attr as $key_one => $item) {
                        $sec_cdc_id = (explode('_', $key_one))[1];
                        if ($sec_cdc_id == $cgc_id) {
                            unset($attrs[$key][$key_one]);
                        }
                    }
                }
            }
            $params = [
                'index' => 'products',
                'id' => $product_id,
                'body' => [
                    'script' => [
                        'source' => 'ctx._source.attrs = params.attrs',
                        'params' => [
                            'attrs' => $attrs
                        ]
                    ],
                ]
            ];
            $client->update($params);
        } catch (\Exception $e) {
            echo $e->getMessage();
        }
    }

    /**
     * @param $type
     * @param $value
     * @param $c_field_product
     * @return void
     * @throws AuthenticationException
     */
    public function updateProductAttrs($type, $value, $c_field_product): void
    {
        $client = Helper::elastic();
        try {
            $params = [
                'index' => 'products',
                'id' => $value['product_id']
            ];
            $_source = $client->get($params)->asArray()['_source'];
            $attrs = $_source['attrs'];
            if ($type == 'numeric') {
                $c_field_product = $c_field_product->first();
                if ($c_field_product->unit_id && $c_field_product->unit_id != $value['unit_id']) {
                    $unit = Unit::find($c_field_product->unit_id);
                    unset($attrs['numeric']['units']['cGCId_' . $value['cfield_g_cfield_id'] . '_' . 'uId_' . $unit->id]);
                    unset($attrs['numeric']['indicators']['cGCId_' . $value['cfield_g_cfield_id'] . '_' . 'uGId_' . $unit->unit_group_id]);
                }
                $unit = Unit::find($value['unit_id']);
                $attrs['numeric']['units']['cGCId_' . $value['cfield_g_cfield_id'] . '_' . 'uId_' . $value['unit_id']] = (float)$value['unit_value'];
                $attrs['numeric']['indicators']['cGCId_' . $value['cfield_g_cfield_id'] . '_' . 'uGId_' . $unit->unit_group_id] = (float)$unit->factor * (float)$value['unit_value'];
            }
            if ($type == 'string') {
                if (count($value['c_field_value_ids'])) {
                    $attrs['string']['cGCId_' . $value['cfield_g_cfield_id']] = $value['c_field_value_ids'];
                } else {
                    unset($attrs['string']['cGCId_' . $value['cfield_g_cfield_id']]);
                }
            }
            if ($type == 'boolean') {
                $attrs['boolean']['cGCId_' . $value['cfield_g_cfield_id']] = $value['boolean_status'];
            }
            $params = [
                'index' => 'products',
                'id' => $value['product_id'],
                'body' => [
                    'script' => [
                        'source' => 'ctx._source.attrs = params.attrs',
                        'params' => [
                            'attrs' => $attrs
                        ]
                    ],
                ]
            ];
            $client->update($params);
        } catch (\Exception $e) {
            echo $e->getMessage();
        }
    }

    /**
     * @param $product
     * @return bool
     * @throws AuthenticationException
     * @throws ClientResponseException
     * @throws MissingParameterException
     * @throws ServerResponseException
     */
    public static function createElasticProduct($product): bool
    {
        $units = Unit::with('unitGroup')->get();
        $client = Helper::elastic();

        $params = [];
        $params['body'][] = [
            'index' => [
                '_index' => 'products',
                '_id' => $product->id
            ]
        ];
        $params['body'][] = [
            "id" => $product->id,
            "status" => $product->status,
            "category_id" => $product->category_id,
            "brand_id" => $product->brand_id,
            "name" => $product->name,
            "user_ids" => [],
            "title" => $product->title,
            "amount" => $product->minRealPrice(),
            "page_title" => $product->page_title,
            "meta_keywords" => $product->meta_keywords,
            "meta_description" => $product->meta_description,
            "existence" => $product->minRealPrice() ? 1 : 0,
            "attrs" => $product->elasticAttrs($units),
            'robots' => $product->robots,
            'part_number' => $product->part_number,
            'created_by' => $product->created_by,
        ];

        try {
            $client->bulk($params);
        } catch (\Exception $e) {

        }

        return true;
    }

    /**
     * @param $model
     */
    public static function deleteElasticProduct($model): void
    {
        $related_searchable_product = SearchableProduct::find($model->id);
        if ($related_searchable_product) {
            $related_searchable_product->delete();
        }
    }

    /**
     * @param Product $product
     * @return bool
     * @throws AuthenticationException
     * @throws ClientResponseException
     * @throws MissingParameterException
     * @throws ServerResponseException
     */
    public static function updateElasticProduct(Product $product): bool
    {
        if ($product->status !== 'p') {
            self::deleteElasticProduct($product);
            return true;
        }

        $client = Helper::elastic();
        $changes = $product->getChanges();
        $changes = collect($changes)->
        only(
            'category_id',
            'brand_id',
            'name',
            'title',
            'amount',
            'page_title',
            'meta_keywords',
            'meta_description',
            'robots',
            'part_number',
            'created_by'
        )->
        toArray();
        if (count($changes)) {
            $params = [
                'index' => 'products',
                'id' => $product->id,
                'body' => [
                    'doc' => []
                ]
            ];
            $params['body']['doc'] = array_merge($params['body']['doc'], $changes);
            try {
                $client->update($params);
            } catch (\Exception $e) {
                if ($e->getCode() === 404) {
                    self::createElasticProduct(Product::find($product->id));
                }
            }
        }

        return true;
    }

}


