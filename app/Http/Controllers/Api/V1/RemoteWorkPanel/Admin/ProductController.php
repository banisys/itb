<?php

namespace App\Http\Controllers\Api\V1\RemoteWorkPanel\Admin;

use App\Events\ProductEvent;
use App\Helpers\Helper;
use App\Http\Controllers\Admin\CFieldProductController;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RemoteWorkPanel\ProductRequest;
use App\Lib\Traits\GetOptionsTrait;
//use App\Lib\Traits\IndexQueryTrait;
use App\Models\Category;
use App\Models\CfieldGCfield;
use App\Models\GCfield;
use App\Models\Price;
use App\Models\ProAndCon;
use App\Models\Product;
use App\Models\ProductDescription;
use App\Models\Seller;
use App\Models\Violation;
use App\Repositories\Admin\CategoryRepository;
use App\Repositories\Admin\ProductRepository;
use App\Repositories\Admin\SellerRepository;
use App\Repositories\Admin\SettingRepository;
use App\Repositories\Admin\UserRepository;
use Elastic\Elasticsearch\Exception\AuthenticationException;
use Exception;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

/**
 * Class ProductController
 * @package App\Http\Controllers\Api\V1\RemoteWorkPanel\Admin
 * November 04, 2023
 */
class ProductController extends Controller
{

    use GetOptionsTrait;
    //use IndexQueryTrait;

    /**
     * @var ProductRepository
     */
    private ProductRepository $product;

    /**
     * @var SellerRepository
     */
    private SellerRepository $seller;

    /**
     * @var CategoryRepository
     */
    private CategoryRepository $category;

    /**
     * @var SettingRepository
     */
    private SettingRepository $setting;

    /**
     * @var UserRepository
     */
    private UserRepository $user;

    /**
     * @var string
     */
    private string $model_name = 'App\Models\Product';

    public function __construct(
        ProductRepository $productRepository,
        SellerRepository $sellerRepository,
        CategoryRepository $categoryRepository,
        SettingRepository $settingRepository,
        UserRepository $userRepository
    )
    {
        $this->product = $productRepository;
        $this->seller = $sellerRepository;
        $this->category = $categoryRepository;
        $this->setting = $settingRepository;
        $this->user = $userRepository;
    }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     * November 04, 2023
     */
    public function index(Request $request): JsonResponse
    {
        Log::info('ProductController: index!');

        $this->authorize('_list', Product::class);

        // before
        $this->preIndexQuery($request, $per_page, $sort_field, $sort_direction, $q);

        // filters
        $status = $request->input('status', null);
        $parent_category_id = $request->input('parent_category_id', null);
        $category_id = $request->input('category_id', null);
        $brand_id = $request->input('brand_id', null);
        $created_by = $request->input('created_by', null);
        $updated_by = $request->input('updated_by', null);
        $robots = $request->input('robots', null);
        $user_id = $request->input('user_id', null);
        $has_price = $request->input('has_price', null);
        $seo = $request->input('seo', null);

        // collection
        $products = Product::with([
            'productDescription',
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
            'image'
        ])
            ->withCount(['prices', 'nonzeroPrices', 'comments'])
            ->searchId($q)
            ->search($q)
            ->filterStatus($status)
            ->filterParentCategoryId($parent_category_id)
            ->filterCategoryId($category_id)
            ->filterBrandId($brand_id)
            ->filterCreatedBy($created_by)
            ->filterUpdatedBy($updated_by)
            ->filterRobots($robots)
            ->filterUser($user_id)
            ->filterHasPrice($has_price)
            ->filterSeo($seo)
            ->orderBy($sort_field, $sort_direction)
            ->paginate($per_page);


        // prepare collection
        foreach ($products as $product) {
            $product->append('seo_rate');
        }

        // after
        $this->postIndexQuery($products);

        // return
        return response()->json(['results' => $products], 200);
    }


    /**
     * @param ProductRequest $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function store(ProductRequest $request): JsonResponse
    {
        $this->authorize('create', $this->model_name);
        // Get request data
        $data = $request->only(
            'category_id',
            'brand_id',
            'name',
            'title',
            'source_link',
            'part_number',
            'page_title',
            'meta_description',
            'description',
            'pics_description',
            'pics_page_title',
            'pics_meta_keywords',
            'pics_meta_description',
            'status',
            'robots',
            'seller_id'
        );
        $user = Auth::user();
        if ($user->cant('status', $this->model_name)) {
            unset($data['status']);
        }

        $check_unique_products = Product::where('title', $data['title'])
            ->orWhere('name', $data['name'])
            ->pluck('id')->toArray();
        if ($check_unique_products) {
            $text = implode(', ', $check_unique_products);
            return response()->json(['message' => "نام یا نام انگلیسی محصول تکراری است. شناسه های محصول تکراری $text"], 422);
        }


        $seller = Seller::find((int)$data['seller_id']);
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
            return response()->json(['message' => $ret['message']], 422);
        }

        return response()->json(['id' => $product->id, 'message' => 'product created successfully'], 200);
    }


    /**
     * @param string $id
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function show(string $id, Request $request): JsonResponse
    {
        $this->authorize('view', $this->model_name);
        $product = $this->product->getById($id, [
            'productDescription',
            'creator',
            'updater',
            'user.seller',
            'cons',
            'pros',
            'faqs',
            'images',
            'category' => function ($query) {
                $query->select('id', 'name', 'parent_id')->with(['customChildren' => function ($query) {
                    $query->select('id', 'name', 'parent_id');
                }]);
            },
            'prices'
        ]);
        $GCfields = [];
        if (!$product) {
            $product = (object)[
                'category_id' => '',
                'brand_id' => '',
                'name' => '',
                'title' => '',
                'source_link' => '',
                'part_number' => '',
                'page_title' => '',
                'meta_description' => '',
                'description' => '',
                'pics_description' => '',
                'pics_page_title' => '',
                'pics_meta_keywords' => '',
                'pics_meta_description' => '',
                'status' => '',
                'robots' => '',
                'seller_id' => '',
            ];
        } else {
            $GCfields = $this->getGCfields($product);
            if ($request->only_attributes) return response()->json(['attributes' => $GCfields], 200);
            $product->description = $product->productDescription->description;
            $product->seller_id = $product->user_id;
        }
        $settings['meta_description'] = $this->setting->getByKey('description.length', 156);
        $settings['page_title'] = $this->setting->getByKey('title.length', 67);
        $sellers = [];
        $categories = [];
        if (isset($product->id)) {
            $cat = Category::with(['brands' => function ($query) {
                $query->select('id AS value', 'name As label');
            }])->where('id', $product->category_id)->first();
            $sellers = $this->getSellers(true, $product->user->seller->id);
        }

        $categories = Category::select('id', 'name', 'parent_id')
            ->whereNull('parent_id')
            ->with(['customChildren' => function ($query) {
                $query->select('id', 'name', 'parent_id');
            }])->get();


        return response()->json([
            'results' => [
                'product' => $product,
                'settings' => $settings,
                'sellers' => $sellers,
                'all_categories' => $categories,
                'brands' => isset($cat) ? $cat->brands : [],
                'attributes' => $GCfields
            ]
        ], 200);
    }


    /**
     * @param ProductRequest $request
     * @param string $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function update(ProductRequest $request, string $id): JsonResponse
    {
        $this->authorize('update', $this->model_name);
        $data = $request->only([
            'category_id', 'brand_id', 'name', 'title', 'source_link', 'part_number',
            'page_title', 'meta_description', 'description', 'pics_description',
            'pics_page_title', 'pics_meta_keywords', 'pics_meta_description', 'status',
            //'cfields',
            'robots', 'seller_id',
            'complete_seller_product'
        ]);
        // load model
        $product = $this->product->getById($id);
        if ($request->ids) {
            $this->product->updateAllByIds($request->ids, $data);
            return response()->json(['message' => 'product updated successfully'], 200);
        }
        if (count($request->all()) <= 2) {
            $this->product->update($id, $data);
            return response()->json(['message' => 'product updated successfully'], 200);
        }

        $user = Auth::user();
        // Remove ShiftJ in Persian.
        $data['name'] = str_replace('ـ', '', $data['name']);
        $data['alias'] = str_replace(' ', '_', $data['name']);

        $request->id = null;
        request()->query->add(['notId' => $id]);

        $check_unique_products = $this->product->getAllBySearch()->toArray();
        if ($check_unique_products) {
            $text = implode(', ', $check_unique_products);
            return response()->json(['message' => "نام یا نام انگلیسی محصول تکراری است. شناسه های محصول تکراری $text"], 422);
        }

        if ($user->cant('status', $this->model_name) || $product->status === 'a') {
            unset($data['status']);
        }
        if ($user->cant('seller-change', $this->model_name)) {
            unset($data['seller_id']);
        } else {
            $seller = $this->seller->getById((int)$data['seller_id']);
            if (!$seller) {
                return response()->json(['message' => __('Please enter a valid name for created for field!')], 422);
            }
            unset($data['seller_id']);
            $data['user_id'] = $seller->user_id;
        }
        // Update category id
        if ($product->category_id != $data['category_id']) {
            if ($product->cFields()->count()) {
                return response()->json(['message' => "برای تغییر دسته بندی ها ابتدا از خالی بودن همه ی اتریبیوت های محصول اطمینان حاصل کنید!"], 422);
            }
            foreach ($product->images as $i => $file) {
                $topCategory = Helper::getTopParentCategory($product);
                $new_category = $this->category->getById($data['category_id']);
                $newTopCategory = Helper::getTopParentCategory($new_category);

                if ($topCategory->id !== $newTopCategory->id) {
                    // Move all images from old directory to new one, and also update files table.
                    $oldpath = $file->path;
                    $newpath = str_replace($topCategory->slug . '/', $newTopCategory->slug . '/', $file->path);
                }
            }
        }

        // Set creator and updater
        $data['updated_by'] = $user->id;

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
        $data = $this->product->checkSeo($data);


        // Update product
        $product->update($data);


        // Create or update product_description
        $productDescriptionData = [
            'product_id' => $product->id,
            'description' => $data['description'],
            'pics_description' => $data['pics_description'] ?? null,
        ];
        if ($product->productDescription) {
            $productDescription = $product->productDescription->update($productDescriptionData);
        } else {
            $productDescription = $product->productDescription->create($productDescriptionData);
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

        return response()->json(['message' => 'product updated successfully'], 200);
    }

    /**
     * @param Request $request
     * @param $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function readAttributesByBot(Request $request, $id): JsonResponse
    {
        // Check authorization
        $this->authorize('update', $this->model_name);
        $this->authorize('read-by-bot', 'App\Models\CField');

        $product = $this->product->getById($id);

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
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function destroy(int $id): JsonResponse
    {
        $this->authorize('delete', $this->model_name);

        try {
            $this->product->destroy($id);
            return response()->json(['message' => 'product deleted!'], 200);
        } catch (Exception $e) {
            return response()->json(['message' => 'product not found!'], 422);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function destroyAll(Request $request): JsonResponse
    {
        $this->authorize('delete', $this->model_name);

        try {
            $this->product->destroyAllSelected($request->ids);
            return response()->json(['message' => 'product deleted!'], 200);
        } catch (Exception $e) {
            return response()->json(['message' => 'product not found!'], 422);
        }
    }


    public function getBrandsByCategoryId(Request $request): JsonResponse
    {
        $categoryId = $request->category_id;
        if (!$categoryId) return response()->json(['message' => 'please send category id'], 422);
        $cat = Category::with(['brands' => function ($query) {
            $query->select('id AS value', 'name As label');
        }])->where('id', $categoryId)->first();

        return response()->json(['brands' => $cat->brands], 200);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function updateProsCons(Request $request): JsonResponse
    {
        $proAndConIds = ProAndCon::where('product_id', $request->product_id)->pluck('id')->toArray();

        foreach ($request->cons as $con) {
            if (!isset($con['reason'])) continue;
            $proAndCon = ProAndCon::find($con['id']);

            if ($proAndCon) {
                $proAndConIds = array_diff($proAndConIds, [$con['id']]);
                $proAndCon->update(['reason' => $con['reason']]);
            } else {

                ProAndCon::create([
                    'type' => 'con',
                    'product_id' => $request->product_id,
                    'reason' => $con['reason']
                ]);
            }
        }
        foreach ($request->pros as $pro) {
            if (!isset($pro['reason'])) continue;

            $proAndCon = ProAndCon::find($pro['id']);
            if ($proAndCon) {
                $proAndConIds = array_diff($proAndConIds, [$pro['id']]);
                $proAndCon->update(['reason' => $pro['reason']]);
            } else {
                ProAndCon::create([
                    'type' => 'pro',
                    'product_id' => $request->product_id,
                    'reason' => $pro['reason']
                ]);
            }
        }

        ProAndCon::whereIn('id', $proAndConIds)->delete();


        return response()->json(['message' => 'successfully'], 200);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function checkPricing(Request $request): JsonResponse
    {
        $productId = $request->product_id;

        if ($request->newLockPricing) {
            $product = $this->product->getById($productId);

            Violation::whereHas('price.product', function ($query) use ($productId) {
                $query->where('id', $productId);
            })->delete();

            Price::whereHas('product', function ($query) use ($productId) {
                $query->where('id', $productId);
            })->delete();
        } else {
            $product = $this->product->getById($productId);
        }
        $product->lock_pricing = $request->newLockPricing;
        $product->save();

        return response()->json(['message' => 'successfully'], 200);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws AuthenticationException
     */
    public function cFieldStore(Request $request): JsonResponse
    {
        $CFieldProductController = new CFieldProductController;
        $CFieldProductController->store($request);

        return response()->json(['message' => 'Stored successfully',], 200);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws AuthenticationException
     * @throws ValidationException
     */
    public function cFieldDestroy(Request $request): JsonResponse
    {
        $CFieldProductController = new CFieldProductController;
        $CFieldProductController->destroy($request);

        return response()->json(['message' => 'Removed successfully',], 200);
    }

    private function getGCfields($product)
    {
        $GCfields = GCfield::select(['id', 'label', 'ordering', 'category_id', 'nickname'])
            ->where('category_id', $product->category_id)
            ->get();

        foreach ($GCfields as $index => $GCfield) {

            $product_id = $product->id;
            $id = (int)$GCfield->id;

            $GCfields[$index]['cfield_g_cfields'] = CfieldGCfield::with([
                'unitGroups' => function ($query) {
                    $query->with(['units', 'ranges']);
                },
            ])->with([
                'values' => function ($query) {
                    $query->select('id', 'value', 'rtl');
                },
            ])->select(
                [
                    'id',
                    'type AS c_type',
                    'g_cfield_id',
                    'cfield_id',
                    'ordering',
                    'icon',
                    'shortname',
                    'string_multiple',
                    'boolean_zero_equal',
                    'boolean_one_equal',
                    'string_values_type',
                    DB::raw('(SELECT value FROM wp_api_cfield_product WHERE cfield_id = wp_api_cfield_g_cfield.cfield_id
                AND product_id = ' . $product_id . ' AND g_cfield_id = ' . $id . ') AS value'),

                    DB::raw('(SELECT shortvalue FROM wp_api_cfield_product WHERE cfield_id = wp_api_cfield_g_cfield.cfield_id
                AND product_id = ' . $product_id . ' AND g_cfield_id = ' . $id . ') AS shortvalue'),

                    DB::raw('(SELECT value_rtl FROM wp_api_cfield_product WHERE cfield_id = wp_api_cfield_g_cfield.cfield_id
                AND product_id = ' . $product_id . ' AND g_cfield_id = ' . $id . ') AS value_rtl'),

                    DB::raw('(SELECT shortvalue_rtl FROM wp_api_cfield_product WHERE cfield_id = wp_api_cfield_g_cfield.cfield_id
                AND product_id = ' . $product_id . ' AND g_cfield_id = ' . $id . ') AS shortvalue_rtl'),

                    DB::raw('(SELECT unit_id FROM wp_api_cfield_product WHERE cfield_id = wp_api_cfield_g_cfield.cfield_id
                AND product_id = ' . $product_id . ' AND g_cfield_id = ' . $id . ') AS unit_id'),

                    DB::raw('(SELECT unit_value FROM wp_api_cfield_product WHERE cfield_id = wp_api_cfield_g_cfield.cfield_id
                AND product_id = ' . $product_id . ' AND g_cfield_id = ' . $id . ') AS unit_value'),

                    DB::raw('(SELECT GROUP_CONCAT( wp_api_c_field_value_c_field_product.c_field_value_id ) FROM
	         	wp_api_c_field_value_c_field_product
		        LEFT JOIN wp_api_cfield_product ON wp_api_c_field_value_c_field_product.c_field_product_id =
		        wp_api_cfield_product.id WHERE wp_api_cfield_product.cfield_id = wp_api_cfield_g_cfield.cfield_id  AND
		        wp_api_cfield_product.product_id = ' . $product_id . ' AND wp_api_cfield_product.g_cfield_id =  ' . $id . ')
		        AS c_field_value_ids'),

                    DB::raw('(SELECT string_value FROM wp_api_cfield_product WHERE cfield_id = wp_api_cfield_g_cfield.cfield_id
                AND product_id = ' . $product_id . ' AND g_cfield_id = ' . $id . ') AS string_value'),

                    DB::raw('(SELECT boolean_status FROM wp_api_cfield_product WHERE cfield_id = wp_api_cfield_g_cfield.cfield_id
                AND product_id = ' . $product_id . ' AND g_cfield_id = ' . $id . ') AS boolean_status'),

                    DB::raw('(SELECT boolean_status FROM wp_api_cfield_product WHERE cfield_id = wp_api_cfield_g_cfield.cfield_id
                AND product_id = ' . $product_id . ' AND g_cfield_id = ' . $id . ') AS boolean_status'),

                    DB::raw('(SELECT string_value_rtl FROM wp_api_cfield_product WHERE cfield_id = wp_api_cfield_g_cfield.cfield_id
                AND product_id = ' . $product_id . ' AND g_cfield_id = ' . $id . ') AS string_value_rtl'),
                ]
            )->with([
                'cfield' => function ($query) {
                    $query->select(['id', 'label', 'name']);
                },
            ])->where('g_cfield_id', $id)->orderBy('ordering', 'asc')->get();
        }
        return $GCfields;
    }
}
