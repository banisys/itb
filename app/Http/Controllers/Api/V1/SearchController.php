<?php

namespace App\Http\Controllers\Api\V1;

use App\Events\PageSpeedLogEvent;
use App\Helpers\Helper;
use App\Models\Behavior;
use App\Lib\Traits\SearchTrait;
use App\Models\Search;
use App\Http\Controllers\Controller;
use App\Models\Product;
use Elastic\Elasticsearch\Client;
use Elastic\Elasticsearch\Exception\AuthenticationException;
use Elastic\Elasticsearch\Exception\ClientResponseException;
use Elastic\Elasticsearch\Exception\ServerResponseException;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\Routing\ResponseFactory;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\JsonResponse;
use PHPUnit\TextUI\Help;

/**
 * Class SearchController
 * @package App\Http\Controllers\Api\V1
 * February 26, 2024
 */
class SearchController extends Controller
{
    use SearchTrait;

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws ClientResponseException
     * @throws ServerResponseException
     */
    public function filters(Request $request): JsonResponse
    {
		Helper::elastic();

        $filters = $this->getFilters($request);

        // run page-speed-log event just before rendering view
        event(new PageSpeedLogEvent('search-filters'));

        return response()->json($filters);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws ClientResponseException
     * @throws ServerResponseException
     */
    public function products(Request $request): JsonResponse
    {
		Helper::elastic();

        $products = $this->getProducts($request);

        // run page-speed-log event just before rendering view
        event(new PageSpeedLogEvent('search-products'));

        return response()->json($products);
    }

	/**
	 * @param Request $request
	 * @return Application|ResponseFactory|\Illuminate\Foundation\Application|JsonResponse|Response|void
	 *
	 * March 01, 2024
	 */
    public function behavior(Request $request)
    {
        $validation = Validator::make($request->all(), [
            'searched_ids.*' => 'required|numeric',
            'product_id' => 'required|numeric',
        ]);
        if ($validation->passes()) {
            $product = Product::find($request->product_id);
            if ($product) {
                $searches = Search::whereIntegerInRaw('id', $request->searched_ids)->get();
                $behavior = Behavior::create
                ([
                    'name' => $product->name,
                    'title' => $product->title,
                    'page_title' => $product->page_title,
                    'meta_description' => $product->meta_description,
                    'meta_keywords' => $product->meta_keywords,
                    'product_id' => $product->id,
                ]);
                $behavior->searches()->attach($searches);
                return response(['message' => 'done'], 200);
            }
        } else {
            return response()->json([
                'errors' => implode(' | ', $validation->errors()->all()),
            ], 422);
        }
    }

	/**
	 * @param Request $request
	 * @return Application|ResponseFactory|\Illuminate\Foundation\Application|JsonResponse|Response
	 * @throws AuthenticationException
	 *
	 * March 01, 2024
	 */
    public function searched(Request $request)
    {
        $validation = Validator::make($request->all(), [
            'suspended.*' => 'max:191|required',
            'searched' => 'max:191|required'
        ]);
        if ($validation->passes()) {
			Helper::elastic();

            $ids = [];
            foreach ($request->suspended as $i) {
                if (count(explode(" ", $i)) == 1) {
                    $ids = array_merge($ids, $this->dataReview($i, true));
                } else {
                    $ids = array_merge($ids, $this->dataReview($i, false));
                }
            }
            foreach ($request->suspended as $i) {
                $arr_str = array_unique(explode(" ", $i));
                if (count($arr_str) > 1) {
                    foreach ($arr_str as $single_word) {
                        $related_row = Search::where('searched_string', $single_word)->first();
                        if ($related_row) {
                            $related_row->update([
                                'multiple_repetitions_count' => $related_row->multiple_repetitions_count += 1
                            ]);
                        }
                    }
                }
            }
            $ids = $this->getSearchedIds($request->searched);
            return response(['ids' => $ids], 200);
        } else {
            return response()->json([
                'errors' => implode(' | ', $validation->errors()->all()),
            ], 422);
        }
    }
}
