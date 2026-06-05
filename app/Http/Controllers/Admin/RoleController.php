<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\AdminController;
use App\Models\Module;
use Exception;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Models\Role;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\Admin\RoleRequest;
use App\Http\Controllers\DestroyableTrait;
use Illuminate\View\View;

class RoleController extends AdminController
{

    use DestroyableTrait;

    protected $model = 'App\Models\Role';
    protected $route = 'admin.roles';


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
            $per_page = Setting::get('back.perpage', 20);

            return Role::withCount(['activeUsers', 'blockUsers'])
                ->where(function ($query) use ($q) {
                    if ($q !== null) {
                        if (stripos($q, 'id:') === 0) {
                            $query->where('id', (int)substr($q, 3));
                        } else {
                            $query
                                ->where('name', 'like', '%' . $q . '%')
                                ->where('description', 'like', '%' . $q . '%');
                        }
                    }
                })
                ->orderBy($col, $dir)
                ->paginate($per_page);
        }

        return view($this->route . '.index',
            [
                'user' => Auth::user()
            ]);
    }

    /**
     * @return array|View
     * @throws AuthorizationException
     */
    public function create(): array|View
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
     * @param RoleRequest $request
     * @return RedirectResponse
     * @throws AuthorizationException
     */
    public function store(RoleRequest $request): RedirectResponse
    {
        // Check authorization
        $this->authorize('create', $this->model);


        // Get request data
        $data = $request->only('name', 'description', 'permissions', 'addtomodules', 'is_operator', 'is_sales_expert');


        if (!isset($data['permissions']))
            $data['permissions'] = [];


        // is_operator
        if (isset($data['is_operator'])) {
            if (empty($data['is_operator'])) {
                $data['is_operator'] = 0;
            } else {
                $data['is_operator'] = 1;
            }
        } else {
            $data['is_operator'] = 0;
        }


        // is_sales_expert
        if (isset($data['is_sales_expert'])) {
            if (empty($data['is_sales_expert'])) {
                $data['is_sales_expert'] = 0;
            } else {
                $data['is_sales_expert'] = 1;
            }
        } else {
            $data['is_sales_expert'] = 0;
        }


        // Create object
        $role = Role::create($data);


        // Add to all modules
        if (isset($data['addtomodules']) && $data['addtomodules']) {
            $data = [];

            $modules = Module::all();
            foreach ($modules as $i => $module) {
                $data['roles'] = $module->roles;
                $data['roles'][] = $role->id;
                $module->update($data);
            }
        }


        return $this->redirect($request, $role->id, true);
    }

    /**
     * @param RoleRequest $request
     * @param $id
     * @return RedirectResponse
     * @throws AuthorizationException
     */
    public function update(RoleRequest $request, $id): RedirectResponse
    {
        // Check authorization
        $this->authorize('update', $this->model);

        // Get object
        $role = Role::findOrFail($id);

        // Get request data
        $data = $request->only('name', 'description', 'permissions', 'is_operator', 'is_sales_expert');

        // is_operator
        if (isset($data['is_operator'])) {
            if (empty($data['is_operator'])) {
                $data['is_operator'] = 0;
            } else {
                $data['is_operator'] = 1;
            }
        } else {
            $data['is_operator'] = 0;
        }


        // is_sales_expert
        if (isset($data['is_sales_expert'])) {
            if (empty($data['is_sales_expert'])) {
                $data['is_sales_expert'] = 0;
            } else {
                $data['is_sales_expert'] = 1;
            }
        } else {
            $data['is_sales_expert'] = 0;
        }


        if (!isset($data['permissions']))
            $data['permissions'] = [];


        // Update object
        $role->update($data);


        // Return view
        return $this->redirect($request, $role->id);
    }


    /**
     * @param $id
     * @return JsonResponse|RedirectResponse
     * @throws AuthorizationException
     */
    public function destroy($id): JsonResponse|RedirectResponse
    {
        if (in_array((integer)$id, [1, 2, 3, 4])) {
            return redirect()->route($this->route . '.index')->with('danger', __('This role can not edit!'));
        }

        $role = Role::findOrFail($id);

        // Check authorization
        $this->authorize('delete', $role);

        try {
            $role->delete();
        } catch (Exception $e) {
            return response()->json($e->getMessage(), 500);
        }


        return response()->json([], 200);
    }

}
