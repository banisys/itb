<?php

namespace App\Http\Controllers\Admin;

use App\Models\Category;
use App\Helpers\Helper;
use App\Http\Controllers\AdminController;
use App\Http\Requests\Admin\CreateProductRequest;
use App\Models\Product;
use App\Models\SellerProduct;
use Carbon\Carbon;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use ZipArchive;

class CreateProductController extends AdminController
{


    protected $model = 'App\Models\CreateProduct';
    protected $route = 'admin.create-products';


    /**
     * @param Request $request
     * @return View|LengthAwarePaginator
     * @throws AuthorizationException
     */
    public function index(Request $request): View|LengthAwarePaginator
    {
        // Check authorization
        $this->authorize('_list', $this->model);


        list($col, $dir) = explode('|', $request->input('sort', 'id|asc'));
        $q = $request->input('q', null);
        $user_id = $request->input('user_id', null);
        $product_id = $request->input('product_id', null);
        $per_page = Setting::get('back.perpage', 20);


        /**
         * status: approved
         */
        $sellersproducts = SellerProduct::with(['user.seller', 'product'])
            ->where('status', 'approved')
            ->where(function ($query) use ($q) {
                if ($q !== null) {
                    if (stripos($q, 'id:') === 0) {
                        $query->where('id', (int)substr($q, 3));
                    } else {
                        $query
                            ->orWhere('name', 'like', '%' . $q . '%')
                            ->orWhere('url', 'like', '%' . $q . '%')
                            ->orWhere('admin_note', 'like', '%' . $q . '%');
                    }
                }
            })
            ->where(function ($query) use ($user_id) {
                if ($user_id !== null) {
                    $query->where('user_id', $user_id);
                }
            })
            ->where(function ($query) use ($product_id) {
                if ($product_id !== null) {
                    $query->where('product_id', $product_id);
                }
            })
            ->orderBy($col, $dir)
            ->paginate($per_page);


        if ($request->wantsJson()) {
            return $sellersproducts;
        }


        $allbrands = DB::table('api_brand_category')
            ->select('api_brands.id AS value', 'api_brand_category.category_id', 'api_brands.name AS text')
            ->leftJoin('api_brands', 'api_brands.id', '=', 'api_brand_category.brand_id')
            ->orderBy('api_brands.name', 'asc')
            //->groupBy('api_brands.id')
            ->get();
        $allcategories = Category::select('id AS value', 'name AS text')->whereNull('parent_id')->orderBy('name', 'asc')->get();
        $allsubcategories = Category::select('id AS value', 'name AS text', 'parent_id')->whereNotNull('parent_id')->get();


        return view($this->route . '.index', compact('sellersproducts'),
            [
                'user' => Auth::user(),
                'allbrands' => $allbrands,
                'allcategories' => $allcategories,
                'allsubcategories' => $allsubcategories,
            ])
            ->with('i', (request()->input('page', 1) - 1) * $per_page);
    }


    /**
     * @return array|View
     * @throws AuthorizationException
     */
    public function create(): array|View
    {
        list($data, $mergeData) = parent::create1();

        return view($this->route . '.create', $data, $mergeData);
    }

    /**
     * @param null $item
     * @return array
     */
    protected function loadMergeData($item = null): array
    {
        // Get all categories
        $allcategories = Category::select('id', 'name', 'parent_id', '_lft', '_rgt')->get()->toTree();
        $allbrands = DB::table('api_brand_category')
            ->select('api_brands.id AS value', 'api_brand_category.category_id', 'api_brands.name AS text')
            ->leftJoin('api_brands', 'api_brands.id', '=', 'api_brand_category.brand_id')
            ->orderBy('api_brands.name', 'asc')
            ->get();

        $product = null;
        if ($item) {
            $product = $item->product;
        }

        return [
            'allcategories' => $allcategories,
            'allbrands' => $allbrands,
            'product' => $product,
            'user' => Auth::user(),
        ];
    }


    /**
     * @param CreateProductRequest $request
     * @return RedirectResponse
     * @throws AuthorizationException
     */
    public function store(CreateProductRequest $request): RedirectResponse
    {
        // Check authorization
        $this->authorize('create', $this->model);


        // Get request data
        $data = $request->only('category_id', 'brand_id', 'name', 'title', 'description', 'cfield_originals',
            'cfield_values', 'cfield_ids', 'sellerproduct_id', 'page_title', 'meta_keywords', 'meta_description');

        $data['cfield_ids'] = isset($data['cfield_ids']) ? $data['cfield_ids'] : [];


        $sellerproduct = SellerProduct::findOrFail($data['sellerproduct_id']);


        // Set cfields
        $cfields_not_exists = [];
        $data['cfields'] = [];
        foreach ($data['cfield_ids'] as $i => $id) {
            if ($id) {
                if (isset ($data['cfields'][$id])) {
                    $data['cfields'][$id] .= '، ' . $data['cfield_values'][$i];
                } else {
                    $data['cfields'][$id] = $data['cfield_values'][$i];
                }
            } else {
                $cfields_not_exists[$i] = [
                    'name' => $data['cfield_originals'][$i],
                    'value' => $data['cfield_values'][$i]
                ];
            }
        }


        // Convert not exist cfields list to a ul list
        if (count($cfields_not_exists)) {
            $html = '<dl class="row cfields">';
            foreach ($cfields_not_exists as $i => $cfields) {
                $html .=
                    '<dt class="col-xl-3 col-lg-4 col-md-12 col-sm-12 col-12">' . $cfields['name'] . '</dt>' .
                    '<dd class="col-xl-9 col-lg-8 col-md-12 col-sm-12 col-12">' . $cfields['value'] . '</dd>';
            }
            $html .= '</dl>';

            $data['description'] .= $html;
        }


        // Create object
        $user = Auth::user();
        $data['status'] = 'u';
        $data['robots'] = 'noindex, follow';
        $data['user_id'] = $sellerproduct->user_id;
        $data['created_by'] = $user->id;
        $data['updated_by'] = $user->id;



        $product = Product::create($data);

        // Add product to seller panel
        $seller = $sellerproduct->user->seller;
        $cfields_value = [];
        foreach ($data['cfields'] as $id => $value) {
            $cfields_value[] = ['cfield_id' => $id, 'value' => $value ? $value : ''];
        }

        $product->cFields()->sync($cfields_value);
        $sellerproduct->product_id = $product->id;
        $sellerproduct->save();

        $ret = Helper::addProductsToSellerPanel([$product->id], $seller->id);

        $status = 'success';
        $msg = __('Item created successfully.');
        if ($ret['status'] === false){
            $status = 'danger';
            $msg = $ret['message'];
        }
        $i1 = $request->input('save');
        if ($i1 == 'apply') {
            return redirect()->route('admin.products.edit', [$product->id])->with($status, $msg);
        } else {
            return redirect()->route('admin.create-products.index')->with($status, $msg);
        }
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function downloadImages(Request $request): JsonResponse
    {
        $now = Carbon::now();
        $urls = $request->input('urls');

        $files = $urls;
        $zipname = storage_path('app/public/temp/' . $now->timestamp . rand(10000, 99999) . '.zip');


        $zip = new ZipArchive;
        $zip->open($zipname, ZipArchive::CREATE || ZipArchive::OVERWRITE);

        foreach ($files as $file) {
            $download_file = file_get_contents($file);

            $zip->addFromString(basename($file), $download_file);
        }

        $zip->close();

        $link = Setting::get('cdn.url') . 'uploadfiles/temp/' . basename($zipname);
        return response()->json(['link' => $link], 200);
    }

    /**
     * @param Request $request
     * @param $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function assignment(Request $request, $id): JsonResponse
    {
        // Check authorization
        $this->authorize('status', $this->model);


        $sellerproduct = SellerProduct::whereHas('product.images')
            ->where('id', $id)
            ->where('status', 'approved')
            ->first();


        if (!$sellerproduct) {
            return response()->json(['message' => __('Please upload some images for this product!')], 500);
        }


        // update sellerproduct
        $sellerproduct->update(['status' => 'assignment']);


        // add product to seller panel
        $ret = Helper::addProductsToSellerPanel([$sellerproduct->product->id], $sellerproduct->user->seller->id);
        $statusCode = 200;
        $msg = __('successfully updated!');
        if ($ret['status'] === false){
            $statusCode = 422;
            $msg = $ret['message'];
        }

        return response()->json(['message' => $msg], $statusCode);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function bAssignment(Request $request): JsonResponse
    {
        // Check authorization
        $this->authorize('status', $this->model);

        $items = $request->input('items');
        $ids = [];

        foreach ($items as $i => $item) {
            $ids[] = $item['id'];
        }


        $n = 0;
        foreach ($ids as $i => $id) {
            $ret = $this->assignment($request, $id);
            if ($ret->getStatusCode() === 200){
                $n++;
            }
        }


        return response()->json(['message' => $n . ' ' . __('items successfully updated!')], 200);
    }


}
