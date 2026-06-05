<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\DestroyableTrait;
use App\Http\Controllers\PublishableTrait;
use App\Http\Requests\Admin\LinkCategoryRequest;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\AdminController;
use App\Models\LinkCategory;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;

class LinkCategoryController extends AdminController
{

    use DestroyableTrait, PublishableTrait;

    protected $model = 'App\Models\LinkCategory';
    protected $route = 'admin.link-categories';


    /**
     * @param Request $request
     * @return LengthAwarePaginator|View
     * @throws AuthorizationException
     */
    public function index(Request $request): View|LengthAwarePaginator
    {
        // Check authorization
        $this->authorize('_list', $this->model);


        list($col, $dir) = explode('|', $request->input('sort', 'id|asc'));
        $q = $request->input('q', null);
        $status = $request->input('status', null);
        $per_page = Setting::get('back.perpage', 20);

        $linkcategories = LinkCategory::where(function ($query) use($q) {
            if ($q !== null) {
                if (stripos($q, 'id:') === 0)
                {
                    $query->where('id', (int) substr($q, 3));
                }
                else
                {
                    $query
                        ->orWhere('name', 'like', '%' . $q . '%');
                }
            }
        })
            ->where(function ($query) use ($status) {
                if ($status !== null) {
                    $query->where('status', $status);
                }
            })
            ->orderBy($col, $dir)
            ->paginate($per_page);

        if ($request->wantsJson()) {
            return $linkcategories;
        }


        return view($this->route . '.index',
            compact('linkcategories'),
            [
                'user' => Auth::user()
            ]);
    }


    /**
     * @return View|Factory|array|Application
     * @throws AuthorizationException
     */
    public function create(): View|Factory|array|Application
    {
        list($data, $mergeData) = parent::create1();

        return view($this->route . '.create', $data, $mergeData);
    }


    /**
     * @param $id
     * @return array|Application|Factory|View
     * @throws AuthorizationException
     */
    public function edit($id): View|Factory|array|Application
    {
        list($data, $mergeData) = parent::edit1($id);

        return view($this->route . '.edit', $data, $mergeData);
    }


    /**
     * @param LinkCategoryRequest $request
     * @return RedirectResponse
     * @throws AuthorizationException
     */
    public function store(LinkCategoryRequest $request): RedirectResponse
    {
        // Check authorization
        $this->authorize('create', $this->model);


        // Get request data
        $data = $request->only('name', 'status');
        $user = Auth::user();
        if ($user->cant('status', $this->model)) {
            unset($data['status']);
        }

        // Create object
        $linkcategory = LinkCategory::create($data);


        return $this->redirect($request, $linkcategory->id, true);
    }


    /**
     * @param LinkCategoryRequest $request
     * @param $id
     * @return RedirectResponse
     * @throws AuthorizationException
     */
    public function update(LinkCategoryRequest $request, $id): RedirectResponse
    {
        // Check authorization
        $this->authorize('update', $this->model);


        // Get object
        $linkcategory = LinkCategory::findOrFail($id);

        // Get request data
        $data = $request->only('name', 'status');
        $user = Auth::user();
        if ($user->cant('status', $this->model)) {
            unset($data['status']);
        }

        // Update object
        $linkcategory->update($data);


        // Return view
        return $this->redirect($request, $linkcategory->id);
    }

}
