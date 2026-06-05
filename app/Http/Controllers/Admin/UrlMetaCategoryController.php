<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\DestroyableTrait;
use App\Http\Controllers\PublishableTrait;
use App\Http\Requests\Admin\UrlMetaCategoryRequest;
use App\Models\UrlMeta;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\AdminController;
use App\Models\Category;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;

class UrlMetaCategoryController extends AdminController
{

    use DestroyableTrait, PublishableTrait;

    protected $model = 'App\Models\UrlMeta';
    protected $route = 'admin.category-url-metas';


    /**
     * @param Request $request
     * @return LengthAwarePaginator|View
     * @throws AuthorizationException
     */
    public function index(Request $request): LengthAwarePaginator|View
    {
        // Check authorization
        $this->authorize('_list', $this->model);


        if ($request->wantsJson()) {
            list($col, $dir) = explode('|', $request->input('sort', 'id|asc'));
            $q = $request->input('q', null);
            $per_page = Setting::get('back.perpage', 20);
            $category_id = $request->input('category_id', null);
            $parent_category_id = $request->input('parent_category_id', null);
            $urlmetas = UrlMeta::with(['category'])
                ->where(function ($query) use ($q) {
                    if ($q !== null) {
                        if (stripos($q, 'id:') === 0) {
                            $query->where('id', (int)substr($q, 3));
                        } else {
                            $query
                                ->orWhere('url', 'like', '%' . $q . '%')
                                ->orWhere('page_title', 'like', '%' . $q . '%');
                        }
                    }
                })
                ->whereNotNull('category_id')
                ->whereNull('brand_id')
                ->whereNull('guaranty_id')
                ->where('type', 'products')
                ->where(function ($query) use ($parent_category_id, $category_id) {
                    if ($parent_category_id !== null && $category_id == null) {
                        $query->where('category_id', $parent_category_id);
                    } elseif ($category_id !== null) {
                        $query->where('category_id', $category_id);
                    }
                })
                ->orderBy($col, $dir)
                ->paginate($per_page);


            return $urlmetas;
        }


        // page must loads without list

        $allcategories = Category::select('id AS value', 'name AS text')->whereNull('parent_id')->orderBy('name', 'asc')->get();
        $allsubcategories = Category::select('id AS value', 'name AS text', 'parent_id')->whereNotNull('parent_id')->get();


        return view($this->route . '.index',
            [
                'user' => Auth::user(),
                'allcategories' => $allcategories,
                'allsubcategories' => $allsubcategories,
            ]);
    }

    /**
     * @param null $item
     * @return array
     */
    protected function loadMergeData($item = null): array
    {
        // Get all categories
        $allcategories = Category::select('id', 'name', 'parent_id', '_lft', '_rgt')->get()->toTree();

        return [
            'allcategories' => $allcategories,
        ];
    }

    /**
     * @return array|View
     * @throws AuthorizationException
     */
    public function create(): View|array
    {
        list($data, $mergeData) = parent::create1();

        return view($this->route . '.create', $data, $mergeData);
    }


    /**
     * @param $id
     * @return array|View
     * @throws AuthorizationException
     */
    public function edit($id): View|array
    {
        list($data, $mergeData) = parent::edit1($id);

        if (!$data['urlmeta']->category_id || $data['urlmeta']->type != 'products') {
            abort(404);
        }

        return view($this->route . '.edit', $data, $mergeData);
    }


    /**
     * @param UrlMetaCategoryRequest $request
     * @return RedirectResponse
     * @throws AuthorizationException
     */
    public function store(UrlMetaCategoryRequest $request): RedirectResponse
    {
        // Check authorization
        $this->authorize('create', $this->model);


        // Get request data
        $data = $request->only('category_id', 'page_title', 'meta_description',
            'meta_keywords', 'description_top', 'description_bottom');

        $data['type'] = 'products';

        $category = Category::find($data['category_id']);

        if (!$category) {
            return redirect()->back()->with('danger', 'The url not found!');
        }


        $data['url'] = route('site.category.products', ['category_id' => $data['category_id']]);


        // Check for unique url
        $temp = UrlMeta::where('url', $data['url'])->first();
        if ($temp) {
            $link = '<p><a href="' . route('admin.category-url-metas.edit', [$temp->id]) . '"
                class="btn btn-sm btn-danger">' . __('View') . '</a></p>';
            return redirect()->back()->with('danger', __('The meta has already been enter for this url.') . $link);
        }


        // Create object
        $urlMeta = UrlMeta::create($data);


        return $this->redirect($request, $urlMeta->id, true);
    }


    /**
     * @param UrlMetaCategoryRequest $request
     * @param $id
     * @return RedirectResponse
     * @throws AuthorizationException
     */
    public function update(UrlMetaCategoryRequest $request, $id): RedirectResponse
    {
        // Check authorization
        $this->authorize('update', $this->model);


        // Get object
        $urlMeta = UrlMeta::findOrFail($id);

        // Get request data
        $data = $request->only('category_id', 'page_title', 'meta_description',
            'meta_keywords', 'description_top', 'description_bottom');

        $data['type'] = 'products';

        $category = Category::find($data['category_id']);

        if (!$category) {
            return redirect()->back()->with('danger', 'The url not found!');
        }

        $data['url'] = route('site.category.products', ['category_id' => $data['category_id']]);

        // Check for unique url
        $temp = UrlMeta::where('url', $data['url'])->first();
        if ($temp && $temp->id !== $urlMeta->id) {
            $link = '<p><a href="' . route('admin.category-url-metas.edit', [$temp->id]) . '"
                class="btn btn-sm btn-danger">' . __('View') . '</a></p>';
            return redirect()->back()->with('danger', __('The meta has already been enter for this url.') . $link);
        }


        // Update object
        $urlMeta->update($data);


        // Return view
        return $this->redirect($request, $urlMeta->id);
    }

}
