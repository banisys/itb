<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\DestroyableTrait;
use App\Http\Controllers\PublishableTrait;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\AdminController;
use App\Models\Brand;
use App\Models\Setting;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\Admin\BrandRequest;
use Illuminate\Support\Str;

class BrandController extends AdminController
{

    use DestroyableTrait, PublishableTrait;

    protected $model = 'App\Models\Brand';
    protected $route = 'admin.brands';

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
            $q = $request->input('q', null);
            $status = $request->input('status', null);
            $category_id = $request->input('category_id', null);
            $per_page = Setting::get('back.perpage', 20);

            return Brand::where(function ($query) use ($q) {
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
                ->where(function ($query) use ($category_id) {
                    if ($category_id !== null) {
                        $ids = array_map(function ($b) {
                            return $b['id'];
                        }, Category::find($category_id)->brands->toArray());

                        $query->whereIn('id', $ids);
                    }
                })
                ->orderBy($col, $dir)
                ->paginate($per_page);
        }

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
     * @return View|LengthAwarePaginator
     * @throws AuthorizationException
     */
    public function create(): View|LengthAwarePaginator
    {
        parent::create1();

        return view($this->route . '.create');
    }

    /**
     * @param $id
     * @return View|LengthAwarePaginator
     * @throws AuthorizationException
     */
    public function edit($id): View|LengthAwarePaginator
    {
        $data = parent::editData($id);

        return view($this->route . '.edit', $data);
    }

    /**
     * @param BrandRequest $request
     * @return RedirectResponse
     * @throws AuthorizationException
     */
    public function store(BrandRequest $request): RedirectResponse
    {
        // Check authorization
        $this->authorize('create', $this->model);


        // Get request data
        $data = $request->only('name', 'page_title', 'meta_keywords',
            'meta_description', 'description', 'status');
        $user = Auth::user();
        if ($user->cant('status', $this->model)) {
            unset($data['status']);
        }

        // alias
        $data['alias'] = Str::slug($data['name']);


        // Create object
        $brand = Brand::create($data);


        return $this->redirect($request, $brand->id, true);
    }

    /**
     * @param BrandRequest $request
     * @param $id
     * @return RedirectResponse
     * @throws AuthorizationException
     */
    public function update(BrandRequest $request, $id): RedirectResponse
    {
        // Check authorization
        $this->authorize('update', $this->model);

        // Get object
        $brand = Brand::findOrFail($id);

        // Get request data
        $data = $request->only('name', 'page_title', 'meta_keywords',
            'meta_description', 'description', 'status');
        $user = Auth::user();
        if ($user->cant('status', $this->model)) {
            unset($data['status']);
        }

        // alias
        $data['alias'] = Str::slug($data['name']);

        // Update object
        $brand->update($data);


        // Return view
        return $this->redirect($request, $brand->id);
    }


}
