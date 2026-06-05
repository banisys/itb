<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\DestroyableTrait;
use App\Http\Controllers\PublishableTrait;
use App\Http\Requests\Admin\MenuRequest;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\AdminController;
use App\Models\Menu;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;

class MenuController extends AdminController
{

    use DestroyableTrait, PublishableTrait;

    protected $model = 'App\Models\Menu';
    protected $route = 'admin.menus';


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
            $status = $request->input('status', null);
            $parent_id = $request->input('parent_id', null);
            $per_page = Setting::get('back.perpage', 20);

            return Menu::withCount('children')
                ->where(function ($query) use ($q) {
                    if ($q !== null) {
                        if (stripos($q, 'id:') === 0) {
                            $query->where('id', (int)substr($q, 3));
                        } else {
                            $query
                                ->orWhere('name', 'like', '%' . $q . '%')
                                ->orWhere('link', 'like', '%' . $q . '%')
                                ->orWhere('comment', 'like', '%' . $q . '%');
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

        $allParents = Menu::get();

        return view($this->route . '.index',
            [
                'user' => Auth::user(),
                'allParents' => $allParents,
            ]);
    }

    /**
     * @return array
     */
    protected function loadMergeData(): array
    {
        // get all allParents
        $allParents = Menu::get()->toTree();

        return [
            'allParents' => $allParents,
        ];
    }


    /**
     * @param $parent_id
     * @param Request $request
     * @return LengthAwarePaginator|View
     * @throws AuthorizationException
     */
    public function customCreate($parent_id, Request $request): LengthAwarePaginator|View
    {
        list($data, $mergeData) = parent::create1();

        $data['parent_id'] = $parent_id;

        return view($this->route . '.create', $data, $mergeData);
    }


    /**
     * @param $id
     * @return array|View
     * @throws AuthorizationException
     */
    public function edit($id): array|View
    {
        list($data, $mergeData) = parent::edit1($id);

        return view($this->route . '.edit', $data, $mergeData);
    }


    /**
     * @param MenuRequest $request
     * @return RedirectResponse
     * @throws AuthorizationException
     */
    public function store(MenuRequest $request): RedirectResponse
    {
        // Check authorization
        $this->authorize('create', $this->model);


        // Get request data
        $data = $request->only('name', 'link', 'ordering', 'status', 'comment', 'parent_id');
        $user = Auth::user();
        if ($user->cant('status', $this->model)) {
            unset($data['status']);
        }

        // Create object
        $menu = Menu::create($data);


        Menu::fixTree();


        return $this->redirect($request, $menu->id, true);
    }

    /**
     * @param MenuRequest $request
     * @param $id
     * @return RedirectResponse
     * @throws AuthorizationException
     */
    public function update(MenuRequest $request, $id): RedirectResponse
    {
        // Check authorization
        $this->authorize('update', $this->model);


        // Get object
        $menu = Menu::findOrFail($id);

        // Get request data
        $data = $request->only('name', 'link', 'ordering', 'status', 'comment', 'parent_id');
        $user = Auth::user();
        if ($user->cant('status', $this->model)) {
            unset($data['status']);
        }

        // Update object
        $menu->update($data);


        Menu::fixTree();

        // Return view
        return $this->redirect($request, $menu->id);
    }

}
