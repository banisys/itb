<?php

namespace App\Lib\Traits;

use App\Models\Guaranty;
use App\Helpers\Helper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;

/**
 * Trait GetGuarantiesTrait
 * @package App\Lib\Traits
 */
trait GetGuarantiesTrait
{
    use CacheClearTrait;
    
    /**
     * @return mixed
     */
    public function getGuaranties(): mixed
    {
        $route = Route::current();
        $request = Request::capture();

        $sort = (int) $request->input('sort', -2);
        $q = $request->input('q', null);
        $page = (int) $request->input('page', 1);

        $uri_params = [
            'q' => $q,
            'sort' => $sort,
            'page' => $page,
        ];

        $cacheKey = 'guaranties-' . URL::signedRoute($route->getName(), array_merge($route->parameters(), $uri_params));


        // check cache state
        $this->checkCacheState($cacheKey);


        $guaranties = Cache::remember($cacheKey, 900, function () use ($sort, $q) {
            list($col, $dir) = Helper::prepareSort(['name', 'score'], $sort);

            $guaranties = Guaranty::select(['id', 'name', 'alias', 'score', 'users_score_average', 'users_score_count',
                'website'])
                ->with([
                    'image' => function ($query) {
                        $query->select('id', 'fileable_id', 'fileable_type', 'path', 'title', 'alt', 'link', 'link_target',
                            'ordering', 'rel');
                    }
                ])
                ->where(function ($query) use ($q) {
                    if ($q !== null) {
                        $query
                            ->orWhere('name', 'like', '%' . $q . '%')
                            ->orWhere('page_title', 'like', '%' . $q . '%')
                            ->orWhere('company_name', 'like', '%' . $q . '%')
                            ->orWhere('tel', 'like', '%' . $q . '%')
                            ->orWhere('fax', 'like', '%' . $q . '%')
                            ->orWhere('address', 'like', '%' . $q . '%')
                            ->orWhere('email', 'like', '%' . $q . '%')
                            ->orWhere('website', 'like', '%' . $q . '%');
                    }
                })
                ->published()
                ->orderBy($col, $dir)
                ->paginate(20);


            return $guaranties;
        });


        return $guaranties;
    }

    /**
     * @return mixed
     */
    public function getGuarantiesCount(): mixed
    {
        $cacheKey = 'guaranties-count';

        // check cache state
        $this->checkCacheState($cacheKey);

        return Cache::remember($cacheKey, 900, function () {
            return Guaranty::count();
        });
    }

}
