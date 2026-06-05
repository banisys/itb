<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\DestroyableTrait;
use App\Http\Controllers\PublishableTrait;
use App\Http\Requests\Admin\LinkRequest;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\AdminController;
use App\Models\Link;
use App\Models\LinkCategory;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;

class LinkController extends AdminController
{

    use DestroyableTrait, PublishableTrait;

    protected $model = 'App\Models\Link';
    protected $route = 'admin.links';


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
        $link_category_id = $request->input('link_category_id', null);
        $per_page = Setting::get('back.perpage', 20);

        $links = Link::with('category')
            ->where(function ($query) use($q) {
                if ($q !== null) {
                    if (stripos($q, 'id:') === 0)
                    {
                        $query->where('id', (int) substr($q, 3));
                    }
                    else
                    {
                        $query
                            ->orWhere('title', 'like', '%' . $q . '%')
                            ->orWhere('url', 'like', '%' . $q . '%');
                    }
                }
            })
            ->where(function ($query) use ($status) {
                if ($status !== null) {
                    $query->where('status', $status);
                }
            })
            ->where(function ($query) use ($link_category_id) {
                if ($link_category_id !== null) {
                    $query->where('link_category_id', $link_category_id);
                }
            })
            ->orderBy($col, $dir)
            ->paginate($per_page);

        if ($request->wantsJson()) {
            return $links;
        }

        return view($this->route . '.index',
            compact('links'),
            [
                'user' => Auth::user(),
                'alllinkcategories' => LinkCategory::select('id AS value', 'name AS text')
                    ->get(),
            ]);
    }

    /**
     * @return array
     */
    protected function loadMergeData(): array
    {
        // Get all alllinkcategories
        return [
            'alllinkcategories' => LinkCategory::select('id', 'name')
                ->get(),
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
    public function edit($id): array|View
    {
        list($data, $mergeData) = parent::edit1($id);

        return view($this->route . '.edit', $data, $mergeData);
    }


    /**
     * @param LinkRequest $request
     * @return RedirectResponse
     * @throws AuthorizationException
     */
    public function store(LinkRequest $request): RedirectResponse
    {
        // Check authorization
        $this->authorize('create', $this->model);


        // Get request data
        $data = $request->only('link_category_id', 'title', 'url', 'ordering', 'status');
        $user = Auth::user();
        if ($user->cant('status', $this->model)) {
            unset($data['status']);
        }

        // Create object
        $link = Link::create($data);


        return $this->redirect($request, $link->id, true);
    }


    /**
     * @param LinkRequest $request
     * @param $id
     * @return RedirectResponse
     * @throws AuthorizationException
     */
    public function update(LinkRequest $request, $id): RedirectResponse
    {
        // Check authorization
        $this->authorize('update', $this->model);


        // Get object
        $link = Link::findOrFail($id);

        // Get request data
        $data = $request->only('link_category_id', 'title', 'url', 'ordering', 'status');
        $user = Auth::user();
        if ($user->cant('status', $this->model)) {
            unset($data['status']);
        }

        // Update object
        $link->update($data);


        // Return view
        return $this->redirect($request, $link->id);
    }

}
