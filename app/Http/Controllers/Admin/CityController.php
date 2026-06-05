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
use App\Models\City;
use App\Models\State;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\Admin\CityRequest;

class CityController extends AdminController
{

    use DestroyableTrait, PublishableTrait;

    protected $model = 'App\Models\City';
    protected $route = 'admin.cities';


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
        $state_id = $request->input('state_id', null);
        $per_page = Setting::get('back.perpage', 20);


        $cities = City::with('state')
            ->where(function ($query) use ($q) {
                if ($q !== null) {
                    if (stripos($q, 'id:') === 0) {
                        $query->where('id', (int)substr($q, 3));
                    } else {
                        $query->where('name', 'like', '%' . $q . '%');
                    }
                }
            })
            ->where(function ($query) use ($state_id) {
                if ($state_id !== null) {
                    $query->where('state_id', $state_id);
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
            return $cities;
        }

        $allstates = State::select('id AS value', 'name AS text')->orderBy('name', 'asc')->get();

        return view($this->route . '.index',
            compact('cities'),
            [
                'user' => Auth::user(),
                'allstates' => $allstates,
            ]);
    }

    /**
     * @return array
     */
    protected function loadMergeData(): array
    {
        // Get all states
        $allstates = State::select('id', 'name')
            ->orderBy('name', 'asc')
            ->get();

        return [
            'allstates' => $allstates,
        ];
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
     * @param CityRequest $request
     * @return RedirectResponse
     * @throws AuthorizationException
     */
    public function store(CityRequest $request): RedirectResponse
    {
        // Check authorization
        $this->authorize('create', $this->model);


        // Get request data
        $data = $request->only('name', 'state_id', 'ordering', 'status');
        $user = Auth::user();
        if ($user->cant('status', $this->model)) {
            unset($data['status']);
        }

        // Create object
        $city = City::create($data);


        return $this->redirect($request, $city->id, true);
    }


    /**
     * @param CityRequest $request
     * @param $id
     * @return RedirectResponse
     * @throws AuthorizationException
     */
    public function update(CityRequest $request, $id): RedirectResponse
    {
        // Check authorization
        $this->authorize('update', $this->model);


        // Get object
        $city = City::findOrFail($id);

        // Get request data
        $data = $request->only('name', 'state_id', 'ordering', 'status');
        $user = Auth::user();
        if ($user->cant('status', $this->model)) {
            unset($data['status']);
        }

        // Update object
        $city->update($data);


        // Return view
        return $this->redirect($request, $city->id);
    }

}
