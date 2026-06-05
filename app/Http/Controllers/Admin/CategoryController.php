<?php

namespace App\Http\Controllers\Admin;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use App\Models\CategoryCField;
use App\Models\CField;
use App\Http\Controllers\DestroyableTrait;
use App\Http\Controllers\PublishableTrait;
use App\Http\Controllers\AdminController;
use App\Http\Requests\Admin\CategoryStoreRequest;
use App\Http\Requests\Admin\CategoryUpdateRequest;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Helpers\Helper;
use Illuminate\Contracts\View\View;

/**
 * Class CategoryController
 * @package App\Http\Controllers\Admin
 */
class CategoryController extends AdminController
{

    use DestroyableTrait, PublishableTrait;

    protected $model = 'App\Models\Category';
    protected $route = 'admin.categories';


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
            list($col, $dir) = explode('|', $request->input('sort', 'ordering|asc'));
            $q = $request->input('q', null);
            $status = $request->input('status', null);
            $parent_id = $request->input('parent_id', null);
            $per_page = Setting::get('back.perpage', 20);

            return Category::withCount('children')
                ->with(['parent'])
                ->where(function ($query) use ($q) {
                    if ($q !== null) {
                        if (stripos($q, 'id:') === 0) {
                            $query->where('id', (int)substr($q, 3));
                        } else {
                            $query
                                ->orWhere('name', 'like', '%' . $q . '%')
                                ->orWhere('page_title', 'like', '%' . $q . '%')
                                ->orWhere('meta_keywords', 'like', '%' . $q . '%')
                                ->orWhere('meta_description', 'like', '%' . $q . '%')
                                ->orWhere('description', 'like', '%' . $q . '%');
                        }
                    }
                })
                ->where(function ($query) use ($status) {
                    if ($status !== null) {
                        $query->where('status', $status);
                    }
                })
                ->where(function ($query) use ($parent_id) {
                    if ($parent_id !== null) {
                        $query->where('parent_id', $parent_id);
                    } else {
                        $query->whereNull('parent_id');
                    }
                })
                ->orderBy($col, $dir)
                ->paginate($per_page);
        }


        // page must loads without list

        $allparents = Category::select('id AS value', 'name AS text', 'parent_id')->orderBy('name', 'asc')->get();

        return view(
            $this->route . '.index',
            [
                'user' => Auth::user(),
                'allparents' => $allparents,
            ]
        );
    }

    /**
     * @param null $item
     * @return array
     */
    protected function loadMergeData($item = null): array
    {
        // Get all parents
        $allparents = Category::select('id', 'name', '_lft', '_rgt', 'parent_id')
            ->get()
            ->toTree();

        // Get all cfields
        $cfields = [];
        if ($item) {
            $cfields = CategoryCField::with(['cField'])
                ->where('category_id', $item->id)
                ->orderBy('cfield_id', 'asc')
                ->paginate(Setting::get('back.perpage', 20));
        }

        $allcategories = Category::select('id AS value', 'name AS text')
            ->whereNull('parent_id')
            ->orderBy('name', 'asc')
            ->get();

        $allsubcategories = Category::select('id AS value', 'name AS text', 'parent_id')
            ->whereNotNull('parent_id')
            ->get();

        $allunits = CField::select('unit AS value', 'unit AS text')
            ->groupBy('unit')
            ->orderBy('unit', 'asc')
            ->get();

        // Get all brands
        $allbrands = Brand::select('id', 'name')
            ->orderBy('name', 'asc')
            ->get();

        return [
            'allparents' => $allparents,
            'cfields' => $cfields,
            'user' => Auth::user(),
            'allcategories' => $allcategories,
            'allsubcategories' => $allsubcategories,
            'allunits' => $allunits,
            'allbrands' => $allbrands,
        ];
    }

    /**
     * @return View
     * @throws AuthorizationException
     */
    public function create(): View
    {
        list($data, $mergeData) = parent::create1();

        return view($this->route . '.create', $data, $mergeData);
    }

    /**
     * @param $id
     * @return View
     * @throws AuthorizationException
     */
    public function edit($id): View
    {
        list($data, $mergeData) = parent::edit1($id);
        return view($this->route . '.edit', $data, $mergeData);
    }

    /**
     * @param CategoryStoreRequest $request
     * @return RedirectResponse
     * @throws AuthorizationException
     */
    public function store(CategoryStoreRequest $request): RedirectResponse
    {
        // Check authorization
        $this->authorize('create', $this->model);

        // Get request data
        $data = $request->only(
            'parent_id',
            'name',
            'status',
            'ordering',
            'description',
            'brands',
            'page_title',
            'meta_keywords',
            'meta_description',
            'alias',
            'nickname_1',
            'nickname_2',
            'nickname_3',
            'slug',
            'description_placeholder',
            'purchase_guide_link'
        );

        $user = Auth::user();
        if ($user->cant('status', $this->model)) {
            unset($data['status']);
        }

        if (!isset($data['brands']))
            $data['brands'] = [];

        // Get brands and convert to numbers
        $data['brands'] = Helper::convert2Numbers($data['brands']);

        // fix slug
        $data['slug'] = Str::slug($data['slug']);

        // Create object
        $category = Category::create($data);

        // Set brands
        $category->brands()->sync($data['brands']);

        Category::fixTree();

        // Save url_matas properties
        $category->url_meta()->create([
            'url' => route('site.category.products', ['category_id' => $category->id]),
            'brand_id' => null,
            'guaranty_id' => null,
            'type' => 'products',
            'page_title' => $data['page_title'],
            'meta_keywords' => $data['meta_keywords'],
            'meta_description' => $data['meta_description'],
            'description_top' => $data['description'],
        ]);

        return $this->redirect($request, $category->id, true);
    }

    /**
     * @param CategoryUpdateRequest $request
     * @param $id
     * @return RedirectResponse
     * @throws AuthorizationException
     */
    public function update(CategoryUpdateRequest $request, $id): RedirectResponse
    {
        // Check authorization
        $this->authorize('update', $this->model);

        // Get object
        $category = Category::findOrFail($id);

        // Get request data
        $data = $request->only(
            'parent_id',
            'name',
            'status',
            'ordering',
            'description',
            'brands',
            'page_title',
            'meta_keywords',
            'meta_description',
            'nickname_1',
            'nickname_2',
            'nickname_3',
            'description_placeholder',
            'purchase_guide_link'
        );

        if (is_null($category->parent_id)) {
            unset($data['purchase_guide_link']);
        }

        $user = Auth::user();
        if ($user->cant('status', $this->model)) {
            unset($data['status']);
        }

        if (!isset($data['brands']))
            $data['brands'] = [];

        // Get brands and convert to numbers
        $data['brands'] = Helper::convert2Numbers($data['brands']);

        // Update object
        $category->update($data);

        // update brands
        if ($category->brands()->count()) {
            $deleteBrands = array_diff($category->brands()->pluck('id')->toArray(), $data['brands']);
            $checkProductsIds = 0;
            $message = 'محصولاتی با برند های حذف شده وجود دارند:';
            foreach ($deleteBrands as $deleteBrand) {
                $checkProduct = Product::where('brand_id', $deleteBrand)->where('category_id', $category->id)->first();
                if ($checkProduct) {
                    if ($checkProductsIds < 5) {
                        $message .= "<br />";
                        $message .= "brand_id: " . $deleteBrand . "; product_id: " . $checkProduct->id;
                    } elseif ($checkProductsIds == 5) {
                        $message .= "<br />";
                        $message .= "...";
                    }

                    $checkProductsIds++;
                }
            }
            if ($checkProductsIds > 0) {
                return redirect()->back()->withErrors($message);
            }
        }

        $category->brands()->sync($data['brands']);

        Category::fixTree();

        // Save url_matas properties
        $category->url_meta->update([
            'page_title' => $data['page_title'],
            'meta_keywords' => $data['meta_keywords'],
            'meta_description' => $data['meta_description'],
            'description_top' => $data['description'],
        ]);

        // Return view
        return $this->redirect($request, $category->id);
    }

    /**
     * @param Request $request
     * @param $id
     * @return JsonResponse
     */
    public function loadAllCfields(Request $request, $id): JsonResponse
    {
        $category = Category::find($id);
        return response()->json(['allcfields' => $category->cFields()->orderBy('label')->get()], 200);
    }

    /**
     * @param Request $request
     * @param $id
     * @return void
     * @throws AuthorizationException
     */
    public function showingGroupBaseFilters(Request $request, $id): void
    {
        $category = Category::findOrFail($id);
        $this->authorize('update', $this->model);
        $category->update([
            'showing_group_base_filters' => $request->showing_group_base_filters
        ]);
    }
}
