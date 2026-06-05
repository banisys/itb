<?php

namespace App\Lib\Traits;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Route;

/**
 * Trait GetHeadLinksTrait
 * @package App\Lib\Traits
 */
trait GetHeadLinksTrait
{

    /**
     * @param LengthAwarePaginator|null $paginator
     * @param bool $withAmpHtml
     * @param Route|null $route
     * @return array
     */
    public function getHeadLinks(LengthAwarePaginator $paginator = null, $withAmpHtml = true, Route $route = null): array
    {
        if (!$route) {
            $route = Route::current();
        }
        $request = Request::capture();


        $route_name = $route->getName();
        $uri_params = [];
        $route_params = $route->parameters();
        $result = [];
        $page = 0;


        // amphtml
        /*if ($withAmpHtml == true && stripos($route_name, '.amp') === false) {
            $result[] = [
                'rel' => 'amphtml',
                'href' =>  route($route_name . '.amp', array_merge($route_params, $uri_params)),
            ];
        }*/



        if ($paginator !== null) {
            /*if ($sort = $request->input('sort', null)) {
                $uri_params['sort'] = $sort;
            }

            if ($q = $request->input('q', null)) {
                $uri_params['q'] = $q;
            }*/

            if ($page = (int) $request->input('page', null)) {
                $uri_params['page'] = $page;
            }

            // prev
            if ($paginator->currentPage() > 1) {
                if ($paginator->currentPage() - 1 > 1){
                    $uri_params['page'] = $paginator->currentPage() - 1;
                }else {
                    unset($uri_params['page']);
                }
                if ($paginator->currentPage() > $paginator->lastPage()) {
                    $uri_params['page'] = $paginator->lastPage();
                }
                $result[] = [
                    'rel' => 'prev',
                    'href' => route($route_name, array_merge($route_params, $uri_params)),
                ];
            }


            // next
            if ($paginator->currentPage() < $paginator->lastPage()) {
                $uri_params['page'] = $paginator->currentPage() + 1;
                $result[] = [
                    'rel' => 'next',
                    'href' => route($route_name, array_merge($route_params, $uri_params)),
                ];
            }
        }


        // canonical
        $result[] = [
            'rel' => 'canonical',
            //'href' =>  $page ? route($route_name, array_merge($route_params, ['page' => $page])) : route($route_name, $route_params),
            'href' =>  route($route_name, $route_params),
        ];

        /*if (stripos($route_name, '.amp') !== false) {
            $result[count($result) - 1]['href'] = str_replace('/amp/', '/', $result[count($result) - 1]['href']);
        }*/


        return $result;
    }

}
