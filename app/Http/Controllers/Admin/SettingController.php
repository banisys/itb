<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\SettingRequest;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\AdminController;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;

class SettingController extends AdminController
{

    protected $model = 'App\Models\Setting';
    protected $route = 'admin.settings';


    /**
     * @param Request $request
     * @return LengthAwarePaginator|View
     * @throws AuthorizationException
     */
    public function index(Request $request): LengthAwarePaginator|View
    {
        // Check authorization
        $this->authorize('_list', $this->model);

        list($col, $dir) = explode('|', $request->input('sort', 'id|asc'));
        $q = $request->input('q', null);

        $settings = Setting::where('status', 'p')
            ->where(function ($query) use ($q) {
                if ($q !== null) {
                    if (stripos($q, 'id:') === 0) {
                        $query->where('id', (int)substr($q, 3));
                    } else {
                        $query
                            ->orWhere('name', 'like', '%' . $q . '%')
                            ->orWhere('label', 'like', '%' . $q . '%')
                            ->orWhere('description', 'like', '%' . $q . '%');
                    }
                }
            })
            ->orderBy($col, $dir)
            ->paginate(50);

        if ($request->wantsJson()) {
            return $settings;
        }

        return view($this->route . '.index', compact('settings'), ['user' => Auth::user()])
            ->with('i', (request()->input('page', 1) - 1) * 50);
    }


    /**
     * @param $id
     * @return array|View
     * @throws AuthorizationException
     */
    public function edit($id): View|array
    {
        $data = parent::editData($id);

        return view($this->route . '.edit', $data);
    }


    /**
     * @param SettingRequest $request
     * @param $id
     * @return RedirectResponse
     * @throws AuthorizationException
     */
    public function update(SettingRequest $request, $id): RedirectResponse
    {
        // Check authorization
        $this->authorize('update', $this->model);

        // Get object
        $setting = Setting::findOrFail($id);

        // Get request data
        $data = $request->only('value');

        // Update object
        $setting->update($data);

        // Return view
        return $this->redirect($request, $setting->id);
    }

    /**
     * @return array|View
     * @throws AuthorizationException
     */
    public function create(): View|array
    {
        $this->authorize('create', $this->model);

        return view($this->route . '.create');
    }

    /**
     * @param Request $request
     * @return RedirectResponse
     * @throws AuthorizationException
     */
    public function store(Request $request): RedirectResponse
    {
        // Check authorization
        $this->authorize('create', $this->model);

        if(
            $request->name && $request->label &&
            $request->description && $request->type &&
            $request->value
        ) {
            $setting = Setting::create([
                'name' => $request->name,
                'label' => $request->label,
                'description' => $request->description,
                'type' => $request->type,
                'value' => $request->value,
                'values' => '[]',
                'status' => 'p',
            ]);

            return $this->redirect($request, $setting->id);
        }

        return redirect()->back()->withInput();
    }

    public function phpinfo()
    {
        phpinfo();
    }

}
