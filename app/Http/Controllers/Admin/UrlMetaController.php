<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\DestroyableTrait;
use App\Http\Controllers\PublishableTrait;
use App\Http\Requests\Admin\UrlMetaRequest;
use App\Models\UrlMeta;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\AdminController;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;

class UrlMetaController extends AdminController
{

    use DestroyableTrait, PublishableTrait;

    protected $model = 'App\Models\UrlMeta';
    protected $route = 'admin.url-metas';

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
            $per_page = Setting::get('back.perpage', 20);
            return UrlMeta::where(function ($query) use ($q) {
                if ($q !== null) {
                    if (stripos($q, 'id:') === 0) {
                        $query->where('id', (int)substr($q, 3));
                    } else {
                        $query
                            ->orWhere('url', 'like', '%' . $q . '%')
                            ->orWhere('page_title', 'like', '%' . $q . '%');
                    }
                }
            })
                ->orderBy($col, $dir)
                ->paginate($per_page);
        }


        // page must loads without list

        return view($this->route . '.index',
            [
                'user' => Auth::user(),
            ]);
    }

    /**
     * @param null $item
     * @return array
     */
    protected function loadMergeData($item = null): array
    {
        return [
        ];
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
     * @param UrlMetaRequest $request
     * @return RedirectResponse
     * @throws AuthorizationException
     */
    public function store(UrlMetaRequest $request): RedirectResponse
    {
        // Check authorization
        $this->authorize('create', $this->model);

        // Get request data
        $data = $request->only('url', 'page_title', 'meta_description', 'meta_keywords',
            'description_top', 'description_bottom');

        // Check for unique url
        $temp = UrlMeta::where('url', $data['url'])->first();
        if ($temp) {
            $link = '<p><a href="' . route('admin.url-metas.edit', [$temp->id]) . '"
                class="btn btn-sm btn-danger">' . __('View') . '</a></p>';
            return redirect()->back()->with('danger', __('The url has already been enter.') . $link);
        }


        // Create object
        $urlMeta = UrlMeta::create($data);


        return $this->redirect($request, $urlMeta->id, true);
    }


    /**
     * @param UrlMetaRequest $request
     * @param $id
     * @return RedirectResponse
     * @throws AuthorizationException
     */
    public function update(UrlMetaRequest $request, $id): RedirectResponse
    {
        // Check authorization
        $this->authorize('update', $this->model);

        // Get object
        $urlMeta = UrlMeta::findOrFail($id);

        // Get request data
        $data = $request->only('url', 'page_title', 'meta_description', 'meta_keywords',
            'description_top', 'description_bottom');


        // Check for unique url
        $temp = UrlMeta::where('url', $data['url'])->first();
        if ($temp && $temp->id !== $urlMeta->id) {
            $link = '<p><a href="' . route('admin.url-metas.edit', [$temp->id]) . '"
                class="btn btn-sm btn-danger">' . __('View') . '</a></p>';
            return redirect()->back()->with('danger', __('The url has already been enter.') . $link);
        }


        // Update object
        $urlMeta->update($data);


        // Return view
        return $this->redirect($request, $urlMeta->id);
    }

}
