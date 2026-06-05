<?php

namespace App\Lib\Traits;

use App\Helpers\Helper;
use App\Models\CfieldGCfield;
use App\Models\MinPrice;
use App\Models\Product;
use App\Models\Unit;
use Elastic\Elasticsearch\Exception\AuthenticationException;
use Elastic\Elasticsearch\Exception\ClientResponseException;
use Elastic\Elasticsearch\Exception\ServerResponseException;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;

/**
 * Trait GetCategoryProductsTrait
 * @package App\Lib\Traits
 */
trait GetCategoryProductsTrait
{
    /**
     * @param $category_id
     * @return mixed
     */
    public function getCategoryProducts($category_id, $default_sort = 'latest'): mixed
    {
        try {
            $products = $this->getProductsFromElastic($category_id, $default_sort);
            $products->mode = 'elastic';
        } catch (\Throwable $e) {
            Log::warning('Elasticsearch failed, fallback to SQL: ' . $e->getMessage());
            $products = $this->getProductsFromSQL($category_id, $default_sort);
            $products->mode = 'sql';
        }
        return $products;
    }

    /**
     * @param array $input
     * @return array
     */
    public function normalizeAttributes(array $input): array
    {
        $result = [];
        foreach ($input as $key => $value) {
            if (!str_starts_with($key, 'attr_')) {
                continue;
            }
            $cgcId = (int)str_replace('attr_', '', $key);
            if (preg_match('/^\d+(,\d+)*$/', $value)) {
                $values = array_map('intval', explode(',', $value));
                $result[] = [
                    'cgc_id' => $cgcId,
                    'value' => $values,
                ];
                continue;
            }
            if (in_array($value, ['zero', 'one'])) {
                $result[] = [
                    'cgc_id' => $cgcId,
                    'value' => [$value],
                ];
                continue;
            }
            if (str_contains($value, 'unit_')) {
                $unitMatches = [];
                preg_match_all('/unit_(\d+):([0-9\.]*)-([0-9\.]*)/', $value, $unitMatches, PREG_SET_ORDER);
                $unitValues = [];
                foreach ($unitMatches as $m) {
                    $unitValues[] = [
                        'unit_id' => (int)$m[1],
                        'unit_min_value' => $m[2] !== '' ? (float)$m[2] : null,
                        'unit_max_value' => $m[3] !== '' ? (float)$m[3] : null,
                    ];
                }
                if (!empty($unitValues)) {
                    $result[] = [
                        'cgc_id' => $cgcId,
                        'value' => $unitValues,
                    ];
                }
            }
        }
        return $result;
    }

    /**
     * @param $category_id
     * @return LengthAwarePaginator
     * @throws AuthenticationException
     * @throws ClientResponseException
     * @throws ServerResponseException
     */
    private function getProductsFromElastic($category_id, $default_sort): LengthAwarePaginator
    {
        $request = Request::capture();
        $q = $request->input('q');
        $page = (int)$request->input('page', 1);
        $per_page = 24;
        $min_price = $request->input('min');
        $max_price = $request->input('max');
        $brands = $request->input('brands');
        $sort = $request->input('sort', $default_sort);
        $normalized = $this->normalizeAttributes($request->all());
        $sorting_map = [
            'cheapest' => 'cheapest',
            'costliest' => 'costliest',
            'latest' => 'newest',
            'sellers-count' => 'sellers_count',
            'most-relevant' => 'most_relevant',
        ];
        $sorting_type = $sorting_map[$sort] ?? 'newest';
        $params = [
            'page' => $page,
            'per_page' => $per_page,
            'q' => $q,
            'min_price' => $min_price,
            'max_price' => $max_price,
            'existence' => ($min_price || $max_price) ? 'true' : 'false',
            'category_id' => $category_id,
            'brand_ids' => $brands ? array_map('intval', explode(',', $brands)) : [],
            'sorting_type' => $sorting_type,
            'attributes' => $normalized,
        ];
        $products = $this->getProducts(new Request($params))['products'];
        $items = collect($products['data'])->map(function ($item) {
            $item['link'] = route('site.product', ['product_id' => $item['id']]);
            return (object)$item;
        });
        return new LengthAwarePaginator(
            $items,
            $products['total'],
            $products['per_page'],
            max(1, (int)$products['current_page']),
            [
                'path' => URL::current(),
                'pageName' => 'page',
            ]
        );
    }

    /**
     * @param $category_id
     * @return mixed
     */
    private function getProductsFromSQL($category_id, $default_sort): mixed
    {
        // capture request once
        $request = Request::capture();
        $q = $request->input('q');
        $page = (int)$request->input('page', 1);
        $brand_ids = $request->input('brands');
        $min_price = $request->input('min');
        $max_price = $request->input('max');
        $brand_ids = $brand_ids ? array_map('intval', explode(',', $brand_ids)) : [];
        $sort = $request->input('sort', 'latest');
        if (!in_array($sort, ['cheapest', 'costliest', 'latest', 'sellers-count', 'most-relevant'], true)) {
            $sort = $default_sort;
        }
        $uri_params = compact('q', 'sort', 'page', 'brand_ids', 'min_price', 'max_price');
        // try both keys commonly used by front-end: "attributes" or "filters"
        $attributes = $this->normalizeAttributes($request->all());
        // normalize: if JSON string passed, decode it
        if (is_string($attributes)) {
            $decoded = json_decode($attributes, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $attributes = $decoded;
            }
        }
        $cacheKey = 'category-products-' . md5(json_encode($uri_params) . $category_id . json_encode($attributes));
        $this->checkCacheState($cacheKey);
        return Cache::remember($cacheKey, 900, function () use ($category_id, $q, $sort, $brand_ids, $min_price, $max_price, $attributes) {
            [$col, $dir] = Helper::prepareSortNameBase($sort, [
                'cheapest' => 'amount',
                'costliest' => 'amount',
                'latest' => 'min_price_updated_at',
                'sellers-count' => 'sellers_count',
            ], ['column' => 'sellers-count', 'direction' => 'desc']);

            $category = $this->getCategory($category_id);
            $category_ids = collect($category->descendants)->pluck('id')->prepend((int)$category_id)->toArray();
            $result = MinPrice::select([
                'product_id',
                'category_id',
                'sellers_count',
                'min_price_id',
                'min_price_amount_asc',
                'min_price_amount_desc',
                'min_price_updated_at'
            ])
                ->with([
                    'product' => fn($query) => $query->select(['id', 'name', 'brand_id']),
                    'product.image' => fn($query) => $query->select(['id', 'fileable_id', 'fileable_type', 'path']),
                    'product.cFieldProducts' => fn($query) => $query->with(['unit']),
                ])
                ->whereHas('product', function ($query) use ($q, $brand_ids) {
                    $query->where('status', 'p')->where('visible', 1);
                    if (!empty($q)) $query->where('name', 'like', "%{$q}%");
                    if (!empty($brand_ids)) $query->whereIn('brand_id', $brand_ids);
                })
                ->whereIn('category_id', $category_ids)
                ->when($min_price, fn($query) => $query->where('min_price_amount_asc', '>=', (int)$min_price))
                ->when($max_price, fn($query) => $query->where('min_price_amount_asc', '<=', (int)$max_price))
                // --- attribute filters ---
                ->when(!empty($attributes) && is_array($attributes), function ($query) use ($attributes) {
                    foreach ($attributes as $filter) {
                        $cgcId = $filter['cgc_id'] ?? $filter['cgcId'] ?? null;
                        $values = $filter['value'] ?? $filter['values'] ?? [];
                        if (!$cgcId || empty($values)) continue;
                        $query->whereHas('product.cFieldProducts', function ($q) use ($cgcId, $values) {
                            $cgc = CfieldGCfield::select('cfield_id', 'g_cfield_id')->find($cgcId);
                            if (!$cgc) return;
                            $q->where('cfield_id', $cgc->cfield_id)
                                ->where('g_cfield_id', $cgc->g_cfield_id);
                            $first = reset($values);
                            // ✅ نوع بازه‌ای (با واحد)
                            if (is_array($first)) {
                                $q->where(function ($rangeGroup) use ($values) {
                                    foreach ($values as $v) {
                                        $unitId = $v['unit_id'] ?? $v['unitId'] ?? null;
                                        $min = $v['unit_min_value'] ?? $v['unit_min'] ?? $v['min'] ?? null;
                                        $max = $v['unit_max_value'] ?? $v['unit_max'] ?? $v['max'] ?? null;
                                        $rangeGroup->orWhere(function ($q) use ($unitId, $min, $max) {
                                            if ($unitId) {
                                                $unit = Unit::select('id', 'factor')->find($unitId);
                                                $factor = $unit ? $unit->factor : 1;
                                                $q->where(function ($q) use ($min, $max, $factor) {
                                                    if ($min !== null && $min !== '' && (float)$min > 0) {
                                                        $q->whereRaw(
                                                            '(unit_value * (SELECT factor FROM wp_api_units WHERE id = unit_id)) >= ?',
                                                            [(float)$min * (float)$factor]
                                                        );
                                                    }
                                                    if ($max !== null && $max !== '' && (float)$max > 0) {
                                                        $q->whereRaw(
                                                            '(unit_value * (SELECT factor FROM wp_api_units WHERE id = unit_id)) < ?',
                                                            [(float)$max * (float)$factor]
                                                        );
                                                    }
                                                });
                                            } else {
                                                if ($min !== null && $min !== '') {
                                                    $q->where('unit_value', '>=', (float)$min);
                                                }
                                                if ($max !== null && $max !== '') {
                                                    $q->where('unit_value', '<=', (float)$max);
                                                }
                                            }
                                        });
                                    }
                                });
                            } // ✅ نوع بولین یا متنی
                            else {
                                $areBooleanStrings = collect($values)->every(fn($v) => in_array($v, ['one', 'zero', '1', '0', 1, 0], true));

                                if ($areBooleanStrings) {
                                    $mapped = array_map(fn($v) => in_array($v, ['one', '1', 1], true) ? 1 : 0, $values);
                                    $q->whereIn('value', $mapped);
                                } else {
                                    $ids = array_map(fn($v) => (int)$v, array_filter($values, 'is_numeric'));
                                    $q->whereHas('cFieldValues', fn($qq) => $qq->whereIn('api_c_field_values.id', $ids));
                                }
                            }
                        });
                    }
                })
                // --- end attribute filters ---
                ->when($col === 'amount', function ($query) use ($dir) {
                    $query->orderBy($dir === 'asc' ? 'min_price_amount_asc' : 'min_price_amount_desc', $dir);
                })
                ->when($col !== 'amount', fn($query) => $query->orderBy($col, $dir))
                ->paginate(30);
            foreach ($result as $item) {
                $item->id = $item->product->id;
                $item->name = $item->product->name;
                $item->last_price_updated_at = $item->min_price_updated_at;
                $item->amount = $item->min_price_id ? $item->min_price_amount_asc : 0;
                $item->image = $item->product->image;
                $item->link = route('site.product', ['product_id' => $item->product->id]);
            }
            return $result;
        });
    }

    /**
     * @param $category_id
     * @return int[]
     */
    public function getCategoryPriceRange($category_id): array
    {
        $category = $this->getCategory($category_id);

        $category_ids = [(int)$category_id];
        foreach ($category->descendants as $cat) {
            $category_ids[] = $cat->id;
        }

        $range = MinPrice::query()
            ->whereIn('category_id', $category_ids)
            ->whereHas('product', function ($query) {
                $query->where('status', 'p')->where('visible', 1);
            })
            // 🚫 حذف رکوردهای ساختگی
            ->where('min_price_amount_asc', '<', 1000000000000)
            ->selectRaw('
            COALESCE(MIN(CAST(min_price_amount_asc AS UNSIGNED)), 0) AS min_price,
            COALESCE(MAX(CAST(min_price_amount_asc AS UNSIGNED)), 0) AS max_price
        ')
            ->first();

        return [
            'min' => (int)$range->min_price,
            'max' => (int)$range->max_price,
        ];
    }
}
