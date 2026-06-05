<?php

namespace App\Http\Controllers\Api\V1\RemoteWorkPanel\Admin;

use App\Http\Controllers\Controller;
use App\Models\Violation;
use App\Repositories\Admin\PriceRepository;
use Exception;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PriceController extends Controller
{
    /**
     * @var PriceRepository
     */
    private PriceRepository $price;

    /**
     * @var string
     */
    private string $model_name = 'App\Models\Price';

    public function __construct(PriceRepository $priceRepository) {
        $this->price = $priceRepository;
    }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function index(Request $request): JsonResponse
    {
        $this->authorize('_list', $this->model_name);

        $prices = $this->price;

        $query = $request->all();
        $query['page_number'] = $request->page_number + 1;

        $prices = $prices->getPaginate(
            $request->page_count ? $request->page_count : 10,
            ['user.seller'],
            $request->product_id
        );

        $data = ['results' => $prices->toArray(), 'query' => $query];

        return response()->json($data, 200);
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function destroyAll(Request $request): JsonResponse
    {
        $this->authorize('delete', $this->model_name);
 
        try {
            Violation::whereIn('price_id', $request->ids)->delete();
            $this->price->destroyAllSelected($request->ids);
            return response()->json(['message' => 'price deleted!'], 200);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }
}
