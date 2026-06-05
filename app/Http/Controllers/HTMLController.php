<?php

namespace App\Http\Controllers;

use App\Helpers\ModuleHelper;
use App\Lib\Traits\GetActiveSellersCountTrait;
use App\Lib\Traits\GetCategoriesTrait;
use App\Lib\Traits\GetGuarantiesTrait;
use App\Models\Page;
use App\Models\Product;
use App\Models\Category;
use App\Models\WPost;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/**
 * Class HTMLController
 * @package App\Http\Controllers
 */
class HTMLController extends SiteController
{

    use GetActiveSellersCountTrait;
    use GetCategoriesTrait;
    use GetGuarantiesTrait;

    /**
     * @return View|null
     */
    public function header(Request $request): View|null
    {
        // get cache_key
        $cache_key = URL::to('/');

        // Load page component
        $data = Cache::remember($cache_key, 900, function () use ($cache_key, $request) {

            // Load page
            $page = Page::where('route_uri', '/')->first();
            if (!$page)
                return null;


            // Load modules
            $modules = ModuleHelper::categoizeModulesByPosition($page);


            // Return
            return [
                'page' => $page,
                'modules' => $modules,

                // this needed for working vuejs in wordpress
                'getAppID' => 1,
            ];
        });


        if (!$data)
            return null;


        // This needed for filtering only modules for current user and by random
        $data['modules'] = ModuleHelper::filterModules($data['modules']);
        $data['categories'] = $this->getCategories();
        $data['active_sellers_count'] = $this->GetActiveSellersCount();
        $data['guaranties_count'] = $this->getGuarantiesCount();
        $data['is_wordpress'] = $request->wp;

        // component_data, modules_data
        return view('html.header-new', $data);
    }

    /**
     * @return View|null
     */
    public function footer(): View|null
    {
        // get cache_key
        $cache_key = URL::to('/');

        // Load page component
        $data = Cache::remember($cache_key, 900, function () use ($cache_key) {

            // Load page
            $page = Page::where('route_uri', '/')->first();
            if (!$page)
                return null;


            // Load modules
            $modules = ModuleHelper::categoizeModulesByPosition($page);


            // Return
            return [
                'page' => $page,
                'modules' => $modules,
            ];
        });


        if (!$data)
            return null;


        // This needed for filtering only modules for current user and by random
        $data['modules'] = ModuleHelper::filterModules($data['modules']);


        // component_data, modules_data
        return view('html.footer-new', $data);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function news(Request $request): JsonResponse
    {

        $sortfield = $request->input('sortfield', 'ID');
        $sortdirection = $request->input('sortdirection', 'desc') === 'desc' ? 'desc' : 'asc';
        $showdescription = $request->input('showdescription', 0) == 0 ? 0 : 1;
        $count = (integer)$request->input('count', 4);
        $links = (integer)$request->input('links', 15);
        $descriptionlength = (integer)$request->input('descriptionlength', 100);


        $posts = WPost::select('ID', 'post_title', 'post_content', 'post_date')
            ->where('post_type', 'post')
            ->where('post_status', 'publish')
            ->orderBy($sortfield, $sortdirection)
            ->take($count)
            ->get();

        $ids1 = array_map(function ($a) {
            return $a['ID'];
        }, $posts->toArray());

        $links = WPost::select('ID', 'post_title', 'post_date')
            ->whereNotIN('ID', $ids1)
            ->where('post_type', 'post')
            ->where('post_status', 'publish')
            ->orderBy($sortfield, $sortdirection)
            ->take($links)
            ->get();


        $temp = [];
        foreach ($posts as $i => $post) {
            $temp[$i] = new \stdClass();
            $temp[$i]->id = $post->ID;
            $temp[$i]->title = $post->post_title;
            $temp[$i]->alt = $post->post_title;
            $temp[$i]->image = $post->image;
            $temp[$i]->link = $post->link;
            $temp[$i]->date = $post->post_date;
            $temp[$i]->content = mb_substr(str_replace("\n", '', strip_tags($post->post_content)), 0, $descriptionlength);
        }
        $posts = $temp;

        $temp = [];
        foreach ($links as $i => $post) {
            $temp[$i] = new \stdClass();
            $temp[$i]->id = $post->ID;
            $temp[$i]->title = $post->post_title;
            $temp[$i]->link = $post->link;
            $temp[$i]->date = $post->post_date;
        }
        $links = $temp;

        return response()->json(['posts' => $posts, 'links' => $links], 200);
    }

    /**
     * @param $post_id
     * @return View|null
     */
    public function related($post_id): View|null
    {
        // get cache_key
        $cache_key = URL::signedRoute('site.html.related', [
            'post_id' => (integer)$post_id,
        ]);

        // Load page component
        $data = Cache::remember($cache_key, 24 * 60 * 60, function () use ($cache_key, $post_id) {
            $wpost = WPost::findOrFail($post_id);

            $wtags = array_map(function ($t) {
                return $t['name'];
            }, $wpost->tags()->get()->toArray());

            $cat_ids = array_map(function ($c) {
                return $c['id'];
            }, Category::select('id')->whereIn('name', $wtags)->get()->toArray());

            $date = now();
            $date->subDays(15);

            $products = [];
            if (count($cat_ids) > 0) {
                $products = Product::select(['api_products.id', 'api_products.name', 'api_products.title', 'api_products.robots',
                    DB::raw('count(wp_price_all.id) AS sellers_count')
                ])
                    ->leftJoin('api_prices AS price_all', function ($join) use ($date) {
                        $join
                            ->on('price_all.product_id', '=', 'api_products.id')
                            ->where('price_all.status', '=', 'p')
                            ->where('price_all.updated_at', '>=', $date->format('Y-m-d H:i:s'));
                    })
                    ->with([
                        'image' => function ($query) {
                            $query->select(['id', 'fileable_id', 'fileable_type', 'path', 'alt', 'title']);
                        }
                    ])
                    ->whereIn('api_products.category_id', $cat_ids)
                    ->where('api_products.status', 'p')
                    ->take(10)
                    ->groupBy(['api_products.id'])
                    ->orderBy('sellers_count', 'desc')
                    ->get();
            }

            //dd($wtags, $cat_ids, $products);

            $temp = [];
            foreach ($products as $i => $item) {
                $img = $item->image ? $item->image : null;

                $temp[$i] = new \stdClass();
                $temp[$i]->caption = $item->name;
                $temp[$i]->link = $item->link;
                $temp[$i]->url = $img ? $img->url['small'] : '';
                $temp[$i]->title = $img ? ($img->title ? $img->title : $item->title) : '';
                $temp[$i]->alt = $img ? ($img->alt ? $img->alt : $item->name) : '';
                $temp[$i]->robots = $item->robots;
            }
            $products = $temp;

            // Return
            return [
                'products' => $products,
            ];
        });

        if (!$data)
            return null;

        return view('html.related', $data);
    }

}
