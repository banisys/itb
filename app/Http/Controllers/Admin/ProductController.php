<?php

namespace App\Http\Controllers\Admin;

use App\Events\ProductEvent;
use App\Helpers\Helper;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Api\V1\SellerPanel\EssentialMethods;
use App\Http\Controllers\DestroyableTrait;
use App\Http\Controllers\PublishableTrait;
use App\Http\Requests\Admin\FileRequest;
use App\Http\Requests\Admin\ProductRequest;
use App\Lib\Crawler;
use App\Lib\Dom;
use App\Lib\Traits\SearchTrait;
use App\Models\Category;
use App\Models\CFieldProduct;
use App\Models\Comment;
use App\Models\Faq;
use App\Models\File;
use App\Models\Price;
use App\Models\Product;
use App\Models\ProductAccessing;
use App\Models\ProductBot;
use App\Models\ProductDescription;
use App\Models\ProductTemp;
use App\Models\Redirect;
use App\Models\SbProduct;
use App\Models\Seller;
use App\Models\SellerProduct;
use App\Models\Setting;
use App\Models\User;
use App\Models\Violation;
use Carbon\Carbon;
use Exception;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\Routing\ResponseFactory;
use Illuminate\Contracts\View\Factory;
use Illuminate\Foundation\Application;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Class ProductController
 * @package App\Http\Controllers\Admin
 */
class ProductController extends AdminController
{

    use DestroyableTrait, PublishableTrait, SearchTrait;

    protected $model = 'App\Models\Product';
    protected $route = 'admin.products';

    public function getDuplicateJoining(Request $request): Application|\Illuminate\Contracts\View\View|Factory|Response|\Illuminate\Contracts\Foundation\Application|ResponseFactory
    {
        if ($request->wantsJson()) {
            $data = $request->only('product_id_1', 'product_id_2');
            $product_1 = Product::with(['brand', 'category', 'user', 'updater', 'productDescription', 'images', 'prosAndCons', 'faqs'])->findOrFail($data['product_id_1']);
            $product_2 = Product::with(['brand', 'category', 'user', 'updater', 'productDescription', 'images', 'prosAndCons', 'faqs'])->findOrFail($data['product_id_2']);
            return response(['product1' => $product_1, 'product2' => $product_2]);
        } else {
            // Check authorization
            $this->authorize('duplicate-joining', $this->model);
            return view($this->route . '.duplicate-joining');
        }
    }

    /**
     * @param Request $request
     * @return \Illuminate\Contracts\Foundation\Application|ResponseFactory|Application|Response|void
     */
    public function duplicateJoining(Request $request)
    {
        try {
            DB::beginTransaction();
            $product_1 = Product::findOrFail($request['product_id_1']);
            $product_2 = Product::findOrFail($request['product_id_2']);
            $details = isset($request->all()['details']) ? $request->all()['details'] : null;
            $pro_and_con_ids = isset($request->all()['pro_and_con_ids']) ? $request->all()['pro_and_con_ids'] : null;
            $explain = isset($request->all()['explain']) ? $request->all()['explain'] : null;
            $attrs_id = isset($request->all()['attrs']['attrs_id']) ? $request->all()['attrs']['attrs_id'] : null;
            $faq_ids = isset($request->all()['faq']['faq_ids']) ? $request->all()['faq']['faq_ids'] : null;

            /**
             * prices
             */
            $prices_1 = $product_1->prices()->get();
            $prices_2 = $product_2->prices()->get();
            $user_ids = array_intersect($prices_1->pluck('user_id')->toArray(), $prices_2->pluck('user_id')->toArray());
            foreach ($user_ids as $user_id) {
                $price_1 = $prices_1->where('user_id', $user_id)->first();
                $price_2 = $prices_2->where('user_id', $user_id)->first();
                if ($price_1->updated_at > $price_2->updated_at) {
                    $price_2->delete();
                } else {
                    $price_1->delete();
                }
            }
            Price::where('product_id', $request['product_id_2'])->update([
                'product_id' => $request['product_id_1']
            ]);

            /**
             * images <= selected
             */
            $image_ids = $request->all()['images']['image_ids'];
            $deleted_images_1 = $product_1->images()->whereNotIn('id', $image_ids)->get();
            $deleted_images_2 = $product_2->images()->whereNotIn('id', $image_ids)->get();
            if (count($deleted_images_1)) {
                foreach ($deleted_images_1 as $image) {

                    $image->delete();
                }
            }
            if (count($deleted_images_2)) {
                foreach ($deleted_images_2 as $image) {
                    $image->delete();
                }
            }
            File::whereIn('id', $image_ids)->update([
                'fileable_id' => $request['product_id_1']
            ]);


            /**
             * comments <= both
             */
            Comment::where('commentable_id', $request['product_id_2'])->
            where('commentable_type', 'product')->
            update(['commentable_id' => $request['product_id_1']]);


            /**
             * bookmarkedUsers <= both
             */
            DB::table('api_user_product_bookmark')->
            where('product_id', $request['product_id_2'])->
            update(['product_id' => $request['product_id_1']]);


            /**
             * faq
             */
            if ($faq_ids) {
                Faq::whereIn('product_id', [$request['product_id_1'], $request['product_id_2']])->
                whereNotIn('id', $faq_ids)->delete();
                Faq::where('product_id', $request['product_id_2'])->
                update([
                    'product_id' => $request['product_id_1']
                ]);
            }


            /**
             * prosAndCons
             */
            if ($pro_and_con_ids) {
                DB::table('api_pros_and_cons')->
                whereIn('product_id', [$request['product_id_1'], $request['product_id_2']])->
                whereNotIn('id', $pro_and_con_ids)->delete();
                DB::table('api_pros_and_cons')->where('product_id', $request['product_id_2'])->
                update([
                    'product_id' => $request['product_id_1']
                ]);
            }

            /**
             * attrs
             */
            if ($request['product_id_1'] !== $attrs_id) {
                $attrs = CFieldProduct::where('product_id', $request['product_id_1'])->get();
                foreach ($attrs as $attr) {
                    $attr->cFieldValues()->sync([]);
                    $attr->delete();
                }
                CFieldProduct::where('product_id', $request['product_id_2'])->update([
                    'product_id' => $request['product_id_1']
                ]);
            } else {
                $attrs = CFieldProduct::where('product_id', $request['product_id_2'])->get();
                foreach ($attrs as $attr) {
                    $attr->cFieldValues()->sync([]);
                    $attr->delete();
                }
            }

            /**
             * sbProducts
             */
            SbProduct::where('product_id', $request['product_id_2'])->update([
                'product_id' => $request['product_id_1']
            ]);


            /**
             * productDescription
             */
            if ($explain && $explain['product_description_id']) {
                $description = ProductDescription::find($explain['product_description_id']);
                if ($description) {
                    if ((int)$request['product_id_1'] !== $description->product_id) {
                        $product_1->productDescription()->delete();
                        $description->update([
                            'product_id' => $request['product_id_1']
                        ]);
                    } else {
                        $product_2->productDescription()->delete();
                    }
                } else {
                    $product_2->productDescription()->delete();
                }
            } else {
                $product_2->productDescription()->delete();
            }

            /**
             * product
             */
            $product_1->update([
                //<====> details
                'category_id' => $details['category_id'] ?? $product_1->category_id,
                'brand_id' => $details['brand_id'] ?? $product_1->brand_id,
                'name' => $details['name'] ?? $product_1->name,
                'status' => $details['status'] ?? $product_1->status,
                'part_number' => $details['part_number'] ?? $product_1->part_number,
                'title' => $details['title'] ?? $product_1->title,
                'source_link' => $details['source_link'] ?? $product_1->source_link,
                //<====> explain
                'page_title' => $explain['page_title'] ?? $product_1->page_title,
                'meta_description' => $explain['meta_description'] ?? $product_1->meta_description,
                'robots' => $explain['robots'] ?? $product_1->robots,
                //<====> general
                'clicks' => $product_1->clicks + $product_2->clicks,
                'users_score_average' => ($product_1->users_score_average + $product_2->users_score_average) / 2,
                'users_score_count' => $product_1->users_score_count + $product_2->users_score_count,
                'score_5_count' => $product_1->score_5_count + $product_2->score_5_count,
                'score_4_count' => $product_1->score_4_count + $product_2->score_4_count,
                'score_3_count' => $product_1->score_3_count + $product_2->score_3_count,
                'score_2_count' => $product_1->score_2_count + $product_2->score_2_count,
                'score_1_count' => $product_1->score_1_count + $product_2->score_1_count,
            ]);

            $product_2->update(['product_id' => null]);

            /**
             * redirect
             */
            Redirect::create([
                'request' => 'p_' . $product_2->id . '.aspx',
                'destination' => 'p_' . $product_1->id . '.aspx'
            ]);

            $product_2->delete();
            DB::commit();
        } catch (Exception $e) {
            DB::rollback();
            return \response(['error' => $e->getMessage()], 500);
        }
    }


    private function calculateSeoRate(array $product): int
    {
        $score = 0;
        $maxScore = 3;

        if (!empty($product['page_title'])) {
            $score += 1;
        }

        if (!empty($product['meta_keywords'])) {
            $score += 1;
        }

        if (!empty($product['meta_description'])) {
            $score += 1;
        }

        // تبدیل به درصد
        return intval(($score / $maxScore) * 100);
    }


    /**
     * مپ کردن پارامترها
     */
    private function mapToSearchParams(array $params): array
    {
        $mapped = [];
        // page, per_page, q
        $mapped['page'] = $params['page'] ?? 1;
        $mapped['per_page'] = $params['per_page'] ?? 24;
        $mapped['q'] = $params['q'] ?? null;
        $mapped['sorting_side'] = 'admin_base';
        // sorting_type ← sort
        if (!empty($params['sort'])) {
            [$col, $dir] = explode('|', $params['sort']);
            $mapped['sorting_type'] = match ($col . '|' . $dir) {
//                'clicks|desc' => 'popular',
                'id|asc', 'created_at|asc' => 'oldest',
                'id|desc', 'created_at|desc' => 'newest',
                default => 'most_relevant',
            };
        }
        // category
        if (!empty($params['parent_category_id'])) {
            $mapped['parent_category_id'] = $params['parent_category_id'];
        }
        if (!empty($params['category_id'])) {
            $mapped['category_id'] = $params['category_id'];
        }
        // brand
        if (!empty($params['brand_id'])) {
            $mapped['brand_id'] = $params['brand_id'];
        }
        //existence
        $mapped['existence'] = (isset($params['has_price']) && $params['has_price'] === "1") ? 'true' : 'false';
        $mapped['get_filters'] = "false";
        // robots
        if (!empty($params['robots'])) {
            $mapped['robots'] = $params['robots'];
        }
        // part_number
        if (!empty($params['part_number'])) {
            $mapped['part_number'] = $params['part_number'];
        }
        // status
        if (!empty($params['status'])) {
            $mapped['status'] = $params['status'];
        }
        // created_by
        if (!empty($params['created_by'])) {
            $mapped['created_by'] = $params['created_by'];
        }
        return $mapped;
    }


    public
    function index(Request $request)
    {
        // Check authorization
        $this->authorize('_list', $this->model);
        if ($request->wantsJson()) {
            if ($request->search_engine === 'elastic_base') {
                $inputParams = $request->all();
                $searchParams = $this->mapToSearchParams($inputParams);
                $results = $this->getProducts(new Request($searchParams))['products'];
                $elasticProducts = $results['data'];
                $ids = collect($elasticProducts)->pluck('id')->toArray();
                $productsQuery = Product::select(
                    'id', 'category_id', 'brand_id', 'name', 'title', 'page_title',
                    'meta_keywords', 'meta_description', 'status', 'clicks',
                    'users_score_average', 'users_score_count',
                    'created_at', 'updated_at', 'created_by', 'updated_by',
                    'robots', 'user_id', 'product_id'
                )
                    ->with([
                        'category:id,name,parent_id,_lft,_rgt',
                        'brand:id,name',
                        'creator:id,name',
                        'updater:id,name',
                    ])
                    ->withCount(['prices', 'nonzeroPrices', 'comments'])
                    ->whereIn('id', $ids);
                $products = $productsQuery->get()->keyBy('id');
                $finalProducts = collect($elasticProducts)->map(function ($item) use ($products) {
                    $product = $products->get($item['id']);
                    if ($product) {
                        if ($product->image) {
                            $product->image->url;
                        }
                        $product->append('seo_rate');
                        return $product;
                    }
                    return null;
                })->filter()->values();
                $results['data'] = $finalProducts;
                return response()->json($results);
            } else {
                list($col, $dir) = explode('|', $request->input('sort', 'id|asc'));
                $q = $request->input('q', null);
                $s = $request->input('s', null);
                $seller_product_id = $request->input('seller_product_id', null);
                $status = $request->input('status', null);
                $category_id = $request->input('category_id', null);
                $parent_category_id = $request->input('parent_category_id', null);
                $brand_id = $request->input('brand_id', null);
                $created_by = $request->input('created_by', null);
                $user_id = $request->input('user_id', null);
                $robots = $request->input('robots', null);
                $has_price = $request->input('has_price', null);
                $has_archive = $request->input('has_archive', null);
                $seo = $request->input('seo', null);
                $per_page = Setting::get('back.perpage', 20);
                $products = Product::select('id', 'category_id', 'brand_id', 'name', 'title', 'page_title',
                    'meta_keywords', 'meta_description', 'status', 'clicks', 'users_score_average',
                    'users_score_count', 'created_at', 'updated_at', 'created_by', 'updated_by', 'robots',
                    'user_id', 'product_id')
                    ->with([
                        'category' => function ($query) {
                            $query->select('id', 'name', 'parent_id', '_lft', '_rgt');
                        },
                        'brand' => function ($query) {
                            $query->select('id', 'name');
                        },
                        'creator' => function ($query) {
                            $query->select('id', 'name');
                        },
                        'updater' => function ($query) {
                            $query->select('id', 'name');
                        },
                    ])
                    ->withCount(['prices', 'nonzeroPrices', 'comments'])
                    ->searchId($q)
                    ->search($q)
                    // Archive products
                    ->where('status', '<>', 'a')
                    ->where(function ($query) use ($status) {
                        if ($status !== null) {
                            $query->where('status', $status);
                        }
                    })
                    ->where(function ($query) use ($category_id) {
                        if ($category_id !== null) {
                            $category_ids = array_map(function ($c) {
                                return $c['id'];
                            }, Category::descendantsAndSelf($category_id)->toArray());

                            $query->whereIn('category_id', $category_ids);
                        }
                    })
                    ->where(function ($query) use ($parent_category_id) {
                        if ($parent_category_id !== null) {
                            $category_ids = array_map(function ($c) {
                                return $c['id'];
                            }, Category::descendantsAndSelf($parent_category_id)->toArray());

                            $query->whereIn('category_id', $category_ids);
                        }
                    })
                    ->where(function ($query) use ($brand_id) {
                        if ($brand_id !== null) {
                            $query->where('brand_id', $brand_id);
                        }
                    })
                    ->where(function ($query) use ($created_by) {
                        if ($created_by !== null) {
                            $query->where('created_by', $created_by);
                        }
                    })
                    ->where(function ($query) use ($robots) {
                        if ($robots !== null) {
                            $query->where('robots', $robots);
                        }
                    })
                    ->where(function ($query) use ($user_id) {
                        if ($user_id !== null) {
                            $query->where('user_id', $user_id);
                        }
                    })
                    ->where(function ($query) use ($has_price) {
                        if ($has_price !== null) {
                            if ($has_price == '0') {
                                $query->whereDoesntHave('nonzeroPrices');
                            } else {
                                $query
                                    ->whereHas('nonzeroPrices');
                            }
                        }
                    })
                    ->where(function ($query) use ($seo) {
                        if ($seo !== null) {
                            switch ($seo) {
                                case 'h':
                                    $query
                                        ->whereNotNull('page_title')
                                        ->whereNotNull('meta_keywords')
                                        ->whereNotNull('meta_description');
                                    break;
                                case 'm':
                                    $query
                                        ->whereNotNull('page_title')
                                        ->where(function ($query) {
                                            $query
                                                ->orWhere(function ($query) {
                                                    $query
                                                        ->whereNull('meta_description')
                                                        ->whereNull('meta_keywords');
                                                })
                                                ->orWhere(function ($query) {
                                                    $query
                                                        ->whereNull('meta_description')
                                                        ->whereNotNull('meta_keywords');
                                                })
                                                ->orWhere(function ($query) {
                                                    $query
                                                        ->whereNotNull('meta_description')
                                                        ->whereNull('meta_keywords');
                                                });
                                        });
                                    break;
                                case 'l':
                                    $query
                                        ->whereNull('page_title');
                                    break;
                            }
                        }
                    })
                    ->orderBy($col, $dir)
                    ->paginate($per_page);
                foreach ($products as $i => $product) {
                    if ($product->image) {
                        $product->image->url;
                    }
                    $product->append('seo_rate');
                }
                return $products;
            }
        }
        $allbrands = DB::table('api_brand_category')
            ->select('api_brands.id AS value', 'api_brand_category.category_id', 'api_brands.name AS text')
            ->leftJoin('api_brands', 'api_brands.id', '=', 'api_brand_category.brand_id')
            ->orderBy('api_brands.name', 'asc')
            //->groupBy('api_brands.id')
            ->get();
        $allcategories = Category::select('id AS value', 'name AS text')->whereNull('parent_id')->orderBy('name', 'asc')->get();
        $allsubcategories = Category::select('id AS value', 'name AS text', 'parent_id')->whereNotNull('parent_id')->get();
        $alloperators = User::select('id AS value', 'name AS text')
            ->whereHas('role', function ($query) {
                $query->where('is_operator', 1);
            })
            ->orderBy('active', 'desc')
            ->orderBy('name', 'asc')
            ->get();
        return view($this->route . '.index',
            [
                'user' => Auth::user(),
                'allbrands' => $allbrands,
                'allcategories' => $allcategories,
                'allsubcategories' => $allsubcategories,
                'alloperators' => $alloperators,
            ]);
    }


    /**
     * @param null $item
     * @return array
     */
    protected
    function loadMergeData($item = null): array
    {
        // Get all categories
        $allcategories = Category::select('id', 'name', 'parent_id', '_lft', '_rgt')->get()->toTree();
        $allbrands = DB::table('api_brand_category')
            ->select('api_brands.id AS value', 'api_brand_category.category_id', 'api_brands.name AS text')
            ->leftJoin('api_brands', 'api_brands.id', '=', 'api_brand_category.brand_id')
            ->orderBy('api_brands.name', 'asc')
            ->get();

        $user = Auth::user();


        // cfields and cfields_value
        $cfields = [];
        $cfields_value = [];
        if ($item) {
            $category = Category::findOrFail($item->category_id);
            $cfields_value = $item->cfields;
            $cfields = $category->cfields;
        }


        $canCompleteSellerProduct = false;
        if ($item && $item->status === 'p' && $item->robots === 'index, follow') {
            $sellerProduct = SellerProduct::where('product_id', $item->id)
                ->where('status', 'assigned')
                ->where('admin_id', $user->id)
                ->first();
            if ($sellerProduct) {
                $canCompleteSellerProduct = true;
            }
        }

        return [
            'allcategories' => $allcategories,
            'allbrands' => $allbrands,
            'cfields' => $cfields,
            'cfields_value' => $cfields_value,
            'user' => $user,
            'canCompleteSellerProduct' => $canCompleteSellerProduct,
            'seller' => ($item && $item->user) ? $item->user->seller : null,
        ];
    }


    /**
     * @return array|View
     * @throws AuthorizationException
     */
    public
    function create(): array|View
    {
        list($data, $mergeData) = parent::create1();

        return view($this->route . '.create', $data, $mergeData);
    }


    /**
     * @param $id
     * @return array|View|RedirectResponse
     * @throws AuthorizationException
     */
    public
    function edit($id): array|View|RedirectResponse
    {
        list($data, $mergeData) = parent::edit1($id);

        // check permissions
        $this->authorize('onlyown', $data['product']);

        return view($this->route . '.edit', $data, $mergeData);
    }

    /**
     * @param ProductRequest $request
     * @return RedirectResponse
     * @throws AuthorizationException
     */
    public
    function store(ProductRequest $request): RedirectResponse
    {
        // Check authorization
        $this->authorize('create', $this->model);

        // Get request data
        $data = $request->only('category_id', 'brand_id', 'name', 'title', 'source_link', 'part_number',
            'page_title', 'meta_description', 'description', 'pics_description',
            'pics_page_title', 'pics_meta_keywords', 'pics_meta_description', 'status', 'robots', 'seller_id');
        $user = Auth::user();
        if ($user->cant('status', $this->model)) {
            unset($data['status']);
        }

        $check_unique_products = Product::where('title', $data['title'])
            ->orWhere('name', $data['name'])
            ->pluck('id')->toArray();
        if ($check_unique_products) {
            $text = implode(', ', $check_unique_products);
            return redirect()->back()
                ->with('danger', "نام یا نام انگلیسی محصول تکراری است. شناسه های محصول تکراری $text");
        }

        $seller = Seller::find((integer)$data['seller_id']);
        if (!$seller) {
            return redirect()->back()
                ->with('danger', __('Please enter a valid name for created for field!'));
        }
        unset($data['seller_id']);
        $data['user_id'] = $seller->user_id;

        // Set creator and updater
        $data['created_by'] = $data['updated_by'] = Auth::user()->id;

        // Check robots behavior
        $data['robots'] = 'noindex, follow';

        // Remove ShiftJ in Persian.
        $data['name'] = str_replace('ـ', '', $data['name']);

        // set product alias
        $data['alias'] = str_replace(' ', '_', $data['name']);

        $data['meta_keywords'] = $data['name'] . ',' . $data['title'] . ',قیمت ' . $data['name'] . ',قیمت ' . $data['title'];
        // SEO
        $data = Product::checkSeo($data);

        // Create object
        $product = Product::create($data);

        // Create product_description
        ProductDescription::create([
            'product_id' => $product->id,
            'description' => $data['description'] ?? null,
            'pics_description' => $data['pics_description'] ?? null,
        ]);

        // event log
        event(new ProductEvent($product, 'created'));

        // Add product to seller panel
        $ret = Helper::addProductsToSellerPanel([$product->id], $seller->id);
        if ($ret['success'] === false) {
            return $this->redirect($request, $product->id, true)->with('danger', $ret['message']);
        }

        return $this->redirect($request, $product->id, true);
    }

    /**
     * @param ProductRequest $request
     * @param $id
     * @return RedirectResponse
     * @throws AuthorizationException
     */
    public
    function update(ProductRequest $request, $id): RedirectResponse
    {
        // load model
        $product = Product::findOrFail($id);

        // check permissions
        $this->authorize('update', $this->model);
        $this->authorize('onlyown', $product);

        // Get request data
        $data = $request->only('category_id', 'brand_id', 'name', 'title', 'source_link', 'part_number',
            'page_title', 'meta_description', 'description', 'pics_description',
            'pics_page_title', 'pics_meta_keywords', 'pics_meta_description', 'status',
            //'cfields',
            'robots', 'seller_id',
            'complete_seller_product'
        );

        // Remove ShiftJ in Persian.
        $data['name'] = str_replace('ـ', '', $data['name']);
        $data['alias'] = str_replace(' ', '_', $data['name']);

        $check_unique_products = Product::where(function ($query) use ($product) {
            $query->where('id', '!=', $product->id);
        })->where(function ($query) use ($data) {
            $query->orWhere('title', $data['title'])
                ->orWhere('name', $data['name']);
        })
            ->pluck('id')->toArray();
        if ($check_unique_products) {
            $text = implode(', ', $check_unique_products);
            return redirect()->back()
                ->with('danger', "نام یا نام انگلیسی محصول تکراری است. شناسه های محصول تکراری $text");
        }
        $user = Auth::user();
        if ($user->cant('status', $this->model) || $product->status === 'a') {
            unset($data['status']);
        }

        if ($user->cant('seller-change', $this->model)) {
            unset($data['seller_id']);
        } else {
            $seller = Seller::find((integer)$data['seller_id']);
            if (!$seller) {
                return redirect()->back()
                    ->with('danger', __('Please enter a valid name for created for field!'));
            }
            unset($data['seller_id']);
            $data['user_id'] = $seller->user_id;
        }

        // Update category id
        if ($product->category_id != $data['category_id']) {
            if ($product->cFields()->count()) {
                return redirect()->back()
                    ->with('danger', 'برای تغییر دسته بندی ها ابتدا از خالی بودن همه ی اتریبیوت های محصول اطمینان حاصل کنید!');
            }
            foreach ($product->images as $i => $file) {
                $topCategory = Helper::getTopParentCategory($product);
                $new_category = Category::findOrFail($data['category_id']);
                $newTopCategory = Helper::getTopParentCategory($new_category);

                if ($topCategory->id !== $newTopCategory->id) {
                    // Move all images from old directory to new one, and also update files table.
                    $oldpath = $file->path;
                    $newpath = str_replace($topCategory->slug . '/', $newTopCategory->slug . '/', $file->path);

                    //$file->move($oldpath, $newpath);
                    // todo
                }
            }
        }

        // Set creator and updater
        $data['updated_by'] = Auth::user()->id;

        // Check robots behavior
        if (isset($data['robots'])) {
            if (empty($data['description'])) {
                $data['robots'] = 'noindex, follow';
            } else {
                $data['robots'] = 'index, follow';
            }
        }

        if (!isset($data['robots'])) {
            $data['robots'] = 'noindex, follow';
        }
        $data['meta_keywords'] = $data['name'] . ',' . $data['title'] . ',قیمت ' . $data['name'] . ',قیمت ' . $data['title'];
        // SEO
        $data = Product::checkSeo($data);


        // Update product
        $product->update($data);

        // Create or update product_description
        $productDescription = ProductDescription::where('product_id', $product->id)->first();
        $productDescriptionData = [
            'product_id' => $product->id,
            'description' => $data['description'],
            'pics_description' => $data['pics_description'] ?? null,
        ];
        if ($productDescription) {
            $productDescription->update($productDescriptionData);
        } else {
            $productDescription = ProductDescription::create($productDescriptionData);
        }

        // event log
        if ($product->wasChanged() || $productDescription->wasChanged()) {
            event(new ProductEvent($product, 'updated'));
        }

        // complete seller product
        if (isset($data['complete_seller_product'])) {
            $user = Auth::user();
            $product->created_by = $user->id;
            $product->updated_by = $user->id;
            $product->save();
            $sellerproduct = $product->sellerProduct;
            $sellerproduct->delete();
        }

        // Return view
        return $this->redirect($request, $product->id);
    }


    /**
     * @return View
     * @throws AuthorizationException
     */
    public
    function createByBot(): View
    {
        // Check authorization
        $this->authorize('create', $this->model);

        // Get all categories
        $allcategories = Category::select('id', 'name', 'parent_id', '_lft', '_rgt')->get()->toTree();
        $allbrands = DB::table('api_brand_category')
            ->select('api_brands.id AS value', 'api_brand_category.category_id', 'api_brands.name AS text')
            ->leftJoin('api_brands', 'api_brands.id', '=', 'api_brand_category.brand_id')
            ->orderBy('api_brands.name', 'asc')
            ->get();


        return view($this->route . '.create-by-bot', [
            'allcategories' => $allcategories,
            'allbrands' => $allbrands
        ]);
    }


    /**
     * @param Request $request
     * @return JsonResponse
     */
    public
    function readByBot(Request $request): JsonResponse
    {
        $data = $request->only('category_id', 'brand_id', 'link');
        $parse = parse_url($data['link']);
        $domain = str_replace('www.', '', $parse['host']);

        $productbot = ProductBot::where('domain', $domain)->first();


        if ($productbot) {
            $category = Category::find($data['category_id']);
            $allcfields = $category->cFields()->orderBy('label')->get();

            $crawler = new Crawler();
            $resources = [['CURLOPT_URL' => $data['link']]];
            $resources = $crawler->multiCurl($resources);

            $dom = new Dom();
            if (!$resources[0]['Result']['error']) {
                $str = $resources[0]['Result']['return'];
                $dom->loadHTML($str);
                $name = $crawler->readContents($dom->find($productbot->name_selector), $productbot->utf8);
                $title = $crawler->readContents($dom->find($productbot->title_selector), $productbot->utf8);
                $cfields = $crawler->readContents($dom->find($productbot->cfield_selector), $productbot->utf8);

                return response()->json(['name' => $name, 'title' => $title, 'cfields' => $cfields, 'allcfields' => $allcfields], 200);
            } else {
                return response()->json($resources[0]['Result']['error'], 500);
            }
        } else {
            return response()->json('', 501);
        }

    }


    /**
     * @param ProductRequest $request
     * @return RedirectResponse
     * @throws AuthorizationException
     */
    public
    function storeByBot(ProductRequest $request): RedirectResponse
    {
        // Check authorization
        $this->authorize('create', $this->model);


        // Get request data
        $data = $request->only('category_id', 'brand_id', 'name', 'title', 'cfield_ids', 'cfield_values');
        $data['status'] = 'u';


        // Create object
        $product = Product::create($data);


        // Set cfields
        $data['cfields'] = [];
        foreach ($data['cfield_ids'] as $i => $id) {
            if ($id) {
                if (isset ($data['cfields'][$id])) {
                    $data['cfields'][$id] .= '، ' . $data['cfield_values'][$i];
                } else {
                    $data['cfields'][$id] = $data['cfield_values'][$i];
                }
            }
        }

        $cfields_value = [];
        foreach ($data['cfields'] as $id => $value) {
            $cfields_value[] = ['cfield_id' => $id, 'value' => $value ? $value : ''];
        }

        $product->cFields()->sync($cfields_value);


        return $this->redirect($request, $product->id, true);
    }


    /**
     * @param Request $request
     * @return View
     * @throws AuthorizationException
     */
    public
    function importFromCSV(Request $request): View
    {
        // Check authorization
        $this->authorize('create', $this->model);


        list($col, $dir) = explode('|', $request->input('sort', 'name|asc'));
        $q = $request->input('q', null);
        $per_page = 100;

        $temps = ProductTemp::orderBy($col, $dir)
            ->paginate($per_page);

        if ($request->wantsJson()) {
            return $temps;
        }


        return view($this->route . '.import-from-csv');
    }

    /**
     * @param FileRequest $request
     * @return JsonResponse
     */
    public
    function uploadCSV(FileRequest $request): JsonResponse
    {
        $csv = $request->file('csv');

        DB::table('api_products_temp')->truncate();

        $csv = fopen($csv, "r");
        $head = fgetcsv($csv, 0, "\t");
        $head = str_replace("\xEF\xBB\xBF", '', $head);

        $map2Fields = function ($data) use ($head) {
            $result = [];

            foreach ($head as $i => $field) {
                if ($data[$i])
                    $result[$field] = $data[$i];
                else
                    $result[$field] = null;
            }

            return $result;
        };

        while (($data = fgetcsv($csv, 0, "\t")) !== false) {

            $data = $map2Fields($data);
            if (count($data) >= 2) {
                DB::table('api_products_temp')->insert($data);
            }

        }
        fclose($csv);

        return response()->json([], 200);
    }

    /**
     * @param $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public
    function robotsIndex($id): JsonResponse
    {
        $model = $this->model;

        // Check authorization
        $this->authorize('update', $this->model);


        // Do not publish poduct that does not have any image or description is empty
        $product = Product::findOrFail($id);


        // Check description
        if (!$product->productDescription || ($product->productDescription && empty($product->productDescription->description))) {
            return response()->json(['message' => __('Please enter some description for this product!')], 500);
        }


        // Check images count
        if (!$product->images->count()) {
            return response()->json(['message' => __('Please upload some images for this product!')], 500);
        }


        // Update
        $product->update([
            'robots' => 'index, follow',
            'updated_by' => Auth::user()->id,
        ]);


        return response()->json([], 200);
    }

    /**
     * @param $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public
    function publish($id): JsonResponse
    {
        $product = Product::findOrFail($id);
        $model = $this->model;


        // check permissions
        $this->authorize('status', $model);
        $this->authorize('onlyown', $product);


        // Do not publish product that does not have any image or description is empty
        if ($product->status === 'u') {
            // Check description
            if (!$product->productDescription || ($product->productDescription && empty($product->productDescription->description))) {
                return response()->json(['message' => __('Please enter some description for this product!')], 500);
            }

            // Check images count
            if (!$product->images->count()) {
                return response()->json(['message' => __('Please upload some images for this product!')], 500);
            }
        }


        // update
        $product->update([
            'status' => ($product->status == 'p' ? 'u' : 'p'),
            'updated_by' => Auth::user()->id,
        ]);


        return response()->json([], 200);
    }

    /**
     * @param Request $request
     * @param $id
     * @return LengthAwarePaginator
     */
    public
    function prices(Request $request, $id): LengthAwarePaginator
    {

        list($col, $dir) = explode('|', $request->input('sort', 'id|asc'));
        $q = $request->input('q', null);
        $per_page = Setting::get('back.perpage', 20);


        return Price::with(['user.seller'])
            ->where(function ($query) use ($q) {
                if ($q !== null) {
                    if (stripos($q, 'id:') === 0) {
                        $query->where('id', (int)substr($q, 3));
                    } else {
                        $query
                            ->orWhere('store_name', 'like', '%' . $q . '%')
                            ->orWhere('website', 'like', '%' . $q . '%');
                    }
                }
            })
            ->where('product_id', $id)
            ->orderBy($col, $dir)
            ->paginate($per_page);
    }

    /**
     * @param Request $request
     * @param $id
     * @return JsonResponse
     */
    public
    function getName(Request $request, $id): JsonResponse
    {
        $product = Product::findOrFail($id);
        return response()->json(['id' => $id, 'name' => $product->name], 200);
    }

    /**
     * @param Request $request
     * @param $id
     * @return JsonResponse
     */
    public
    function transferPricesTo(Request $request, $id): JsonResponse
    {
        $srcProduct = Product::findOrFail($id);
        $dstProduct = Product::findOrFail((int)$request->input('product_id'));

        $blackListCount = 0;
        $whiteListCount = 0;
        foreach ($srcProduct->prices as $srcPrice) {
            if ($dstProduct->prices()->where('user_id', $srcPrice->user_id)->first()) {
                $srcPrice->delete();
                $blackListCount++;
            } else {
                $srcPrice->product_id = $dstProduct->id;
                $srcPrice->save();
                $whiteListCount++;
            }
        }

        return response()->json(['message' => __('<div>:whiteListCount Prices Transfered.</div><div>:blackListCount Prices removed.</div>',
            ['whiteListCount' => $whiteListCount, 'blackListCount' => $blackListCount])], 200);
    }

    /**
     * @param Request $request
     * @param $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public
    function disablePricing(Request $request, $id): JsonResponse
    {
        // Check authorization
        $this->authorize('delete', 'App\Models\Price');

        $product = Product::findOrFail($id);


        // delete violations
        Violation::whereHas('price.product', function ($query) use ($id) {
            $query->where('id', $id);
        })->delete();


        // delete prices
        Price::whereHas('product', function ($query) use ($id) {
            $query->where('id', $id);
        })->delete();


        $product->lock_pricing = 1;
        $product->save();

        return response()->json(['message' => 'قیمت گذاری روی این کالا غیر فعال شد!'], 200);
    }

    /**
     * @param Request $request
     * @param $id
     * @return JsonResponse
     */
    public
    function enablePricing(Request $request, $id): JsonResponse
    {
        $product = Product::findOrFail($id);
        $product->lock_pricing = 0;
        $product->save();
        return response()->json(['message' => 'قیمت گذاری روی این کالا فعال شد!'], 200);
    }

    /**
     * @param Request $request
     * @param $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public
    function readAttributesByBot(Request $request, $id): JsonResponse
    {
        // Check authorization
        $this->authorize('update', $this->model);
        $this->authorize('read-by-bot', 'App\Models\CField');

        $product = Product::findOrFail($id);

        if ($product->source_link) {
            $urlInfo = parse_url($product->source_link);
            $sources = [
                'Gsmarena\\AttributeReader' => 'www.gsmarena.com',
                //'readExample' => 'www.example.com'
            ];

            if (isset($urlInfo['host'])) {
                foreach ($sources as $readerClass => $url) {
                    if ($urlInfo['host'] == $url) {
                        $readerClass = 'App\\Lib\\Reader\\' . $readerClass;
                        $attributeReader = new $readerClass($product);
                        $attributeReader->read();

                        return response()->json(['message' => 'با موفقیت بروزرسانی شد!'], 200);
                    }
                }
            }

            return response()->json(['message' => 'در حال حاضر فقط لینک منبع از سایت ' . implode(' و ', $sources) . ' پشتیبانی می شود.'], 422);
        }

        return response()->json(['message' => 'لینک منبع یافت نشد!'], 404);
    }

    /**
     * @param $id
     * @return Response
     */
    public
    function prosAndCons($id): Response
    {
        $product = Product::findOrFail($id);
        return response([
            'pros' => $product->prosAndCons()->where('type', 'pro')->get(),
            'cons' => $product->prosAndCons()->where('type', 'con')->get(),
        ]);
    }

    /**
     * @param Request $request
     * @param $id
     * @return Response
     * @throws AuthorizationException
     */
    public
    function updateProsAndCons(Request $request, $id)
    {
        $product = Product::findOrFail($id);


        // check permissions
        $this->authorize('update', $this->model);
        $this->authorize('onlyown', $product);


        $product->prosAndCons()->delete();
        //Validator::make($request->all(), ['cons.*.reason' => 'required | max: 191', 'pros.*.reason' => 'required'])->validate();
        foreach ($request->cons as $con) {
            if ($con['reason']) {
                $product->prosAndCons()->create([
                    'reason' => $con['reason'],
                    'type' => 'con'
                ]);
            }
        }
        foreach ($request->pros as $pro) {
            if ($pro['reason']) {
                $product->prosAndCons()->create([
                    'reason' => $pro['reason'],
                    'type' => 'pro'
                ]);
            }
        }
        return response(['message' => 'done']);
    }

    /**
     * @param Request $request
     * @param $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public
    function changeAccessing(Request $request, $id): JsonResponse
    {
        // check permissions
        $this->authorize('change-accessing', $this->model);

        $user_id = (int)$request->input('user_id', null);

        if ($user_id && !ProductAccessing::where('product_id', $id)->where('user_id', $user_id)->count()) {
            ProductAccessing::create([
                'product_id' => $id,
                'user_id' => $user_id,
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
            ]);
        }

        return response()->json(['message' => 'دسترسی به این کالا برای کاربر مورد نظر فعال شد.'], 200);
    }

}
