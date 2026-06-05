<?php

namespace App\Http\Controllers;

use App\Events\PageSpeedLogEvent;
use App\Models\Guaranty;
use App\Models\Product;
use App\Models\Category;
use App\Models\Seller;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use Illuminate\Http\Response;

/**
 * Class SitemapController
 * @package App\Http\Controllers
 */
class SitemapController extends Controller
{

    protected ?int $cachetime = null;
    protected ?int $chunk = null;

    /**
     * SitemapController constructor.
     */
    public function __construct()
    {
        $this->cachetime = (int)Setting::get('cachetime.sitemap');
        $this->chunk = (int)Setting::get('sitemap.chunk');
    }

    /**
     * @return Response
     */
    public function index(): Response
    {
        $chunk = (int)Setting::get('sitemap.chunk', 1000);
        $route = Route::current();
        $route_name = $route->getName();
        $route_params = $route->parameters();

        $cacheKey = URL::signedRoute($route_name, $route_params);

        $sitemaps = Cache::remember($cacheKey, 900, function () use ($chunk) {
            $categories = Category::select(['id', 'updated_at'])
                ->with([
                    'lastUpdatedProductMustShowOnSitemap' => function ($query) {
                        $query->select(['id', 'category_id', 'last_price_updated_at', 'updated_at']);
                    }])
                ->withCount(['productsMustShowOnSitemap'])
                ->whereHas('productsMustShowOnSitemap')
                ->whereNotNull('parent_id')
                ->get();

            $sitemaps = new Collection();

            foreach ($categories as $i => $category) {
                $i = ceil($category->products_must_show_on_sitemap_count / $chunk);

                $modified_at = $category->lastUpdatedProductMustShowOnSitemap->modified_at;
                $modified_at = new Carbon($modified_at);
                $modified_at = $modified_at->tz('UTC')->toAtomString();
                $modified_at = str_replace('+00:00', '+04:30', $modified_at);

                // category sitemap
                for ($index = 1; $index <= $i; $index++) {
                    $sitemap = new \stdClass();

                    $sitemap->at = $modified_at;
                    $sitemap->loc = route('site.category-sitemap', ['category_id' => $category->id, 'index' => $index]);

                    $sitemaps->push($sitemap);
                }

                // category price sitemap
                /*$sitemap = new \stdClass();
                $sitemap->loc = route('site.category-prices-sitemap', ['category_id' => $category->id]);
                $sitemap->at = $modified_at;
                $sitemaps->push($sitemap);*/
            }

            // category price sitemap
            /*$sitemap = new \stdClass();
            $sitemap->loc = route('site.category-prices-sitemap');
            $sitemap->at = str_replace('+00:00', '+04:30', Carbon::now()->tz('UTC')->toAtomString());
            $sitemaps->push($sitemap);*/


            // sellers sitemap
            $sitemap = new \stdClass();
            $sitemap->loc = route('site.sellers-sitemap', 1);
            $sitemap->at = str_replace('+00:00', '+04:30', Carbon::now()->tz('UTC')->toAtomString());
            $sitemaps->push($sitemap);


            // guaranties sitemap
            $sitemap = new \stdClass();
            $sitemap->loc = route('site.guaranties-sitemap', 1);
            $sitemap->at = str_replace('+00:00', '+04:30', Carbon::now()->tz('UTC')->toAtomString());
            $sitemaps->push($sitemap);

            return $sitemaps;
        });

        return response()->view('sitemap.index',
            [
                'sitemaps' => $sitemaps,
            ])
            ->header('Content-Type', 'text/xml');
    }


    /**
     * @param $category_id
     * @param $index
     * @return Response
     */
    public function category($category_id, $index): Response
    {
        // a. cache this result for 60 minutes.
        // b. cachekey is the url.

        // 1. get all products of specified category and index
        // 2. loop into products list
        // 2.1. create a node with link to product page and last mod
        // 2.2. get last mod:
        // 4. return sitemap as xml


        // Variables
        $category_id = (int)$category_id;
        $index = (int)$index;

        $route = Route::current();
        $route_name = $route->getName();
        $route_params = $route->parameters();
        $cacheKey = URL::signedRoute($route_name, $route_params);

        $chunk = $this->chunk;
        $index = ($index - 1 < 0) ? 0 : $index - 1;

        $products = Cache::remember($cacheKey, 900, function () use ($cacheKey, $chunk, $category_id, $index) {
            $date = Carbon::now()->subDays(30);
            $date = $date->format('Y-m-d H:i:s');
            $halfDate = Carbon::now()->subDays(15);
            $halfDate = $halfDate->format('Y-m-d H:i:s');
            $products = Product::select(['api_products.id', 'api_products.category_id', 'api_products.brand_id',
                'api_products.last_price_updated_at', 'api_products.updated_at'])
                ->with(['images'])
                ->where('api_products.category_id', $category_id)
                ->where('api_products.status', 'p')
                ->where(function ($query) use ($date, $halfDate) {
                    $query->where(function ($query) use ($halfDate) {
                        $query->whereHas('prices', function ($query) use ($halfDate) {
                            $query->where('status', 'p')->where('updated_at', '>', $halfDate);
                        })->orWhereHas('comments');
                    })->orWhere('created_at', '>', $date);
                })
                ->offset($index * $chunk)
                ->limit($chunk)
                ->distinct()
                ->get();

            foreach ($products as $i => &$product) {
                $modified_at = $product->modified_at;
                $modified_at = $modified_at->tz('UTC')->toAtomString();
                $modified_at = str_replace('+00:00', '+04:30', $modified_at);
                $product->at = $modified_at;
            }

            return $products;
        });

        if (!$products->count()) {
            $category = Category::findOrFail($category_id);
            if (!$category->products()->count() || $index) {
                abort(404);
            }
        }

        return response()->view('sitemap.product',
            [
                'products' => $products,
            ])
            ->header('Content-Type', 'text/xml');
    }

    /**
     *
     */
    public function categoryPrices()
    {
        /*$category_prices = Cache::remember('site.category-prices-sitemap', 900, function () {
            $date = now();
            $date->subDays(15);
            $date = $date->format('Y-m-d H:i:s');

            $categories = Category::whereNotNull('parent_id')
                ->whereHas('products.prices', function ($query) use ($date) {
                    $query
                        ->where('status', '=', 'p')
                        ->where('updated_at', '>=', $date);
                })
                ->orderBy('id', 'asc')
                ->get();

            $temps = DB::table('api_prices')->select(['api_products.category_id',
                DB::raw('MAX(wp_api_prices.updated_at) AS updated_at')])
                ->leftJoin('api_products', 'api_products.id', '=', 'api_prices.product_id')
                ->where('api_prices.status', 'p')
                ->groupBy('api_products.category_id')
                ->get();

            //dd($temps);

            $last_mods = [];
            foreach ($temps as $temp) {
                $last_mods[$temp->category_id] = str_replace('+00:00', '+04:30',
                    Carbon::createFromFormat('Y-m-d H:i:s', $temp->updated_at)->tz('UTC')->toAtomString());
            }


            $result = [];
            foreach ($categories as $category) {
                $temp = new \stdClass();
                $temp->loc = route('site.category.prices', ['category_id' => $category->id, 'category_alias' => $category->alias]);
                $temp->at = $last_mods[$category->id] ?? str_replace('+00:00', '+04:30', now()->tz('UTC')->toAtomString());
                $result[] = $temp;
            }

            return $result;
        });

        return response()->view('sitemap.prices', ['category_prices' => $category_prices])
            ->header('Content-Type', 'text/xml');*/


        /*$category_id = (int)$category_id;
        $route = Route::current();
        $route_name = $route->getName();
        $route_params = $route->parameters();
        $cacheKey = URL::signedRoute($route_name, $route_params);

        $seconds = $this->cachetime;
        $sitemaps = Cache::remember($cacheKey, $seconds, function () use ($cacheKey, $category_id) {
            $date = now();
            $date->subDays(15);

            $category = Category::findOrfail($category_id);

            $items = Product::select(
                [
                    'api_products.id', 'price_bot.updated_at as updated_at_bot', 'price_man.updated_at as updated_at_man'
                ])
                ->leftJoin('api_prices AS price_bot', function ($join) use ($date) {
                    $join
                        ->on('price_bot.product_id', '=', 'api_products.id')
                        ->where('price_bot.status', 'p')
                        ->where('price_bot.updated_at', '>=', $date->format('Y-m-d H:i:s'))
                        ->where('price_bot.last_updated_by', 'BOT');
                })
                ->leftJoin('api_prices AS price_man', function ($join) use ($date) {
                    $join
                        ->on('price_man.product_id', '=', 'api_products.id')
                        ->where('price_man.status', '=', 'p')
                        ->where('price_man.updated_at', '>=', $date->format('Y-m-d H:i:s'))
                        ->where('price_man.last_updated_by', 'MAN');
                })
                ->whereHas('prices', function ($query) use ($date) {
                    $query
                        ->where('status', 'p')
                        ->where('updated_at', '>=', $date->format('Y-m-d H:i:s'));
                })
                ->where('api_products.status', 'p')
                ->where('api_products.category_id', $category->id)
                ->groupBy(['api_products.id'])
                ->get();

            $total = $items->count();
            $per_page = 20;
            $pages = (int)ceil($total / $per_page);

            $sitemaps = new Collection();
            for ($page = 1; $page <= $pages; $page++) {
                $sitemap = new \stdClass();

                $modified_at = '0000-00-00 00:00:00';
                $start = ($page - 1) * $per_page;
                $end = $start + $per_page;
                if ($end > $total) {
                    $end = $total;
                }
                for ($index = $start; $index < $end; $index++) {
                    if ($items[$index]->updated_at_bot) {
                        if ($items[$index]->updated_at_bot > $modified_at) {
                            $modified_at = $items[$index]->updated_at_bot;
                        }
                    } else {
                        if ($items[$index]->updated_at_man > $modified_at) {
                            $modified_at = $items[$index]->updated_at_man;
                        }
                    }
                }
                $modified_at = new Carbon($modified_at);
                $modified_at = $modified_at->tz('UTC')->toAtomString();
                $modified_at = str_replace('+00:00', '+04:30', $modified_at);

                $sitemap->at = $modified_at;
                $sitemap->loc = route('site.category.prices', ['category_id' => $category->id, 'category_alias' => $category->alias]) . '?page=' . $page;
                $sitemaps->push($sitemap);
            }

            //dd($sitemaps);
            return $sitemaps;
        });

        if ($sitemaps->count() === 0) {
            abort(404);
        }

        return response()->view('sitemap.prices', ['sitemaps' => $sitemaps])
            ->header('Content-Type', 'text/xml');*/
    }

    /**
     * @param int $index
     * @return Response
     */
    public function sellers(int $index): Response
    {
        $route = Route::current();
        $route_name = $route->getName();
        $route_params = $route->parameters();
        $cacheKey = URL::signedRoute($route_name, $route_params);
        $chunk = $this->chunk;
        $index = ($index - 1 < 0) ? 0 : $index - 1;
        $sellers = Cache::remember($cacheKey, 900, function () use ($cacheKey, $chunk, $index) {
            $sellers = Seller::query()
                ->select(['id', 'user_id', 'store_name', 'alias', 'created_at', 'updated_at'])
                ->where('status', 'a')
                ->where(function ($query) {
                    $query
                        ->whereHas('user.activeMembershipService')
                        ->orWhereHas('user.activeBannerService')
                        ->orWhereHas('user.activeItTakhfifService');
                })
                ->offset($index * $chunk)
                ->limit($chunk)
                ->distinct()
                ->get();

            foreach ($sellers as &$seller) {
                $modified_at = $seller->updated_at;
                $modified_at = $modified_at->tz('UTC')->toAtomString();
                $modified_at = str_replace('+00:00', '+04:30', $modified_at);
                $seller->at = $modified_at;
            }
            return $sellers;
        });

        if (!$sellers->count()) {
            abort(404);
        }

        return response()
            ->view('sitemap.sellers', [
                'sellers' => $sellers,
            ])
            ->header('Content-Type', 'text/xml');
    }

    public function guaranties(int $index): Response
    {
        $route = Route::current();
        $route_name = $route->getName();
        $route_params = $route->parameters();
        $cacheKey = URL::signedRoute($route_name, $route_params);
        $chunk = $this->chunk;
        $index = ($index - 1 < 0) ? 0 : $index - 1;
        $guaranties = Cache::remember($cacheKey, 900, function () use ($cacheKey, $chunk, $index) {
            $items = Guaranty::select([
                'id',
                'name',
                'alias',
                'created_at',
                'updated_at'
            ])
                ->with(['image'])
                ->where('status', 'p')
                ->offset($index * $chunk)
                ->limit($chunk)
                ->distinct()
                ->get();
            foreach ($items as &$item) {
                $modified_at = $item->updated_at;
                $modified_at = $modified_at->tz('UTC')->toAtomString();
                $modified_at = str_replace('+00:00', '+04:30', $modified_at);
                $item->at = $modified_at;
            }
            return $items;
        });
        if (!$guaranties->count()) {
            abort(404);
        }
        return response()
            ->view('sitemap.guaranties', [
                'guaranties' => $guaranties,
            ])
            ->header('Content-Type', 'text/xml');
    }
}
