<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\DestroyableTrait;
use App\Http\Controllers\PublishableTrait;
use App\Http\Requests\Admin\GuarantyRequest;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\AdminController;
use App\Models\Guaranty;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;

class GuarantyController extends AdminController
{

    use DestroyableTrait, PublishableTrait;

    protected $model = 'App\Models\Guaranty';
    protected $route = 'admin.guaranties';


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

        $guaranties = Guaranty::where(function ($query) use ($q) {
            if ($q !== null) {
                if (stripos($q, 'id:') === 0) {
                    $query->where('id', (int)substr($q, 3));
                } else {
                    $query
                        ->orWhere('name', 'like', '%' . $q . '%')
                        ->orWhere('company_name', 'like', '%' . $q . '%')
                        ->orWhere('tel', 'like', '%' . $q . '%')
                        ->orWhere('fax', 'like', '%' . $q . '%')
                        ->orWhere('address', 'like', '%' . $q . '%')
                        ->orWhere('email', 'like', '%' . $q . '%')
                        ->orWhere('website', 'like', '%' . $q . '%');
                }
            }
        })

            // filter on status
            ->when($status !== null, function ($query) use ($status) {
                $query->filterStatus($status);
            })
            ->orderBy($col, $dir)
            ->paginate($per_page);


        foreach ($guaranties as $i => $guaranty) {
            if ($guaranty->image)
                $guaranty->image->url;
        }


        if ($request->wantsJson()) {
            return $guaranties;
        }

        return view($this->route . '.index', compact('guaranties'), ['user' => Auth::user()])
            ->with('i', (request()->input('page', 1) - 1) * $per_page);
    }


    /**
     * @return View|Factory|array|Application
     * @throws AuthorizationException
     */
    public function create(): View|Factory|array|Application
    {
        parent::create();

        return view($this->route . '.create');
    }


    /**
     * @param $id
     * @return array|Application|Factory|View
     * @throws AuthorizationException
     */
    public function edit($id): View|Factory|array|Application
    {
        $data = parent::editData($id);
        $user = Auth::user();

        $mergeData = [
            'user' => $user,
        ];

        return view($this->route . '.edit', $data, $mergeData);
    }


    /**
     * @param GuarantyRequest $request
     * @return RedirectResponse
     * @throws AuthorizationException
     */
    public function store(GuarantyRequest $request): RedirectResponse
    {
        // Check authorization
        $this->authorize('create', $this->model);


        // Get request data
        $data = $request->only('name', 'company_name', 'website', 'tel', 'fax',
            'address', 'email', 'score', 'description', 'page_title', 'meta_keywords',
            'meta_description', 'status', 'alias');
        $user = Auth::user();
        if ($user->cant('status', $this->model)) {
            unset($data['status']);
        }


        if (!$data['alias']) {
            $data['alias'] = 'گارانتی-' . str_replace(' ', '-', $data['name']);
        } else {
            $data['alias'] = str_replace(' ', '-', $data['alias']);
            if (mb_stripos($data['alias'], 'گارانتی-') !== 0) {
                $data['alias'] = 'گارانتی-' . $data['alias'];
            }
        }

        $data['score'] = (int)$data['score'];
        if ($data['score'] < 1) {
            $data['score'] = 1;
        }
        if ($data['score'] > 5) {
            $data['score'] = 5;
        }

        // Create object
        $guaranty = Guaranty::create($data);


        return $this->redirect($request, $guaranty->id, true);
    }


    /**
     * @param GuarantyRequest $request
     * @param $id
     * @return RedirectResponse
     * @throws AuthorizationException
     */
    public function update(GuarantyRequest $request, $id): RedirectResponse
    {
        // Check authorization
        $this->authorize('update', $this->model);


        // Get object
        $guaranty = Guaranty::findOrFail($id);

        // Get request data
        $data = $request->only('name', 'company_name', 'website', 'tel', 'fax',
            'address', 'email', 'score', 'description', 'page_title', 'meta_keywords',
            'meta_description', 'status', 'alias');
        $user = Auth::user();
        if ($user->cant('status', $this->model)) {
            unset($data['status']);
        }


        if (!$data['alias']) {
            $data['alias'] = 'گارانتی-' . str_replace(' ', '-', $data['name']);
        } else {
            $data['alias'] = str_replace(' ', '-', $data['alias']);
            if (mb_stripos($data['alias'], 'گارانتی-') !== 0) {
                $data['alias'] = 'گارانتی-' . $data['alias'];
            }
        }

        $data['score'] = (int)$data['score'];
        if ($data['score'] < 1) {
            $data['score'] = 1;
        }
        if ($data['score'] > 5) {
            $data['score'] = 5;
        }


        // Update object
        $guaranty->update($data);


        // Return view
        return $this->redirect($request, $guaranty->id);
    }

}
