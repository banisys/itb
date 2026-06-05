<?php

namespace App\Lib\Traits;

use Illuminate\Http\Request;

/**
 * hadi
 * April 30, 2024
 * 10:43
 */
trait IndexQueryTrait
{

    /**
     * @param Request $request
     * @param $per_page
     * @param $sort_field
     * @param $sort_direction
     * @param $q
     * @param $filters
     * @return void
     *
     * hadi
     * April 30, 2024
     * 10:43
     */
    public function preIndexQuery(Request $request, &$per_page, &$sort_field, &$sort_direction, &$q, &$filters): void
    {
        $per_page = (int)$request->input('per_page', ($per_page ? $per_page : 20));
        $sort_field = $request->input('sort_field', ($sort_field ? $sort_field : 'id'));
        $sort_direction = $request->input('sort_direction', ($sort_direction ? $sort_direction : 'asc'));

        if (!in_array($sort_direction, ['asc', 'desc'])) {
            $sort_direction = 'asc';
        }

        $sorts = $this->sorts($request)->getData();
        if (!in_array($sort_field, $sorts)) {
            $sort_field = 'id';
        }

        $q = $request->input('q', null);

        $filters = [];
        foreach ($this->filters($request)->getData() as $filter => $data) {
            $filters[$filter] = $request->input($filter);
        }
    }

    /**
     * @param $list
     * @param array $extra
     * @return void
     *
     * hadi
     * April 30, 2024
     * 10:38
     */
    public function postIndexQuery(&$list, Array $extra = []): void
    {
        $custom = collect(array_merge([
            'rowsNumber' => $list->total(),
            'rowsPerPage' => $list->perPage(),
            'page' => $list->currentPage(),
        ], $extra));

        $list = $custom->merge($list);
    }

}