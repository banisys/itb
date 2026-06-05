<?php

namespace App\Interfaces;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * hadi
 * April 30, 2024
 * 10:53
 */
interface IList
{

    /**
     * @param Request $request
     * @return JsonResponse
     *
     * hadi
     * April 30, 2024
     * 10:53
     */
    public function index(Request $request): JsonResponse;

    /**
     * @param Request $request
     * @return JsonResponse
     *
     * hadi
     * April 30, 2024
     * 10:53
     */
    public function filters(Request $request): JsonResponse;

    /**
     * @param Request $request
     * @return JsonResponse
     *
     * hadi
     * April 30, 2024
     * 10:53
     */
    public function sorts(Request $request): JsonResponse;

    /**
     * @return Builder
     *
     * hadi
     * April 30, 2024
     * 10:53
     */
    public function getQuery(): Builder;

    /**
     * @param Request $request
     * @param $count
     * @param $sort_by
     * @param $sort_order
     * @param $q
     * @param $filters
     * @return void
     *
     * hadi
     * April 30, 2024
     * 10:53
     */
    public function preIndexQuery(Request $request, &$count, &$sort_by, &$sort_order, &$q, &$filters): void;

    /**
     * @param $list
     * @param array $extra
     * @return void
     *
     * hadi
     * April 30, 2024
     * 10:53
     */
    public function postIndexQuery(&$list, Array $extra = []): void;
}