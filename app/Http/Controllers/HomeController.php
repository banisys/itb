<?php

namespace App\Http\Controllers;

use App\Helpers\Helper;
use App\Lib\Traits\GetActiveSellersCountTrait;
use App\Lib\Traits\GetCategoriesTrait;
use App\Lib\Traits\GetGuarantiesTrait;
use App\Lib\Traits\GetNewProductsTrait;
use App\Lib\Traits\GetPricesListLinksTrait;
use App\Lib\Traits\GetTopProductsTrait;
use App\Lib\Traits\GetSellersProductsUpdatesTrait;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use App\Models\Product;
use App\Models\Page;
use App\Models\Seller;
use App\Models\Setting;
use App\Helpers\ModuleHelper;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use App\Models\Price;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * Class HomeController
 * @package App\Http\Controllers
 */
class HomeController extends SiteController
{

    use GetCategoriesTrait;
    use GetActiveSellersCountTrait;
    use GetPricesListLinksTrait;
    use GetTopProductsTrait;
    use GetNewProductsTrait;
    use GetSellersProductsUpdatesTrait;
    use GetGuarantiesTrait;

    /**
     * Create a new controller instance.
     *
     * @return void
     */

    /**
     * @return RedirectResponse
     */
    public function home(): RedirectResponse
    {
        if (Auth::check()) {
            $user = Auth::user();
            if ($user->group == 'admin' || $user->group == 'seller' || $user->group == 'user') {
                return redirect()->route($user->group . '.index');
            } else {
                return redirect()->route('site.index');
            }
        } else {
            return redirect()->route('site.index');
        }
    }

    /**
     * @param Request $request
     * @return RedirectResponse
     */
    public function agreement(Request $request): RedirectResponse
    {
        $user = auth()->user();
        if ($user && $user->role_id == 2) {
            User::find($user->id)->update(['agreement' => 1]);
            return redirect()->route('seller.index');
        } else {
            return back();
        }
    }


    /**
     * @return View|LengthAwarePaginator
     */
    public function forbiden():View|LengthAwarePaginator
    {
        // Get route
        $route = Route::current();

        // get cache_key
        $params = [];
        $cache_key = URL::signedRoute('forbiden', $params);

        $i = Auth::user()->role_id;
        if ($i == 2) {
            $route_uri = 'seller';
        } elseif ($i == 3) {
            $route_uri = 'user';
        } else {
            $route_uri = 'login';
        }

        // Load page component
        $data = Cache::remember($cache_key, 900, function () use ($cache_key, $route, $route_uri) {

            // Load page
            $page = Page::where('route_uri', $route_uri)->first();
            if (!$page)
                return null;

            // Load modules
            $modules = ModuleHelper::categoizeModulesByPosition($page, $route);

            // Return
            return [
                'page' => $page,
                'modules' => $modules,
            ];
        });

        if (!$data)
            abort(404);

        // This needed for filtering only modules for current user and by random
        $data['modules'] = ModuleHelper::filterModules($data['modules']);

        // component_data, modules_data
        return view('forbiden', $data);
    }

    /**
     * @param Request $request
     * @return View|LengthAwarePaginator
     *
     * @deprecated
     */
    public function index(Request $request): View|LengthAwarePaginator
    {
        // Get route
        $route = Route::current();

        // get cache_key
        $params = [];
        $cache_key = URL::signedRoute('site.index', $params);

        // Load page component
        // Home page cache time is equal to price cache time
        $data = Cache::remember($cache_key, 900, function () use ($cache_key, $route) {
            // Load page
            $page = Page::where('route_uri', $route->uri)->first();
            if (!$page)
                return null;

            // Load modules
            $modules = ModuleHelper::categoizeModulesByPosition($page, $route);

            // Return
            return [
                'page' => $page,
                'modules' => $modules,
            ];
        });

        if (!$data)
            abort(404);

        // Load updated sellers products prices
        $sellers = Cache::remember($cache_key . '-price', 900, function () {
            $items = DB::table('api_prices')
                ->select('user_id')
                ->orderBy('updated_at', 'desc')
                ->where('status', 'p')
                ->take(8)
                ->distinct()
                ->get();

            $sellers = new Collection();
            foreach ($items as $i => $item) {
                $seller = Seller::where('user_id', $item->user_id)->first();
                if ($seller) {
                    $sellers->push($seller);
                }
            }
            // 2019-10-14

            foreach ($items as $i => $item) {
                $key = $sellers->search(function ($seller, $key) use ($item) {
                    return $seller->user_id == $item->user_id;
                });

                $item->id = $sellers[$key]->id;
                $item->alias = $sellers[$key]->alias;
                $item->store_name = $sellers[$key]->store_name;
                $item->products = [];

                foreach ($sellers[$key]->updatedProducts as $j => $product) {
                    $img = $product->images[0] ?? null;
                    $item->products[$j] = new \stdClass();
                    $item->products[$j]->caption = $product->name;
                    $item->products[$j]->link = $product->link;
                    $item->products[$j]->url = $img ? $img->url['small'] : '';
                    $item->products[$j]->title = $img ? ($img->title ? $img->title : $product->title) : '';
                    $item->products[$j]->alt = $img ? ($img->alt ? $img->alt : $product->name) : '';
                    $item->products[$j]->robots = $product->robots;
                    $price = $product->prices()->where('user_id', $sellers[$key]->user_id)->first();
                    $item->products[$j]->price = $price ? round((float)$price->amount) : 0;
                }
            }
            return $items;
        });


        $data['sellers'] = $sellers;


        // This needed for filtering only modules for current user and by random
        $data['modules'] = ModuleHelper::filterModules($data['modules']);

        // Canonical
        $data['canonical'] = Str::lower(route('site.index', []));

        //dd($data);

        $data['categories'] = $this->getCategories();
        $data['active_sellers_count'] = $this->getActiveSellersCount();


        // component_data, modules_data
        return view('site.index-new', $data);
    }


    /**
     * @param Request $request
     * @return View|LengthAwarePaginator
     */
    public function morevisitedProducts(Request $request): View|LengthAwarePaginator
    {
        // Get route
        $route = Route::current();

        // get cache_key
        $params = [
            'page' => (integer)$request->input('page', 1),
        ];
        $cache_key = URL::signedRoute('site.morevisited.products', $params);

        // Load page component
        $data = Cache::remember($cache_key, 900, function () use ($cache_key, $route) {
            // Load page
            $page = Page::where('route_uri', $route->uri)->first();
            if (!$page)
                return null;

            // Load products
            $per_page = Setting::get('front.perpage', 20);

            $product_ids = array_map(function ($p) {
                return $p['id'];
            }, Product::select('id')
                ->where('status', 'p')
                ->orderBy('clicks', 'desc')
                ->take(250)
                ->get()->toArray());

            $products = Product::select('id', 'name', 'title', 'robots')
                ->where('status', 'p')
                ->orderBy('clicks', 'desc')
                ->whereIn('id', $product_ids)
                ->paginate($per_page);

            // SEO
            $page->page_title = $page->page_title ? $page->page_title : $page->name;
            $page->page_title .= ' - ' . __('ITBazar');

            // Load modules
            $modules = ModuleHelper::categoizeModulesByPosition($page, $route);

            return [
                'page' => $page,
                'products' => $products,
                'modules' => $modules,
            ];
        });


        if (!$data)
            abort(404);


        // Load prices
        $data['products'] = Cache::remember($cache_key . '-price', 900, function () use ($data) {
            foreach ($data['products'] as $i => $product) {
                $product->maxPrice;
                $product->minPrice;
                if ($product->image)
                    $product->image->url;
            }

            return $data['products'];
        });


        // This needed for filtering only modules for current user and by random
        $data['modules'] = ModuleHelper::filterModules($data['modules']);

        // Canonical
        $data['canonical'] = Str::lower(route('site.morevisited.products', []));

        // component_data, modules_data
        return view('morevisitedProducts', $data);
    }

    /**
     * @param Request $request
     * @return View|LengthAwarePaginator
     */
    public function newsProducts(Request $request): View|LengthAwarePaginator
    {
        // Get route
        $route = Route::current();

        // get cache_key
        $params = [
            'page' => (integer)$request->input('page', 1),
        ];
        $cache_key = URL::signedRoute('site.news.products', $params);


        // Load page component
        $data = Cache::remember($cache_key, 900, function () use ($cache_key, $route) {
            // Load page
            $page = Page::where('route_uri', $route->uri)->first();
            if (!$page)
                return null;


            // Load products
            $per_page = Setting::get('front.perpage', 20);

            $product_ids = array_map(function ($p) {
                return $p['id'];
            }, Product::select('id')
                ->where('status', 'p')
                ->orderBy('created_at', 'desc')
                ->take(250)
                ->get()->toArray());

            $products = Product::select('id', 'name', 'title', 'robots')
                ->where('status', 'p')
                ->orderBy('created_at', 'desc')
                ->whereIn('id', $product_ids)
                ->paginate($per_page);

            // SEO
            $page->page_title = $page->page_title ? $page->page_title : $page->name;
            $page->page_title .= ' - ' . __('ITBazar');

            // Load modules
            $modules = ModuleHelper::categoizeModulesByPosition($page, $route);

            return [
                'page' => $page,
                'products' => $products,
                'modules' => $modules,
            ];
        });

        if (!$data)
            abort(404);

        // Load prices
        $data['products'] = Cache::remember($cache_key . '-price', 900, function () use ($data) {
            foreach ($data['products'] as $i => $product) {
                $product->maxPrice;
                $product->minPrice;
                if ($product->image)
                    $product->image->url;
            }

            return $data['products'];
        });


        // This needed for filtering only modules for current user and by random
        $data['modules'] = ModuleHelper::filterModules($data['modules']);

        // Canonical
        $data['canonical'] = Str::lower(route('site.news.products'));

        $data['categories'] = $this->getCategories();
        $data['active_sellers_count'] = $this->GetActiveSellersCount();
        $data['guaranties_count'] = $this->GetGuarantiesCount();

        // component_data, modules_data
        return view('newsProducts', $data);
    }


    /**
     * @param Request $request
     * @return View|LengthAwarePaginator
     */
    public function updatedProducts(Request $request): View|LengthAwarePaginator
    {
        // Get route
        $route = Route::current();

        // get cache_key
        $params = [
            'page' => (integer)$request->input('page', 1),
        ];
        $cache_key = URL::signedRoute('site.updated.products', $params);

        // Load page component
        $data = Cache::remember($cache_key, 900, function () use ($cache_key, $route) {
            // Load page
            $page = Page::where('route_uri', $route->uri)->first();
            if (!$page)
                return null;

            // SEO
            $page->page_title = $page->page_title ? $page->page_title : $page->name;
            $page->page_title .= ' - ' . __('ITBazar');

            // Load modules
            $modules = ModuleHelper::categoizeModulesByPosition($page, $route);

            return [
                'page' => $page,
                'modules' => $modules,
            ];
        });


        if (!$data)
            abort(404);


        // Load prices
        $products = Cache::remember($cache_key . '-price', 900, function () use ($data) {

            $per_page = Setting::get('front.perpage', 20);

            $price_ids = array_map(function ($p) {
                return $p['id'];
            }, Price::select('id')
                ->where('status', 'p')
                ->orderBy('updated_at', 'desc')
                ->distinct()
                ->take(80)
                ->get()->toArray());


            return Product::select('api_products.id', 'api_products.name', 'api_products.title', 'api_products.robots')
                ->join('api_prices', 'api_prices.product_id', '=', 'api_products.id')
                ->where('api_products.status', 'p')
                ->whereIn('api_prices.id', $price_ids)
                ->groupBy('api_products.id')
                ->orderBy('api_prices.updated_at', 'desc')
                ->paginate($per_page);
        });


        $data['products'] = $products;


        // This needed for filtering only modules for current user and by random
        $data['modules'] = ModuleHelper::filterModules($data['modules']);

        // Canonical
        $data['canonical'] = Str::lower(route('site.updated.products'));

        $data['categories'] = $this->getCategories();
        $data['active_sellers_count'] = $this->getActiveSellersCount();

        // component_data, modules_data
        return view('updatedProducts', $data);
    }


    /**
     * @param $id
     * @return RedirectResponse|Redirector|void
     */
    public function post($id)
    {
        $ret = DB::table('api_newpost_oldpost')->where('old_id', $id)->first();

        if ($ret && $ret->redirect) {
            return redirect($ret->redirect, 301);
        } else {
            abort('404');
        }
    }

    /**
     * @param $id
     * @return RedirectResponse|Redirector|void
     */
    public function page($id)
    {
        $ret = DB::table('api_redirects')->where('request', 'sa_' . $id . '.aspx')->first();

        if ($ret && $ret->destination) {
            return redirect(URL::to('/') . '/' . $ret->destination, 301);
        } else {
            abort('404');
        }
    }

    /**
     * @param $id
     * @return RedirectResponse|Redirector|void
     */
    public function page1($id)
    {
        $ret = DB::table('api_redirects')->where('request', '_' . $id . '.aspx')->first();

        if ($ret && $ret->destination) {
            return redirect(URL::to('/') . '/' . $ret->destination, 301);
        } else {
            abort('404');
        }
    }

    /**
     * @param $id
     * @return RedirectResponse|Redirector|void
     */
    public function category($id)
    {
        $ret = DB::table('api_redirects')->where('request', 'ang_' . $id . '.aspx')->first();


        if ($ret && $ret->destination) {
            return redirect(URL::to('/') . '/' . $ret->destination, 301);
        } else {
            abort('404');
        }
    }

    /**
     * @param Request $request
     * @return RedirectResponse|Redirector
     */
    public function hire(Request $request): Redirector|RedirectResponse
    {
        return redirect(route('site.careers.index'), 301);
    }

    /**
     * @param Request $request
     * @return View
     */
    public function deals(Request $request): View
    {
        // get cache_key
        $params = [];
        $cache_key = URL::signedRoute('site.deals', $params);


        // Canonical
        $canonical = Str::lower(route('site.deals'));

        $data = [
            'canonical' => $canonical,
            'categories' => $this->getCategories(),
            'active_sellers_count' => $this->getActiveSellersCount(),
            'guaranties_count' => $this->getGuarantiesCount(),
        ];

        return $this->_page($request, $cache_key, $data);
    }

    /**
     * @param Request $request
     * @return View
     */
    public function termsOfService(Request $request): View
    {
        // get cache_key
        $params = [];
        $cache_key = URL::signedRoute('site.terms-of-service', $params);

        // Canonical
        $canonical = Str::lower(route('site.terms-of-service'));
        $user = Auth::user();
        $show = false;
        if ($user && $user->role_id == 2 && !$user->agreement) {
            $show = true;
        }
        $data = [
            'canonical' => $canonical,
            'categories' => $this->getCategories(),
            'active_sellers_count' => $this->getActiveSellersCount(),
            'guaranties_count' => $this->getGuarantiesCount(),
            'show' => $show
        ];


        return $this->_page($request, $cache_key, $data);
    }

    public function contact(Request $request): View
    {
        // get cache_key
        $params = [];
        $cache_key = URL::signedRoute('site.contact', $params);

        // Canonical
        $canonical = Str::lower(route('site.contact'));

        $data = [
            'canonical' => $canonical,
            'categories' => $this->getCategories(),
            'active_sellers_count' => $this->getActiveSellersCount(),
        ];

        return $this->_page($request, $cache_key, $data);
    }

    /**
     * @param Request $request
     * @return View
     */
    public function seo(Request $request): View
    {
        // get cache_key
        $params = [];
        $cache_key = URL::signedRoute('site.seo', $params);

        // Canonical
        $canonical = Str::lower(route('site.seo'));

        $data = [
            'canonical' => $canonical,
            'categories' => $this->getCategories(),
            'active_sellers_count' => $this->getActiveSellersCount(),
            'guaranties_count' => $this->GetGuarantiesCount(),
        ];

        return $this->_page($request, $cache_key, $data);
    }


    /**
     * @param Request $request
     * @return View
     */
    public function about(Request $request): View
    {
        // get cache_key
        $params = [];
        $cache_key = URL::signedRoute('site.about', $params);

        // Canonical
        $canonical = Str::lower(route('site.about'));

        $data = [
            'canonical' => $canonical,
            'categories' => $this->getCategories(),
            'active_sellers_count' => $this->getActiveSellersCount(),
            'guaranties_count' => $this->getGuarantiesCount(),
        ];

        return $this->_page($request, $cache_key, $data);
    }

    /**
     * @param Request $request
     * @return View
     */
    public function contact1(Request $request): View
    {
        // get cache_key
        $params = [];
        $cache_key = URL::signedRoute('site.contact1', $params);


        // Canonical
        $canonical = Str::lower(route('site.contact1'));

        $data = [
            'canonical' => $canonical,
            'categories' => $this->getCategories(),
            'active_sellers_count' => $this->getActiveSellersCount(),
            'guaranties_count' => $this->getGuarantiesCount(),
        ];

        return $this->_page($request, $cache_key, $data);
    }

    /**
     * @param Request $request
     * @return View
     */
    public function announce(Request $request): View
    {
        // get cache_key
        $params = [];
        $cache_key = URL::signedRoute('site.announce', $params);


        // Canonical
        $canonical = Str::lower(route('site.announce'));

        $data = [
            'canonical' => $canonical,
            'categories' => $this->getCategories(),
            'active_sellers_count' => $this->getActiveSellersCount(),
            'guaranties_count' => $this->getGuarantiesCount(),
        ];

        return $this->_page($request, $cache_key, $data);
    }


    /**
     * @param Request $request
     * @return View
     */
    public function comments(Request $request): View
    {
        // get cache_key
        $params = [];
        $cache_key = URL::signedRoute('site.comments', $params);

        // Canonical
        $canonical = Str::lower(route('site.comments'));

        $data = [
            'canonical' => $canonical,
            'categories' => $this->getCategories(),
            'active_sellers_count' => $this->getActiveSellersCount(),
        ];

        return $this->_page($request, $cache_key, $data);
    }

    /**
     * @param Request $request
     * @return View
     */
    public function terms(Request $request): View
    {
        // get cache_key
        $params = [];
        $cache_key = URL::signedRoute('site.terms', $params);

        // Canonical
        $canonical = Str::lower(route('site.terms'));

        $data = [
            'canonical' => $canonical,
            'categories' => $this->getCategories(),
            'active_sellers_count' => $this->getActiveSellersCount(),
            'guaranties_count' => $this->getGuarantiesCount(),
        ];

        return $this->_page($request, $cache_key, $data);
    }

    /**
     * @return View
     */
    protected function _page(Request $request, $cache_key, $mergeData = []): View
    {
        // Get route
        $route = Route::current();

        // Load page component
        $data = Cache::remember($cache_key, 900, function () use ($cache_key, $route) {
            // Load page
            $page = Page::where('route_uri', $route->uri)->first();
            if (!$page)
                return null;

            // Load modules
            $modules = ModuleHelper::categoizeModulesByPosition($page, $route);

            // SEO
            $page->page_title .= ' - ' . __('ITBazar');

            // Return
            return [
                'page' => $page,
                'modules' => $modules,
            ];
        });

        if (!$data)
            abort(404);


        // This needed for filtering only modules for current user and by random
        $data['modules'] = ModuleHelper::filterModules($data['modules']);

        $data['route'] = $route;
        $user = Auth::user();
        if ($user) {
            $data['user'] = $user;
        }

        $end = microtime(true);


        // component_data, modules_data
        return view('page', $data, $mergeData);
    }

    /**
     * @param Request $request
     * @return mixed|string
     */
    public function callerId(Request $request): mixed
    {
        //return '';
        $number = $request->input('number', null);

        // 09133263618, 989133263618 9133263618 => 9133263618
        // 02188933959, 982188933959, 2188933959, 88933959 => 88933959

        if (stripos($number, '0') === 0) {
            if (stripos($number, '09') === 0) {
                $number = mb_substr($number, 1);
            } else {
                $number = mb_substr($number, 3);
            }
        } else {
            if (stripos($number, '9') === false) {
                if (mb_strlen($number) === 10) {
                    $number = mb_substr($number, 2);
                }
            }
        }

        if (stripos($number, '98') === 0) {
            $number = mb_substr($number, 2);
        }

        // First search in seller table
        $seller = seller::select('id', 'user_id', 'store_name')
            ->whereHas('user', function ($query) use ($number) {
                $query
                    ->select('id', 'name')
                    ->where('mobile', 'like', '%' . $number . '%');
            })
            ->orWhere('tel', 'like', '%' . $number . '%')
            ->orWhere('fax', 'like', '%' . $number . '%')
            ->first();

        if ($seller) {
            return $seller->id . '-' . $seller->store_name;
        }

        // Now search in user table
        $user = User::select('id', 'name')
            ->with([
                'seller' => function ($query) {
                    $query
                        ->select('id', 'user_id', 'store_name');
                }
            ])
            ->where('mobile', 'like', '%' . $number . '%')
            ->first();

        $name = '';
        if ($user) {
            if ($user->seller) {
                $name = $user->seller->id . '-' . $user->seller->store_name;
            } else {
                $name = $user->name;
            }
        }

        return $name;
    }

    /**
     * @param Request $request
     * @return View
     */
    public function app(Request $request): View
    {
        $data = Cache::remember('site.app', 900, function () {
            // Get route
            $route = Route::current();

            return [
                'active_sellers_count' => $this->getActiveSellersCount(),
                'route_name' => $route->getName(),
            ];
        });

        $data['is_desktop'] = Helper::device('isDesktop');

        return view('site.app', $data);
    }

}
