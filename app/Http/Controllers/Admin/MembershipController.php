<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\DestroyableTrait;
use App\Http\Controllers\PublishableTrait;
use App\Http\Requests\Admin\MembershipRequest;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\AdminController;
use App\Models\Membership;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;

class MembershipController extends AdminController
{

    use DestroyableTrait, PublishableTrait;

    protected $model = 'App\Models\Membership';
    protected $route = 'admin.memberships';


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
        $status = $request->input('status', null);
        $per_page = Setting::get('back.perpage', 20);

	    $memberships = Membership::where(function ($query) use($q) {
				if ($q !== null) {
					if (stripos($q, 'id:') === 0)
					{
						$query->where('id', (int) substr($q, 3));
					}
					else
					{
						$query
							->orWhere('title', 'like', '%' . $q . '%')
							->orWhere('num_days', 'like', '%' . $q . '%')
							->orWhere('price', 'like', '%' . $q . '%');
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
		    return $memberships;
	    }

	    return view($this->route . '.index', compact('memberships'), ['user' => Auth::user()])
		    ->with('i', (request()->input('page', 1) - 1) * $per_page);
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
     * @return array|View
     * @throws AuthorizationException
     */
    public function edit($id): array|View
    {
        $data = parent::editData($id);

        return view($this->route . '.edit', $data);
    }


    /**
     * @param MembershipRequest $request
     * @return RedirectResponse
     * @throws AuthorizationException
     */
    public function store(MembershipRequest $request): RedirectResponse
    {
        // Check authorization
        $this->authorize('create', $this->model);


        // Get request data
        $data = $request->only('title', 'days_count', 'prices_count', 'price', 'status');
        $user = Auth::user();
        if ($user->cant('status', $this->model)) {
            unset($data['status']);
        }

        // Create object
        $membership = Membership::create($data);


        return $this->redirect($request, $membership->id, true);
    }


    /**
     * @param MembershipRequest $request
     * @param $id
     * @return RedirectResponse
     * @throws AuthorizationException
     */
    public function update(MembershipRequest $request, $id): RedirectResponse
    {
        // Check authorization
        $this->authorize('update', $this->model);


        // Get object
        $membership = Membership::findOrFail($id);

        // Get request data
        $data = $request->only('title', 'days_count', 'prices_count', 'price', 'status');
        $user = Auth::user();
        if ($user->cant('status', $this->model)) {
            unset($data['status']);
        }

        // Update object
        $membership->update($data);


        // Return view
        return $this->redirect($request, $membership->id);
    }

}
