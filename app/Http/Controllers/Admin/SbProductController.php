<?php

namespace App\Http\Controllers\Admin;

use App\Events\PriceEvent;
use App\Events\SbProductEvent;
use App\Http\Controllers\AdminController;
use App\Http\Requests\Admin\SbProductRequest;
use App\Lib\Traits\GetUserTrait;
use App\Models\Brand;
use App\Models\Category;
use App\Models\CrawlResource;
use App\Models\GCfield;
use App\Models\Guaranty;
use App\Models\Price;
use App\Models\Product;
use App\Models\ProductDescription;
use App\Models\SbBot;
use App\Models\SbCategory;
use App\Models\SbProduct;
use App\Models\SbRejectCause;
use App\Models\Setting;
use App\Models\User;
use App\Services\Crawler\CrawlerService;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\View\View;

/**
 * Class SbProductController
 * @package App\Http\Controllers\Admin
 */
class SbProductController extends AdminController
{
    use GetUserTrait;

    public $model = 'App\Models\SbProduct';

    /**
     * @param Request $request
     * @return View|LengthAwarePaginator
     * @throws AuthorizationException
     */
    public function index(Request $request): View|LengthAwarePaginator
    {
        // Check authorization
        $this->authorize('_list', $this->model);
        if ($request->wantsJson()) {
            list($col, $dir) = explode('|', $request->input('sort', 'id|asc'));
            $per_page = $request->input('per_page', 20);
            $per_page = $per_page ?? Setting::get('back.perpage', 20);
            $query = $this->prepareQuery($request);
            return $query
                ->orderBy($col, $dir)
                ->paginate($per_page);
        }
        $allSbCategories = SbCategory::select(['id AS value', 'name AS text', 'user_id'])->orderBy('name', 'asc')->get();
        $allGuaranties = Guaranty::select(['id', 'name'])->orderBy('name', 'asc')->get();
        $route = Route::current();
        $status = $request->input('status', null);
        $state = $request->input('state', null);
        $store_id = $request->input('store_id', null);
        $allBrands = DB::table('api_brand_category')
            ->select('api_brands.id AS value', 'api_brand_category.category_id', 'api_brands.name AS text')
            ->leftJoin('api_brands', 'api_brands.id', '=', 'api_brand_category.brand_id')
            ->orderBy('api_brands.name', 'asc')
            //->groupBy('api_brands.id')
            ->get();
        $allCategories = Category::select('id AS value', 'name AS text')->whereNull('parent_id')->orderBy('name', 'asc')->get();
        $allSubcategories = Category::select('id AS value', 'name AS text', 'parent_id')->whereNotNull('parent_id')->get();
        return view(
            'admin.sb-products.index',
            [
                'user' => Auth::user(),
                'allSbCategories' => $allSbCategories,
                'allGuaranties' => $allGuaranties,
                'route' => $route,
                'status' => $status,
                'state' => $state,
                'store_id' => $store_id,
                'allBrands' => json_encode($allBrands),
                'allCategories' => json_encode($allCategories),
                'allSubcategories' => json_encode($allSubcategories),
            ]
        );
    }

    /**
     * @param Request $request
     * @return mixed
     */
    private function prepareQuery(Request $request): mixed
    {
        $q = $request->input('q', null);
        $state_status_select = $request->input('state_status_select', null);
        $store_id = $request->input('store_id', null);
        $sb_category_id = $request->input('sb_category_id', null);


        return SbProduct::select([
            'id',
            'user_id',
            'title',
            'product_id',
            'status',
            'permalink',
            'thumbnail_filename',
            'regular_price',
            'sale_price',
            'attributes',
            'select',
            'state',
            'create_join_check',
            'crawl_last_date'
        ])
            ->with([
                'user' => function ($query) {
                    $query->select(['id']);
                },
                'user.bot' => function ($query) {
                    $query->select(['id', 'user_id', 'cms']);
                },
                'user.seller' => function ($query) {
                    $query->select(['id', 'user_id', 'store_name', 'website']);
                },
                'product' => function ($query) {
                    $query->select(['id', 'name', 'creator_sys', 'user_id']);
                },
                'sbCategories' => function ($query) {
                    $query->select(['id', 'name']);
                },
                'sbRejectCauses' => function ($query) {
                    $query->select(['sb_product_id', 'text', 'type', 'created_at'])->orderBy('id', 'desc');
                },
                'logs' => function ($query) {
                    $query->select(['loggable_type', 'event', 'loggable_id', 'old_data', 'user_id', 'new_data', 'created_at'])->orderBy('id', 'desc');
                },
                'logs.user' => function ($query) {
                    $query->select(['name', 'id']);
                }
            ])->where(function ($query) use ($q) {
                if ($q !== null) {
                    if (stripos($q, 'id:') === 0) {
                        $query->where('id', (int)substr($q, 3));
                    } else {
                        $query->where('title', 'like', '%' . $q . '%');
                    }
                }
            })
            ->where(function ($query) use ($state_status_select) {
                if ($state_status_select !== null) {
                    switch ($state_status_select) {
                        case 'p':
                            $query->where('status', 'p');
                            break;
                        case 'pr':
                            $query->where('status', 'pr');
                            break;
                        case 'tr':
                            $query->where('status', 'tr');
                            break;
                        case 'a':
                            $query->where('status', 'a');
                            break;
                        case 'ps':
                            $query
                                ->whereHas('user.sbBot', function ($query) {
                                    $query->where('state', 's');
                                })
                                ->whereIn('state', ['s', 'j', 'f'])
                                ->where('status', 'a');
                            break;
                        case 's':
                            $query
                                ->where('select', 's')
                                //->where('state', 'j')
                                ->where('status', 'a');
                            break;
                        case 'f':
                            $query
                                ->where('state', 'f')
                                ->where('status', 'a');
                            break;
                        case 'u':
                            $query
                                ->whereHas('user.sbBot', function ($query) {
                                    $query->where('state', 's');
                                })
                                ->where('select', 'u')
                                ->whereIn('state', ['s', 'j', 'f', 't'])
                                ->where('status', 'a');
                            break;
                        case 'j':
                            $query
                                ->where('select', 's')
                                ->where('state', 'j')
                                ->where('status', 'a');
                            break;
                    }
                }
            })
            ->where(function ($query) use ($store_id) {
                if ($store_id !== null) {
                    $query->where('user_id', $store_id);
                }
            })
            ->where(function ($query) use ($sb_category_id) {
                if ($sb_category_id !== null) {
                    $query->whereHas('sbCategories', function ($query) use ($sb_category_id) {
                        $query->where('id', $sb_category_id);
                    });
                }
            })
            ->whereHas('user.activeMembershipService', function () {
            });
    }

    /**
     * @param Request $request
     * @param $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function approve(Request $request, $id): JsonResponse
    {
        // Check authorization
        $this->authorize('status', $this->model);


        $sbProduct = SbProduct::findOrFail($id);


        if ($sbProduct->approve()) {
            return response()->json(['message' => 'در لیست کالاهای پذیرفته شده قرار گرفت!'], 200);
        }

        return response()->json(['message' => 'یک خطا رخ داد!'], 500);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function pending(Request $request): JsonResponse
    {
        // Check authorization
        $this->authorize('status', $this->model);

        $id = $request->input('id', null);

        $sbProduct = SbProduct::findOrFail($id);

        if ($sbProduct->setPending()) {
            return response()->json(['message' => 'کالای مورد نظر در وضعیت امکان سنجی قرار گرفت!'], 200);
        }

        return response()->json(['message' => 'یک خطا رخ داد!'], 500);
    }

    /**
     * @param Request $request
     * @param $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function temporaryReject(Request $request, $id): JsonResponse
    {
        // Check authorization
        $this->authorize('status', $this->model);

        $text = $request->input('text', null);

        $sbProduct = SbProduct::findOrFail($id);

        if ($sbProduct->temporaryReject()) {
            SbRejectCause::create([
                'text' => $text,
                'type' => 't',
                'sb_product_id' => $sbProduct->id,
            ]);

            return response()->json(['message' => 'موقتا رد شد!'], 200);
        }

        return response()->json(['message' => 'یک خطا رخ داد!'], 500);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function permanentRejectCategory(Request $request): JsonResponse
    {
        // Check authorization
        $this->authorize('status', $this->model);
        $this->authorize('bulk', $this->model);

        $sb_category_id = $request->input('sb_category_id', 0);
        $text = $request->input('text', null);

        $sbProducts = SbProduct::whereHas('sbCategories', function ($query) use ($sb_category_id) {
            $query->where('id', $sb_category_id);
        })
            ->where('status', 'p')
            ->get();


        foreach ($sbProducts as $sbProduct) {
            if ($sbProduct->permanentReject()) {
                SbRejectCause::create([
                    'text' => $text,
                    'type' => 'p',
                    'sb_product_id' => $sbProduct->id,
                ]);
            } else {
                return response()->json(['message' => 'یک خطا رخ داد!'], 500);
            }
        }

        return response()->json(['message' => 'همه ی کالاهای کتگوری، بطور دائم رد شد!'], 200);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function bulkSelectedPending(Request $request): JsonResponse
    {
        // Check authorization
        $this->authorize('state', $this->model);
        $this->authorize('bulk', $this->model);

        $ids = $request->input('ids', []);


        $sbProducts = SbProduct::whereIn('id', $ids)->where('status', '<>', 'p')->get();
        foreach ($sbProducts as $sbProduct) {
            if ($sbProduct->setPending()) {
                DB::table('api_sb_reject_causes')
                    ->where('sb_product_id', $sbProduct->id)
                    ->where('type', 'p')
                    ->delete();
            } else {
                return response()->json(['message' => 'یک خطا رخ داد!'], 500);
            }
        }


        return response()->json(['message' => 'کالاهای مورد نظر در وضعیت امکان سنجی قرار گرفت!'], 200);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function bulkFilteredApprove(Request $request): JsonResponse
    {
        // Check authorization
        $this->authorize('status', $this->model);
        $this->authorize('bulk', $this->model);

        $sbProducts = $this->prepareQuery($request)->where('status', 'p')->get();

        foreach ($sbProducts as $sbProduct) {
            if (!$sbProduct->approve()) {
                return response()->json(['message' => 'یک خطا رخ داد!'], 500);
            }
        }

        return response()->json(['message' => 'با موفقیت به پنل فروشگاه ارسال شد!'], 200);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function bulkFilteredPermanentReject(Request $request): JsonResponse
    {
        // Check authorization
        $this->authorize('status', $this->model);
        $this->authorize('bulk', $this->model);


        $text = $request->input('text', null);
        $sbProducts = $this->prepareQuery($request)->where('status', 'p')->get();


        foreach ($sbProducts as $sbProduct) {
            if ($sbProduct->permanentReject()) {
                SbRejectCause::create([
                    'text' => $text,
                    'type' => 'pr',
                    'sb_product_id' => $sbProduct->id,
                ]);
            } else {
                return response()->json(['message' => 'یک خطا رخ داد!'], 500);
            }
        }


        return response()->json(['message' => 'با موفقیت رد شد!'], 200);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function bulkSelectedApprove(Request $request): JsonResponse
    {
        // Check authorization
        $this->authorize('status', $this->model);
        $this->authorize('bulk', $this->model);

        $ids = $request->input('ids', []);


        $sbProducts = SbProduct::whereIn('id', $ids)->where('status', 'p')->get();
        foreach ($sbProducts as $sbProduct) {
            if (!$sbProduct->approve()) {
                return response()->json(['message' => 'یک خطا رخ داد!'], 500);
            }
        }


        return response()->json(['message' => 'با موفقیت به پنل فروشگاه ارسال شد!'], 200);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function bulkSelectedTemporaryReject(Request $request): JsonResponse
    {
        // Check authorization
        $this->authorize('status', $this->model);
        $this->authorize('bulk', $this->model);

        $ids = $request->input('ids', []);
        $text = $request->input('text', null);


        $sbProducts = SbProduct::whereIn('id', $ids)->where('status', 'p')->get();


        foreach ($sbProducts as $sbProduct) {
            if ($sbProduct->temporaryReject()) {
                SbRejectCause::create([
                    'text' => $text,
                    'type' => 't',
                    'sb_product_id' => $sbProduct->id,
                ]);
            } else {
                return response()->json(['message' => 'یک خطا رخ داد!'], 500);
            }
        }

        $cnt = $sbProducts->count();
        if ($cnt) {
            return response()->json(['message' => $cnt . ' کالا با موفقیت رد موقت شد!'], 200);
        }

        return response()->json(['message' => 'هیچ کالایی رد موقت نشد!'], 500);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function bulkSelectedPermanentReject(Request $request): JsonResponse
    {
        // Check authorization
        $this->authorize('status', $this->model);
        $this->authorize('bulk', $this->model);

        $ids = $request->input('ids', []);
        $text = $request->input('text', null);


        $sbProducts = SbProduct::whereIn('id', $ids)->where('status', 'p')->get();


        foreach ($sbProducts as $sbProduct) {
            if ($sbProduct->permanentReject()) {
                SbRejectCause::create([
                    'text' => $text,
                    'type' => 'pr',
                    'sb_product_id' => $sbProduct->id,
                ]);
            } else {
                return response()->json(['message' => 'یک خطا رخ داد!'], 500);
            }
        }

        $cnt = $sbProducts->count();
        if ($cnt) {
            return response()->json(['message' => $cnt . ' کالا با موفقیت رد دائم شد!'], 200);
        }

        return response()->json(['message' => 'هیچ کالایی رد دائم نشد!'], 500);
    }

    /**
     * @param Request $request
     * @param $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function permanentReject(Request $request, $id): JsonResponse
    {
        // Check authorization
        $this->authorize('status', $this->model);

        $text = $request->input('text', null);

        $sbProduct = SbProduct::findOrFail($id);


        if ($sbProduct->permanentReject()) {
            SbRejectCause::create([
                'text' => $text,
                'type' => 'p',
                'sb_product_id' => $sbProduct->id,
            ]);

            return response()->json(['message' => 'بطور دائم رد شد!'], 200);
        }

        return response()->json(['message' => 'یک خطا رخ داد!'], 500);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function statistics(Request $request): JsonResponse
    {
        //$request->getClientIp()
        $store_id = $request->input('store_id', null);

        $query = function () use ($store_id) {
            return SbProduct::query()
                ->where(function ($query) use ($store_id) {
                    if ($store_id !== null) {
                        $query->where('user_id', $store_id);
                    }
                })
                ->whereHas('user.activeMembershipService', function () {
                });
        };

        $allStores = SbBot::count();
        $store = User::select(['id'])
            ->with(['seller' => function ($query) {
                $query->select(['id', 'user_id', 'store_name']);
            }])
            ->where('id', $store_id)
            ->first();

        $total = SbBot::select(['id, total'])
            ->where(function ($query) use ($store_id) {
                if ($store_id !== null) {
                    $query->where('user_id', $store_id);
                }
            })
            ->sum('total');

        $all = $query()->count();
        $stateStatusSelectP = $query()->where('status', 'p')->count();
        $stateStatusSelectPR = $query()->where('status', 'pr')->count();
        $stateStatusSelectTR = $query()->where('status', 'tr')->count();
        $stateStatusSelectA = $query()
            /*->whereHas('user.sbBot', function ($query) {
                $query->whereIn('state', ['r', 'c']);
            })*/
            ->where('status', 'a')
            //->whereIn('state', ['t', 's'])
            ->count();

        $stateStatusSelectPS = $query()
            ->whereHas('user.sbBot', function ($query) {
                $query->where('state', 's');
            })
            ->whereIn('state', ['s', 'j', 'f'])
            ->where('status', 'a')
            ->count();

        $stateStatusSelectS = $query()
            ->where('select', 's')
            //->where('state', 'j')
            ->where('status', 'a')
            ->count();

        $stateStatusSelectJ = $query()
            ->where('select', 's')
            ->where('state', 'j')
            ->where('status', 'a')
            ->count();

        $stateStatusSelectF = $query()->where('state', 'f')->where('status', 'a')->count();
        $stateStatusSelectU = $query()
            ->whereHas('user.sbBot', function ($query) {
                $query->where('state', 's');
            })
            ->where('select', 'u')
            ->whereIn('state', ['s', 'j', 'f', 't'])
            ->where('status', 'a')
            ->count();

        return response()->json(['message' => '', 'data' => [
            'allStores' => $allStores,
            'store' => $store,
            'total' => $total,
            'all' => $all,
            'stateStatusSelectP' => $stateStatusSelectP,
            'stateStatusSelectPR' => $stateStatusSelectPR,
            'stateStatusSelectTR' => $stateStatusSelectTR,
            'stateStatusSelectA' => $stateStatusSelectA,
            'stateStatusSelectPS' => $stateStatusSelectPS,
            'stateStatusSelectS' => $stateStatusSelectS,
            'stateStatusSelectJ' => $stateStatusSelectJ,
            'stateStatusSelectF' => $stateStatusSelectF,
            'stateStatusSelectU' => $stateStatusSelectU,
        ]], 200);
    }

    /**
     * @param $id
     * @return JsonResponse|RedirectResponse|Redirector|View
     * @throws AuthorizationException
     */
    public function edit($id): JsonResponse|Redirector|View|RedirectResponse
    {
        // Check authorization
        $this->authorize('create', 'App\Models\Product');
        $this->authorize('update', 'App\Models\Product');

        // check sbProduct
        $sbProduct = SbProduct::where('id', $id)->where('status', 'a')->whereIn('state', ['f', 'j'])->first();
        if (!$sbProduct) {
            abort(404);
        }

        if ($sbProduct->product_id) {
            return redirect(route('admin.products.edit', ['product' => $sbProduct->product_id]));
        }


        $request = Request::capture();
        if ($request->wantsJson()) {
            // Get sbProduct
            $sbProduct = SbProduct::select([
                'id',
                'title',
                'permalink',
                'user_id',
                'categories',
                'regular_price',
                'sale_price',
                'short_description',
                'attributes',
                'product_id',
                'ai_data'
            ])
                ->with([
                    'user' => function ($query) {
                        $query->select(['id']);
                    },
                    'user.seller' => function ($query) {
                        $query->select(['id', 'user_id', 'store_name', 'website']);
                    },
                    'sbBot' => function ($query) {
                        $query->select(['id', 'user_id', 'params']);
                    },
                ])
                ->where('id', $id)
                ->first();

            $sbProduct['ai_data'] = json_decode($sbProduct['ai_data'], true);

            // Get product
            $product = Product::select([
                'id',
                'name',
                'title',
                'status',
                'part_number',
                'source_link',
                'page_title',
                'meta_keywords',
                'meta_description',
                'brand_id',
                'category_id'
            ])
                ->with([
                    'productDescription' => function ($query) {
                        $query->select(['id', 'product_id', 'description']);
                    }
                ])
                ->where('id', $sbProduct->product_id)
                ->first();

            if ($product) {
                // Get parent_category_id
                $category = Category::find($product->category_id);
                if ($category->parent) {
                    if ($category->parent->parent) {
                        $product->parent_category_id = $category->parent->parent->id;
                    } else {
                        $product->parent_category_id = $category->parent->id;
                    }
                }

                // Load productDescription
                if (!$product->productDescription) {
                    $product->productDescription = new ProductDescription();
                }

                // Load attributes
                $product->attributes = $this->loadGFields($id);
            }

            return response()->json([
                'sbProduct' => $sbProduct,
                'product' => $product,
            ], 200);
        }

        $categories = Category::select(['id', 'name', 'parent_id', '_lft', '_rgt'])
            ->orderBy('ordering', 'asc')
            ->get()
            ->toTree();

        $allCategories = [];
        $allSubcategories = [];
        foreach ($categories as $category) {
            $children = $category->children;
            unset($category->children);
            $allCategories[] = $category;
            foreach ($children as $child) {
                $allSubcategories[] = $child;
            }
        }

        $allBrands = Brand::select(['id', 'name', 'page_title'])
            ->with([
                'categories' => function ($query) {
                    $query->select(['id']);
                }
            ])
            ->orderBy('page_title', 'asc')
            ->get();

        return view('admin.sb-products.edit', [
            'sbProductId' => $id,
            'user' => $this->getCurrentUser(),
            'allCategories' => $allCategories,
            'allSubcategories' => $allSubcategories,
            'allBrands' => $allBrands,
        ]);
    }

    /**
     * @param Request $request
     * @return LengthAwarePaginator|null
     */
    public function checkDuplicates(Request $request): ?LengthAwarePaginator
    {
        list($col, $dir) = explode('|', $request->input('sort', 'id|asc'));
        $q = $request->input('q', null);

        return Product::deepFind(['id', 'name', 'title', 'status'], ['name, title'], $q);
    }

    /**
     * @param Request $request
     * @param $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function join(Request $request, $id): JsonResponse
    {
        // Check authorization
        $this->authorize('state', $this->model);

        $productId = (int)$request->input('product_id', null);

        $product = Product::findOrFail($productId);
        $sbProduct = SbProduct::findOrFail($id);

        // check if there is no products links to this sb-product for this user
        $joinedBefore = $sbProduct
            ->select(['id', 'title'])
            ->where('user_id', $sbProduct->user_id)
            ->where('product_id', $product->id)
            ->first();

        if (!$joinedBefore) {

            // update sbProduct
            $sbProduct->product_id = $product->id;
            $sbProduct->state = 'f';
            $sbProduct->save();


            // add to store panel
            $this->createPrice($sbProduct);


            // Update sbBot
            $sbBot = $sbProduct->user->sbBot;
            $sbBot->product_changes_count++;
            $sbBot->save();

            // event log
            event(new SbProductEvent($sbProduct, 'joined'));
        } else {
            return response()->json(['message' => 'کالای آی تی بازار با آیدی ' . $product->id .
                ' قبلا به کالای مشتری با آیدی ' . $joinedBefore->id . ' لینک شده است.'], 500);
        }

        return response()->json([], 200);
    }

    /**
     * @param Request $request
     * @param $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function unJoin(Request $request, $id): JsonResponse
    {
        // Check authorization
        $this->authorize('state', $this->model);


        $sbProduct = SbProduct::findOrFail($id);

        $user_id = $sbProduct->user_id;
        $product_id = $sbProduct->product_id;

        // remove price
        Price::where('user_id', $user_id)->where('product_id', $product_id)->delete();


        $sbProduct->product_id = null;
        $sbProduct->state = 'j';
        $sbProduct->save();


        // Update sbBot
        $sbBot = $sbProduct->user->sbBot;
        $sbBot->product_changes_count--;
        $sbBot->save();

        // event log
        event(new SbProductEvent($sbProduct, 'unjoined'));

        return response()->json([], 200);
    }

    /**
     * @param $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function destroy($id): JsonResponse
    {
        // Check authorization
        $this->authorize('delete', $this->model);


        $sbProduct = SbProduct::findOrFail($id);


        // detach sync categories
        DB::table('api_sb_category_product')->where('sb_product_id', $sbProduct->id)->delete();


        // delete reject_causes
        SbRejectCause::where('sb_product_id', $sbProduct->id)->delete();


        try {
            $sbProduct->delete();
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }


        return response()->json([], 200);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function searchGuaranty(Request $request): JsonResponse
    {
        $data = $request->only('sb_id', 'sb_name', 'sb_value');


        $guaranties = Guaranty::deepFind(['id', 'name'], ['name'], $data['sb_value'], 1);


        preg_match_all('!\d+!', $data['sb_value'], $matches);
        $guaranty_duration = count($matches[0]) ? (int)$matches[0][0] : '';


        if ($guaranty_duration && is_numeric(stripos($data['sb_value'], 'سال'))) {
            $guaranty_duration = $guaranty_duration * 12;
        }

        if ($guaranties->count()) {
            return response()->json(['guaranty' => $guaranties[0], 'guaranty_duration' => $guaranty_duration], 200);
        }

        return response()->json(['guaranty' => null, 'guaranty_duration' => ''], 200);
    }

    /**
     * @param SbProduct $sbProduct
     * @return mixed
     */
    private function createPrice(SbProduct $sbProduct): mixed
    {
        $sb_bot = $sbProduct->user->sbBot;
        try {
            if ($sb_bot->crawler_type == SbBot::CRAWLED_BY_PYTHON) {
                $crawlerService = new CrawlerService();
                $price = $crawlerService->getPrice($sb_bot, $sbProduct->permalink);
                $sbProduct->sale_price = $price;
                $sbProduct->save();
            }
        } catch (\Exception $e) {
            if (@$sbProduct->sale_price < 1000) {
                $sbProduct->sale_price = 0;
                $sbProduct->save();
            }
        }
        $max_prices_count = $sbProduct->user->activeMembershipService->prices_count;
        $current_prices_count = $sbProduct->user->prices()->count();
        $available_prices_count = $max_prices_count - $current_prices_count;
        $price_amount = $sbProduct->user->bot->currency === 'r' ? (int)($sbProduct->sale_price / 10) : $sbProduct->sale_price;

        $price_status = 'u';
        if ($available_prices_count) {
            $price_status = 'p';
        }

        if (!$sbProduct->sale_price) {
            $price_status = 'u';
        }


        // delete old price
        $price = Price::where('product_id', $sbProduct->product_id)->where('user_id', $sbProduct->user_id)->first();
        if ($price) {
            $price->delete();
        }


        try {
            // create new one
            $price = Price::create([
                'product_id' => $sbProduct->product_id,
                'user_id' => $sbProduct->user_id,
                //'guaranty_id' => $guaranty_id,
                //'guaranty_duration' => $guaranty_duration,
                'amount' => $price_amount,
                'bot_url' => $sbProduct->permalink,
                'status' => $price_status,
                'bot_status' => 'a',
                'last_updated_by' => 'BOT',
            ]);

            // event
            event(new PriceEvent($price));
        } catch (\Exception $e) {
        }


        return $price;
    }

    /**
     * @param SbProductRequest $request
     * @param $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function update(SbProductRequest $request, $id): JsonResponse
    {
        // Check authorization
        $this->authorize('create', 'App\Models\Product');
        $this->authorize('update', 'App\Models\Product');

        // Get request data
        $data = $request->only(
            'name',
            'title',
            'status',
            'part_number',
            'source_link',
            'page_title',
            'meta_keywords',
            'meta_description',
            'product_description',
            'brand_id',
            'category_id',
            'attributes',
            'pros_and_cons'
        );

        // Remove ShiftJ in Persian.
        $data['name'] = str_replace('ـ', '', $data['name']);

        // Load sbProduct
        $sbProduct = SbProduct::findOrFail($id);

        // Get user
        $user = Auth::user();

        // Load product
        $product = Product::find($sbProduct->product_id);

        // Check can update this product
        if (($product && $product->user_id === $sbProduct->user_id && $product->creator_sys === 'SB') || !$product) {
            $product_data = [
                'name' => $data['name'],
                'title' => $data['title'],
                'part_number' => $data['part_number'],
                'source_link' => $data['source_link'],
                'page_title' => $data['page_title'],
                'meta_keywords' => $data['meta_keywords'],
                'meta_description' => $data['meta_description'],
                'brand_id' => $data['brand_id'],
                'category_id' => $data['category_id'],
                'robots' => 'noindex, follow',
                'updated_by' => $user->id,
            ];

            // Check can change status
            if ($user->can('status', 'App\Models\Product')) {
                $product_data['status'] = $data['status'];
            }

            // Check status
            if (isset($product_data['status']) && $product_data['status'] === 'p') {
                if (!$product || ($product && !$product->images()->count())) {
                    $product_data['status'] = 'u';
                }
            }

            $check_unique_products = Product::where(function ($query) use ($product) {
                if ($product) {
                    $query->where('id', '!=', $product->id);
                }
            })->where(function ($query) use ($data) {
                $query->orWhere('title', $data['title'])
                    ->orWhere('name', $data['name']);
            })->pluck('id')->toArray();

            if ($check_unique_products) {
                $text = implode(', ', $check_unique_products);
                return response()->json(['message' => "نام یا نام انگلیسی محصول تکراری است. شناسه های محصول تکراری $text"], 422);
            }

            if ($product) {
                // Update product
                $product->update($product_data);

                // event log
                event(new SbProductEvent($sbProduct, 'updated'));
            } else {
                // Create product
                $product_data['created_by'] = $user->id;
                $product_data['user_id'] = $sbProduct->user_id;
                $product_data['visible'] = 1;
                $product_data['creator_sys'] = 'SB';

                // SEO
                $product_data = Product::checkSeo($product_data);

                $product = Product::create($product_data);

                // event log
                event(new SbProductEvent($sbProduct, 'created'));

                // Update sbBot
                $sbBot = $sbProduct->user->sbBot;
                $sbBot->product_changes_count++;
                $sbBot->save();
            }

            // Create or update product_description
            $productDescription = ProductDescription::where('product_id', $product->id)->first();
            $productDescriptionData = [
                'product_id' => $product->id,
                'description' => $data['product_description']['description'],
            ];
            if ($productDescription) {
                $productDescription->update($productDescriptionData);
            } else {
                ProductDescription::create($productDescriptionData);
            }

            // Update sbProduct
            $sbProduct->product_id = $product->id;
            $sbProduct->state = 'f';
            $sbProduct->save();

            // Create price if not exists
            $this->createPrice($sbProduct);

            // Sync attributes
            $now = now();
            $cfield_product_data = [];
            $sb_map_attributes_data = [];
            $c_filed_ids = [];
            foreach ($data['attributes'] as $i => $gField) {
                foreach ($gField['cfields'] as $j => $cField) {
                    if (!empty($cField['value'])) {
                        $cfield_product_data[] = [
                            'cfield_id' => $cField['id'],
                            'product_id' => $product->id,
                            'value' => $cField['value'],
                            'created_at' => $now->format('Y-m-d H:i:s'),
                            'updated_at' => $now->format('Y-m-d H:i:s'),
                        ];
                        $c_filed_ids[] = $cField['id'];
                    }

                    if ($cField['sb_attribute']) {
                        list($attribute_id, $attribute_key) = explode('_._._', $cField['sb_attribute']);
                        $sb_map_attributes_data[] = [
                            'sb_bot_id' => $sbProduct->user->sbBot->id,
                            'attribute_id' => $attribute_id,
                            'attribute_key' => $attribute_key,
                            'cfield_id' => $cField['id'],
                        ];
                    }
                }
            }

            DB::table('api_cfield_product')->where('product_id', $product->id)->delete();
            if (count($cfield_product_data)) {
                DB::table('api_cfield_product')->insert($cfield_product_data);
            }

            DB::table('api_sb_map_attributes')->whereIn('cfield_id', $c_filed_ids)->delete();
            if (count($sb_map_attributes_data)) {
                DB::table('api_sb_map_attributes')->insert($sb_map_attributes_data);
            }

            // --- pros_and_cons ---
            $product->prosAndCons()->delete();

            // save pros
            if (isset($data['pros_and_cons']['pros']) && is_array($data['pros_and_cons']['pros'])) {
                foreach ($data['pros_and_cons']['pros'] as $pro) {
                    $product->prosAndCons()->create([
                        'reason' => $pro,
                        'type' => 'pro'
                    ]);
                }
            }

            // save cons
            if (isset($data['pros_and_cons']['cons']) && is_array($data['pros_and_cons']['cons'])) {
                foreach ($data['pros_and_cons']['cons'] as $con) {
                    $product->prosAndCons()->create([
                        'reason' => $con,
                        'type' => 'con'
                    ]);
                }
            }

            return response()->json(['message' => 'با موفقیت ذخیره شد!'], 200);
        }

        return response()->json(['message' => 'خطا!'], 500);
    }


    /**
     * @param Request $request
     * @param $id
     * @return JsonResponse
     */
    public function getCFields(Request $request, $id): JsonResponse
    {
        $category_id = (int)$request->input('category_id', null);

        $category = Category::findOrFail($category_id);

        $cFields = $category
            ->cFields()
            ->select(['id', 'label'])
            ->get();

        return response()->json(['cFields' => $cFields], 200);
    }

    /**
     * @param $id
     * @param null $category_id
     * @return Collection
     */
    private function loadGFields($id, $category_id = null): Collection
    {
        $result = new Collection();

        $sbProduct = SbProduct::select(['id', 'product_id'])
            ->with([
                'product' => function ($query) {
                    $query->select(['id', 'category_id']);
                }
            ])
            ->where('id', $id)
            ->first();


        $GFIELDS = function ($category_id, $product_id = null) {
            $extra_select = '\'\' AS value, \'\' AS sb_attribute';
            if ($product_id) {
                $extra_select = '(SELECT value FROM wp_api_cfield_product WHERE product_id = ' . $product_id .
                    ' AND cfield_id = wp_api_cfields.id) AS value, \'\' AS sb_attribute';
            }

            return GCfield::select(['api_g_cfields.id', 'category_id', 'label'])
                ->with([
                    'cfields' => function ($query) use ($extra_select) {
                        $query
                            ->select([
                                'api_cfields.id',
                                'label',
                                'name',
                                DB::raw($extra_select)
                            ])
                            ->orderBy('ordering', 'asc');
                    }
                ])
                ->whereHas('category', function ($query) use ($category_id) {
                    $query->where('id', $category_id);
                })
                ->orderBy('ordering', 'asc')
                ->get();
        };

        if ($sbProduct->product) {
            $category_id = $sbProduct->product->category_id;
            $result = $GFIELDS($category_id, $sbProduct->product_id);
        } else {
            if ($category_id) {
                $result = $GFIELDS($category_id);
            }
        }

        return $result;
    }

    /**
     * @param Request $request
     * @param $id
     * @return JsonResponse
     */
    public function getAttributes(Request $request, $id): JsonResponse
    {
        $category_id = (int)$request->input('category_id', null);

        $gFields = $this->loadGFields($id, $category_id);

        return response()->json(['gFields' => $gFields], 200);
    }

    /**
     * @param Request $request
     * @param $id
     */
    public function createJoinCheck(Request $request, $id): void
    {
        $sbProduct = SbProduct::findOrFail($id);
        $sbProduct->create_join_check = 1;
        $sbProduct->save();
    }

    public function getCrawlResource($category_id)
    {
        $resource = CrawlResource::select(['id', 'website'])->whereHas('categories', function ($q) use ($category_id) {
            $q->where('id', $category_id);
        })->first();

        return response($resource);
    }
}
