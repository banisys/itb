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
use App\Models\State;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\Admin\StateRequest;

class StateController extends AdminController
{

    use DestroyableTrait, PublishableTrait;

    protected $model = 'App\Models\State';
    protected $route = 'admin.states';


    /**
     * @param Request $request
     * @return LengthAwarePaginator|View
     * @throws AuthorizationException
     */
    public function index(Request $request): LengthAwarePaginator|View
    {
        // Check authorization
        $this->authorize('_list', $this->model);


        list($col, $dir) = explode('|', $request->input('sort', 'ordering|asc'));
        $q = $request->input('q', null);
        $status = $request->input('status', null);
        $per_page = Setting::get('back.perpage', 20);

        $states = State::withCount('cities')
            ->where(function ($query) use ($q) {
                if ($q !== null) {
                    if (stripos($q, 'id:') === 0) {
                        $query->where('id', (int)substr($q, 3));
                    } else {
                        $query->where('name', 'like', '%' . $q . '%');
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
            return $states;
        }


        return view($this->route . '.index',
            compact('states'),
            [
                'user' => Auth::user()
            ]);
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

        return view($this->route . '.edit', $data, $mergeData);
    }


    /**
     * @param StateRequest $request
     * @return RedirectResponse
     * @throws AuthorizationException
     */
    public function store(StateRequest $request): RedirectResponse
    {
        // Check authorization
        $this->authorize('create', $this->model);

        // Get request data
        $data = $request->only('name', 'ordering', 'status');
        $user = Auth::user();
        if ($user->cant('status', $this->model)) {
            unset($data['status']);
        }

        // Create object
        $state = State::create($data);

        return $this->redirect($request, $state->id, true);
    }


    /**
     * @param StateRequest $request
     * @param $id
     * @return RedirectResponse
     * @throws AuthorizationException
     */
    public function update(StateRequest $request, $id): RedirectResponse
    {
        // Check authorization
        $this->authorize('update', $this->model);

        // Get object
        $state = State::findOrFail($id);

        // Get request data
        $data = $request->only('name', 'ordering', 'status');
        $user = Auth::user();
        if ($user->cant('status', $this->model)) {
            unset($data['status']);
        }

        // Update object
        $state->update($data);

        // Return view
        return $this->redirect($request, $state->id);
    }

}
