<?php

namespace App\Http\Controllers\Admin;

use App\Models\BannerService;
use App\Http\Controllers\DestroyableTrait;
use App\Http\Controllers\PublishableTrait;
use App\Http\Requests\Admin\BannerRequest;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\AdminController;
use App\Models\Banner;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;

class BannerController extends AdminController
{

    use DestroyableTrait, PublishableTrait;

    protected $model = 'App\Models\Banner';
    protected $route = 'admin.banners';

    /**
     * @param Request $request
     * @return View|LengthAwarePaginator
     * @throws AuthorizationException
     */
    public function index(Request $request): View|LengthAwarePaginator
    {
        // Check authorization
        $this->authorize('_list', $this->model);


	    list($col, $dir) = explode('|', $request->input('sort', 'id|asc'));
		$q = $request->input('q', null);
        $status = $request->input('status', null);
        $position = $request->input('position', null);
        $per_page = Setting::get('back.perpage', 20);

	    $banners = Banner::where(function ($query) use($q) {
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
            ->where(function ($query) use($status) {
                if ($status !== null) {
                    $query->where('status', $status);
                }
            })
            ->where(function ($query) use($position) {
                if ($position !== null) {
                    $query->where('position', $position);
                }
            })
		    ->orderBy($col, $dir)
            ->paginate($per_page);

	    if ($request->wantsJson()) {
		    return $banners;
	    }

        $positions = BannerService::$positions;

	    return view($this->route . '.index', compact('banners'),
            [
	            'user' => Auth::user(),
                'positions' => $positions,
            ])
		    ->with('i', (request()->input('page', 1) - 1) * $per_page);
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
        $data = parent::edit1($id);

        return view($this->route . '.edit', $data);
    }

    /**
     * @param BannerRequest $request
     * @return RedirectResponse
     * @throws AuthorizationException
     */
    public function store(BannerRequest $request): RedirectResponse
    {
        // Check authorization
        $this->authorize('create', $this->model);


        // Get request data
        $data = $request->only('title', 'num_days', 'price', 'position', 'status');
        $user = Auth::user();
        if ($user->cant('status', $this->model)) {
            unset($data['status']);
        }

        // Create object
        $banner = Banner::create($data);


        return $this->redirect($request, $banner->id, true);
    }

    /**
     * @param BannerRequest $request
     * @param $id
     * @return RedirectResponse
     * @throws AuthorizationException
     */
    public function update(BannerRequest $request, $id): RedirectResponse
    {
        // Check authorization
        $this->authorize('update', $this->model);


        // Get object
        $banner = Banner::findOrFail($id);

        // Get request data
        $data = $request->only('title', 'num_days', 'price', 'position', 'status');
        $user = Auth::user();
        if ($user->cant('status', $this->model)) {
            unset($data['status']);
        }

        //dd($data);
        // Update object
        $banner->update($data);


        // Return view
        return $this->redirect($request, $banner->id);
    }

}
