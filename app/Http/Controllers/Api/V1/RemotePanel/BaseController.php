<?php

namespace App\Http\Controllers\Api\V1\RemotePanel;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Class BaseController
 * @package App\Http\Controllers\Api\V1\RemotePanel
 *
 * March 02, 2024
 */
class BaseController extends Controller
{

    /**
     * @param Request $request
     * @param $per_page
     * @param $sort_field
     * @param $sort_direction
     * @param $q
     *
     * March 02, 2024
     */
    protected function preIndexQuery(Request $request, &$per_page, &$sort_field, &$sort_direction, &$q): void
    {
        $per_page = (int)$request->input('page_count', ($per_page ? $per_page : 20));
        $sort_field = $request->input('sort_field', ($sort_field ? $sort_field : 'id'));
        $sort_direction = $request->input('sort_direction', ($sort_direction ? $sort_direction : 'asc'));
        $q = $request->input('query', ($q ? $q : null));

        if (!in_array($sort_field, $this->sorts($request)->getData())) {
            $sort_field = 'id';
        }

        $filters = [];
        foreach ($this->filters($request)->getData() as $filter => $data) {
            $filters[$filter] = $request->input($filter);
        }
    }

    /**
     * @param $list
     * @param array $extra
     *
     * March 02, 2024
     */
    protected function postIndexQuery(&$list, array $extra = []): void
    {
        $custom = collect(array_merge($extra, [
            'page_count' => $list->perPage()
        ]));

        $list = $custom->merge($list);
    }

    /**
     * @return JsonResponse
     *
     * March 02, 2024
     */
    public function filters(): JsonResponse
    {
        return response()->json($this->getFiltersList());
    }

}