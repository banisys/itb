<?php

namespace App\Helpers;

use App\Models\LinkCategory;
use App\Models\Menu;
use App\Models\Page;
use App\Models\Moduleposition;
use App\Models\Price;
use App\Models\Product;
use App\Models\Seller;
use App\Models\Setting;
use App\Models\Widget;
use Exception;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use App\Models\Module;
use App\Models\BannerService;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Illuminate\Routing\Route;

class ModuleHelper
{

    protected static $page = null;
    protected static $category = null;
    protected static $product = null;
    protected static $route = null;

    /**
     * @param Page $page
     * @param Route|null $route
     * @param Category|null $category
     * @param Product|null $product
     * @return array
     */
    public static function categoizeModulesByPosition(Page $page, Route $route = null, Category $category = null, Product $product = null): array
    {
        self::init($page, $route, $category, $product);

        $result = [];

        $withQuery = [
            'widget' => function ($query) {
                $query->select(['id', 'module_id', 'widgettype_id', 'params', 'content']);
            },
            'widget.widgettype' => function ($query) {
                $query->select(['id', 'name']);
            },
            'moduleposition' => function ($query) {
                $query->select(['id', 'name', 'label', 'capacity', 'code']);
            },
            'image' => function ($query) {
                $query->select(['id', 'fileable_id', 'fileable_type', 'path', 'title', 'alt', 'link', 'link_target', 'rel', 'type']);
            },
            'bannerService' => function ($query) {
                $query->select(['id', 'user_id', 'title', 'start_at', 'end_at', 'active']);
            },
            'bannerService.user' => function ($query) {
                $query->select(['id']);
            },
            'bannerService.user.seller' => function ($query) {
                $query->select(['id', 'user_id', 'store_name']);
            },
            'image.fileable' => function ($query) {
                $query
                    ->select(['id', 'moduleposition_id', 'ordering', 'roles', 'banner_service_id'])
                    ->morphWith(['Ap\Module' => ['image' => function ($query) {
                        $query->select(['id', 'fileable_id', 'fileable_type', 'path', 'title', 'alt', 'link', 'link_target', 'rel', 'type']);
                    }]]);
            },
            'image.fileable.widget' => function ($query) {
                $query->select(['id', 'module_id', 'widgettype_id', 'params']);
            },
            'image.fileable.bannerService' => function ($query) {
                $query->select(['id', 'user_id', 'title', 'start_at', 'end_at', 'active']);
            },
        ];

        $modules = $page
            ->modules()
            ->select(['id', 'moduleposition_id', 'ordering', 'roles', 'banner_service_id'])
            ->with($withQuery)
            ->where('status', 'p')
            ->orderBy('ordering', 'asc')
            ->get();

        foreach ($modules as $i => $module) {
            if ($module->widget) {
                $module->widget->data = self::loadData($module->widget);
            } else if ($module->bannerService) {
                //dd($module);
                $module->bannerService->data = self::loadBannerData($module);
            }
        }

        for ($i = 1; $i <= 31; $i++) {
            $result['position-' . $i] = $modules->filter(function ($module, $key) use ($i) {
                return ($module->moduleposition->name == 'position-' . $i);
            });
        }

        if (!in_array($page->route_uri, [
            'price-list_{category_id}_{category_alias}.aspx',
            'price-list_{category_id}_{brand_id}_{categorybrand_aliases}.aspx',
            'allprice_{product_id}_{product_aliases}.aspx'
        ])) {
            if ($category) {
                $modules1 = $category
                    ->modules()
                    ->select(['id', 'moduleposition_id', 'ordering', 'roles', 'banner_service_id'])
                    ->with($withQuery)
                    ->where('status', 'p')
                    ->orderBy('ordering', 'asc')
                    ->get();


                foreach ($modules1 as $i => $module) {
                    if ($module->widget) {
                        $module->widget->data = self::loadData($module->widget);
                    } else if ($module->bannerService) {
                        $module->data = $module->bannerService->data = self::loadBannerData($module);
                    }
                }

                for ($i = 1; $i <= 31; $i++) {

                    if ($product != null && $i == 17) {
                        $temp = new Collection();
                    } else {
                        $temp = $modules1->filter(function ($module, $key) use ($i) {
                            return ($module->moduleposition->name == 'position-' . $i);
                        });
                    }

                    $result['position-' . $i] = $result['position-' . $i]->merge($temp);
                }
            }
        } else if (in_array($page->route_name, ['site.category.prices', 'site.category.brand.prices'])) {
            if ($category) {
                $modules1 = $category
                    ->modules1()
                    ->select(['id', 'moduleposition_id', 'ordering', 'roles', 'banner_service_id'])
                    ->with($withQuery)
                    ->where('status', 'p')
                    ->orderBy('ordering', 'asc')
                    ->get();

                foreach ($modules1 as $i => $module) {
                    if ($module->widget) {
                        $module->widget->data = self::loadData($module->widget);
                    } else if ($module->bannerService) {
                        $module->bannerService->data = self::loadBannerData($module);
                    }
                }

                for ($i = 1; $i <= 31; $i++) {

                    if ($product != null && $i == 17) {
                        $temp = new Collection();
                    } else {
                        $temp = $modules1->filter(function ($module, $key) use ($i) {
                            return ($module->moduleposition->name == 'position-' . $i);
                        });
                    }

                    $result['position-' . $i] = $result['position-' . $i]->merge($temp);
                }
            }
        }

        return $result;
    }


    /**
     * @param Page $page
     * @param Route|null $route
     * @param Category|null $category
     * @param Product|null $product
     */
    protected static function init(Page $page, Route $route = null, Category $category = null, Product $product = null): void
    {
        if (!self::$page)
            self::$page = $page;

        if (!self::$route)
            self::$route = $route;

        if (!self::$category)
            self::$category = $category;

        if (!self::$product)
            self::$product = $product;
    }

    /**
     * @param Widget $widget
     * @return mixed
     */
    protected static function loadData(Widget $widget): mixed
    {
        $cache_key = 'module.' . $widget->module_id . '.modules';
        $method = str_replace('.', '_', $widget->widgettype->name);

        $cachetime_price = (int)Setting::get('cachetime.price');
        $cachetime_module = (int)Setting::get('cachetime.module');

        $i = $widget->widgettype->name;
        if ($i == 'breadcrumb') {
            $data = self::$method($widget);
        } elseif ($i == 'sellers') {
            $data = Cache::remember($cache_key, $cachetime_price, function () use ($widget, $cache_key, $method) {
                return self::$method($widget);
            });
        } else {
            $data = Cache::remember($cache_key, $cachetime_module, function () use ($widget, $cache_key, $method) {
                return self::$method($widget);
            });
        }

        return $data;
    }

    /**
     * @param Module $module
     * @return mixed
     */
    protected static function loadBannerData(Module $module): mixed
    {
        $cache_key = 'module.' . $module->id . '.modules';
        return Cache::remember($cache_key, 900, function () use ($module, $cache_key) {
            return self::banner($module);
        });
    }

    /**
     * menu
     *
     * @param Widget $widget
     * @return array[]
     */
    protected static function menu(Widget $widget): array
    {
        $menu = Menu::find($widget->params->menu_id);
        $items = [];

        if ($menu) {
            $items = $menu->children()->orderBy('ordering', 'asc')->get();

            foreach ($items as $i => $item) {
                foreach ($item->children as $j => $item1) {
                    foreach ($item1->children as $k => $item2) {
                        $item2->children;
                    }
                }
            }
        }
        return ['items' => $items];
    }

    /**
     * @param array $modules
     * @return array
     */
    public static function filterModules(Array $modules): array
    {
        $temp = [];
        $user = Auth::user();

        // First filter by role_id
        if ($user)
            $role_id = $user->role_id;
        else
            $role_id = 4;

        foreach ($modules as $position => $items) {
            $modules[$position] = $items->filter(function ($module, $key) use ($role_id) {
                return in_array($role_id, $module->roles);
            });

            // Random slideshow
            foreach ($items as $i => $m) {
                if ($m->widget && $m->widget->widgettype) {
                    if ($m->widget->widgettype->name == 'slideshow') {
                        $temp = $m->widget->data;
                        shuffle($temp['items']);
                        $m->widget->data = $temp;
                    } elseif ($m->widget->widgettype->name == 'specialsuggestion') {

                        $temp = $m->widget->data;
                        $temp['items'] = $temp['items']->shuffle();
                        $m->widget->data = $temp;
                    }
                }
            }
        }

        // Now with only banners, separate fixes and randoms
        $bannerPositions = Moduleposition::get('banner');
        // separate fixes and randoms in a collection
        $separateFunction = function (Collection $collection) {
            $fixes = [];
            $randoms = [];
            foreach ($collection as $i => $m) {
                if ($m->ordering === 0) {
                    // random
                    $randoms[] = $m;
                } else {
                    // fix
                    $fixes[] = $m;
                }
            }

            return [$fixes, $randoms];
        };

        foreach ($bannerPositions as $i => $bannerPosition) {
            $index = $bannerPosition->name;
            $pm = $modules[$index];

            list($fixes, $randoms) = $separateFunction($pm);

            $temp[$index] = new Collection();
            for ($j = 0; $j < $bannerPosition->capacity; $j++) {
                if (isset($fixes[$j]))
                    $temp[$index]->push($fixes[$j]);
            }

            $n = $bannerPosition->capacity - $temp[$index]->count();

            if (count($randoms) > 0 && $n > 0) {
                shuffle($randoms);

                for ($k = 0; $k < $n; $k++) {
                    if (isset($randoms[$k])) {
                        $temp[$index]->push($randoms[$k]);
                    }
                }
            }

        }

        $result = [];
        foreach ($modules as $name => $m) {
            if (isset($temp[$name])) {
                $result[$name] = $temp[$name];
            } else {
                $result[$name] = $modules[$name];
            }
        }

        return $result;
    }

    /**
     * menu.user
     *
     * @param Widget $widget
     * @return array[]
     */
    protected static function menu_user(Widget $widget): array
    {
        return self::menu($widget);
    }

    /**
     * menu.main
     *
     * @param Widget $widget
     * @return array[]
     */
    protected static function menu_main(Widget $widget): array
    {
        $menu = self::menu($widget);
        $active_sellers_count = Seller::where('status', 'a')
            ->whereNotNull('alias')
            ->count();
        foreach ($menu['items'] as $i => $item) {
            if ($item->link == '_16.aspx' || $item->name == 'مراکز فروش') {
                $item->name = 'مراکز فروش' . ' ( ' . $active_sellers_count . ' )';
            }
        }

        return $menu;
    }

    /**
     * menu.simple
     *
     * @param Widget $widget
     * @return array[]
     */
    protected static function menu_simple(Widget $widget): array
    {
        return self::menu($widget);
    }

    /**
     * @param Widget $widget
     * @return array
     */
    protected static function specialsuggestion(Widget $widget): array
    {
        $items = $widget->specialSuggestions()
            ->select('id', 'widget_id', 'button1', 'button2', 'button1_link', 'button2_link',
                'price', 'price_with_discount', 'status', 'end_at')
            ->with([
                'image' => function ($query) {
                    $query->select('id', 'fileable_id', 'fileable_type', 'path', 'link');
                }
            ])
            ->where('status', 'p')
            ->get();

        foreach ($items as $i => &$item) {
            $item->end_at_en = Helper::toGregorian($item->end_at);
            $item->analytics = [
                'Green' => parse_url($item->button1_link)['host'] . '-Green',
                'Orange' => parse_url($item->button2_link)['host'] . '-Orange',
                'Image' => $item->image ? parse_url($item->image->link)['host'] . '-Image' : '',
            ];

            $item->button1_link = $item->link_title;
            $item->button2_link = $item->link_owner;
            if ($item->image) {
                $item->image->link = $item->link_image;
                $item->title = $item->image->title ? $item->image->title : '';
            }
        }

        return ['items' => $items];
    }

    /**
     * @param Widget $widget
     * @return array
     */
    protected static function categories(Widget $widget): array
    {
        $categories = Category::select('id', 'name', 'parent_id', '_lft', '_rgt', 'icon')->where('status', 'p')
            ->orderBy('ordering', 'asc')
            ->get()
            ->toTree();

//        foreach ($categories as $i => $category) {
//            $category->link;
//            if ($category->image)
//                $category->image->url;
//
//            foreach ($category->children as $j => $child) {
//                $child->link;
//            }
//        }
        return ['categories' => $categories];
    }

    /**
     * categories.menu
     *
     * @param Widget $widget
     * @return array
     */
    protected static function categories_menu(Widget $widget): array
    {
        return self::categories($widget);
    }

    /**
     * categories.tree
     *
     * @param Widget $widget
     * @return array
     */
    protected static function categories_tree(Widget $widget): array
    {
        return self::categories($widget);
    }

    /**
     * html
     *
     * @param Widget $widget
     * @return array
     */
    protected static function html(Widget $widget): array
    {
        return ['content' => $widget->content];
    }

    /**
     * @param Widget $widget
     * @return array
     */
    protected static function html_javascript(Widget $widget): array
    {
        return self::html($widget);
    }

    /**
     * slideshow
     *
     * @param Widget $widget
     * @return array
     */
    protected static function slideshow(Widget $widget): array
    {
        $items = $widget->module->images;

        $temp = [];
        foreach ($items as $i => $item) {
            $temp[$i] = new \stdClass();
            $temp[$i]->url = $item->url;
            $temp[$i]->link = $item->link;
            $temp[$i]->title = $item->title;
            $temp[$i]->alt = $item->alt;
            $temp[$i]->link_target = $item->link_target;
            $temp[$i]->rel = $item->rel;

            $urlInfo = $temp[$i]->link;
            $temp[$i]->analytics = isset($urlInfo['host']) ? 'SliderURL=' . $urlInfo['host'] : '';
        }
        $items = $temp;

        return [
            'items' => $items
        ];
    }

    /**
     * links
     *
     * @param Widget $widget
     * @return array
     */
    protected static function links(Widget $widget): array
    {
        $linkCategory = LinkCategory::find($widget->params->category_id);
        $items = [];

        if ($linkCategory)
            $items = $linkCategory->links('pagination::bootstrap-4')->orderBy('ordering', 'asc')->get();

        return ['items' => $items];
    }

    /**
     * products
     *
     * @param Widget $widget
     * @return array
     */
    protected static function products(Widget $widget): array
    {
        $sort_field = $widget->params->sort_field;
        $sort_direction = $widget->params->sort_direction;
        $count = $widget->params->count;

        $products = Product::select('id', 'name', 'title', 'robots')
            ->with('images')
            ->where('status', 'p')
            ->orderBy($sort_field, $sort_direction)
            ->take($count)
            ->get();

        $temp = [];
        foreach ($products as $i => $item) {
            $img = $item->images[0] ?? null;
            $temp[$i] = new \stdClass();
            $temp[$i]->caption = $item->name;
            $temp[$i]->link = $item->link;
            $temp[$i]->url = $img ? $img->url['small'] : '';
            $temp[$i]->title = $img ? ($img->title ? $img->title : $item->title) : '';
            $temp[$i]->alt = $img ? ($img->alt ? $img->alt : $item->name) : '';
            $temp[$i]->robots = $item->robots;
        }
        return ['items' => $temp];
    }

    /**
     * @param Widget $widget
     * @return array
     * @throws Exception
     */
    protected static function sellers(Widget $widget): array
    {
        $count = (integer)$widget->params->count;

        // Get $count top sellers
        $items = DB::table('api_prices')
            ->select('user_id')
            ->orderBy('updated_at', 'desc')
            ->where('status', 'p')
            ->take($count)
            ->distinct()
            ->get();

        $sellers = new Collection();
        foreach ($items as $i => $item) {
            $seller = Seller::with(['user.city.state', 'user.latestPrice'])
                ->where('user_id', $item->user_id)->first();
            if ($seller) {
                $sellers->push($seller);
            }
        }
        foreach ($items as $i => $item) {
            $key = $sellers->search(function ($seller, $key) use ($item) {
                return $seller->user_id == $item->user_id;
            });
            $item->updated_at = Helper::formatLastUpdate($sellers[$key]->user->latestPrice->updated_at);
            $item->id = $sellers[$key]->id;
            $item->name = $sellers[$key]->store_name;
            $item->state = $sellers[$key]->user->city->state->name;
            $item->link = $sellers[$key]->link;
        }

        return ['items' => $items];
    }

    /**
     * @param Module $module
     * @return array
     */
    protected static function banner(Module $module): array
    {
        $image = $module->image;
        $urlInfo = parse_url(URL::full());
        $store = $module->bannerService ? $module->bannerService->user : null;

        $analytics = [
            'id' => $store ? $store->seller->id : null,
            'store_name' => $store ? $store->seller->store_name : null,
            'position' => $module->moduleposition->label,
            'url' => isset($urlInfo['path']) ? str_replace('.aspx', '', $urlInfo['path']) : '',
        ];

        return [
            'analytics' => join('-', $analytics),
            'image' => $image
        ];
    }

    /**
     * @param Widget $widget
     * @return array|array[]
     */
    protected static function articles(Widget $widget): array
    {
        $fields = [
            'wp' => 1,
            'count' => 4, //$widget->params->count,
            'links' => 0, //$widget->params->links,
            'sortfield' => 'post_date', //$widget->params->sortfield,
            'sortdirection' => 'desc', //$widget->params->sortdirection,
            'showdescription' => 1, //$widget->params->showdescription,
            'descriptionlength' => 100, //$widget->params->descriptionlength,
        ];
        foreach ($fields as $n => &$v) {
            $v = $n . '=' . $v;
        }
        $fields = join('&', $fields);
        if ($_SERVER['REMOTE_ADDR'] == '127.0.0.1') {
            $url = 'https://www.itbazar.com/html/news';
        } else {
            $url = route('site.html.news');
        }
        $url = $url . '?' . $fields;

        $curl = function ($url) {
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            //curl_setopt($ch, CURLOPT_USERPWD, "trgdhsm:Jhdm6457@sh");
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            $ret = curl_exec($ch);
            curl_close($ch);

            return $ret;
        };

        for ($i = 0; $i < 3; $i++) {
            $ret = $curl($url);
            if ($ret) {
                break;
            }
        }

        if ($ret) {
            $ret = json_decode($ret);
        } else {
            return ['posts' => [], 'links' => []];
        }
        $posts = $ret->posts ?? [];

        // Correct image width and height
        $imageWidth = $widget->params->imagewidth;
        $imageHeight = $widget->params->imageheight;
        foreach ($posts as $i => $post) {
            $post->image = str_replace('88x46', $imageWidth . 'x' . $imageHeight, $post->image);
        }

        return ['posts' => $posts, 'links' => $ret ? $ret->links : []];
    }

    /**
     * breadcrumb
     *
     * @param Widget $widget
     * @return array
     */
    protected static function breadcrumb(Widget $widget): array
    {
        return Helper::breadcrumb($widget, self::$route, self::$page, self::$category, self::$product);
    }

    /**
     * @param Page $page
     * @param Route|null $route
     * @param Category|null $category
     * @param Product|null $product
     * @return array
     * @deprecated
     */
    public static function getAll(Page $page, Route $route = null, Category $category = null, Product $product = null): array
    {
        if (!self::$page)
            self::$page = $page;

        if (!self::$route)
            self::$route = $route;

        if (!self::$category)
            self::$category = $category;

        if (!self::$product)
            self::$product = $product;

        if (Auth::check())
            $role_id = Auth::user()->role_id;
        else {
            if (self::$page->type) {
                    $role_id = 4;
            }
        }

        if ($route) {
            $cache_key = $route->action['as'] . '.role.' . $role_id . '.modules';
            if ($category)
                $cache_key = $route->action['as'] . '.' . $category->id . '.role.' . $role_id . '.modules';
        } else
            $cache_key = $page->type . '.role.' . $role_id . '.modules';

        $result = Cache::remember($cache_key, 900, function () use ($cache_key, $role_id, $page, $category) {
            // Get modules and banner_services by page
            $page_modules = $page->modules;
            $page_banner_services = $page->bannerservices;

            // Get modules and banner_services by category
            $category_modules = new Collection();
            $category_banner_services = new Collection();
            if ($category) {
                $category_modules = $category->modules;
                $category_banner_services = $category->bannerservices;
            }

            // Filter only published and by role_id items
            $ms = $page_modules->merge($category_modules);
            $bs = $page_banner_services->merge($category_banner_services);
            $modules = new Collection();
            $bannerServices = new Collection();;

            foreach ($ms as $i => $m) {
                if ($m->status === 'p' && in_array($role_id, array_map(function ($r) {
                        return $r['id'];
                    }, $m->roles->toArray())))
                    $modules->push($m);
            }
            foreach ($bs as $i => $b) {
                if ($b->status === 'p' && in_array($role_id, array_map(function ($r) {
                        return $r['id'];
                    }, $b->roles->toArray())))
                    $bannerServices->push($b);
            }

            // attach modules to positions
            $result = [];
            foreach (self::$positions as $i => $position) {
                $result[$position] = [];

                foreach ($bannerServices as $j => $m) {
                    if ($m->position == $position)
                        $result[$position][] = $m;
                }

                foreach ($modules as $j => $m) {
                    if ($m->position == $position)
                        $result[$position][] = $m;
                }
            }

            return $result;
        });

        // get modules data
        foreach (self::$positions as $i => $position) {
            foreach ($result[$position] as $j => $m) {
                if (isset($m->type))
                    $method = str_replace('.', '_', $m->type);
                else
                    $method = 'html';

                $m->data = self::$method($m, $cache_key);
            }
        }

        return $result;
    }


    /**
     * @param string $module_type
     * @return array
     * @deprecated
     */
    public static function getParams(string $module_type = 'html'): array
    {
        $result = ['css_class' => '', 'show_title' => 0, 'link_title' => ''];

        switch ($module_type) {
            case 'menu.user':
            case 'menu.main':
            case 'menu.footer':
            case 'menu.categories':
                $result['menu_id'] = '';
                break;
            case 'links':
                $result['category_id'] = '';
                break;
            case 'html':
            default:
        }

        return $result;
    }

}

