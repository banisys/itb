<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\AdminController;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Models\Page;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\Admin\PageRequest;
use App\Http\Controllers\PublishableTrait;

class PageController extends AdminController
{

    use PublishableTrait;

    protected $model = 'App\Models\Page';
    protected $route = 'admin.pages';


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
            $type = $request->input('type', null);
            $status = $request->input('status', null);
            $per_page = Setting::get('back.perpage', 20);

            return Page::select('id', 'name', 'label', 'title', 'route_uri', 'route_name', 'type', 'page_title', 'meta_keywords',
                'meta_description', 'css_class', 'status')
                ->where(function ($query) use ($q) {
                    if ($q !== null) {
                        if (stripos($q, 'id:') === 0) {
                            $query->where('id', (int)substr($q, 3));
                        } else {
                            $query
                                ->orWhere('name', 'like', '%' . $q . '%')
                                ->orWhere('page_title', 'like', '%' . $q . '%')
                                ->orWhere('meta_keywords', 'like', '%' . $q . '%');
                        }
                    }
                })
                ->where(function ($query) use ($type) {
                    if ($type !== null) {
                        $query->where('type', $type);
                    }
                })
                ->where(function ($query) use ($status) {
                    if ($status !== null) {
                        $query->where('status', $status);
                    }
                })
                ->orderBy($col, $dir)
                ->paginate($per_page);
        }

        return view($this->route . '.index', ['user' => Auth::user()]);
    }


    /**
     * @param $id
     * @return array|View
     * @throws AuthorizationException
     */
    public function edit($id): array|View
    {
        $data = parent::editData($id);
        $mergeData = [];

        return view($this->route . '.edit', $data, $mergeData);
    }

    /**
     * @param PageRequest $request
     * @param $id
     * @return RedirectResponse
     * @throws AuthorizationException
     */
    public function update(PageRequest $request, $id): RedirectResponse
    {
        // Check authorization
        $this->authorize('update', $this->model);


        // Get page
        $page = Page::findOrFail($id);

        // Get request data
        $data = $request->only('label', 'title', 'route_uri', 'route_name', 'type',
            'page_title', 'meta_keywords', 'meta_description', 'description',
            'css_class', 'status', 'parent_id');
        $user = Auth::user();
        if ($user->cant('status', $this->model)) {
            unset($data['status']);
        }

        // Update page
        $page->update($data);


        Page::fixTree();


        // Return view
        return $this->redirect($request, $page->id);
    }

}
