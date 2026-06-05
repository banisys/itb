<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\CFieldRequest;
use App\Http\Controllers\AdminController;
use App\Models\Category;
use App\Models\CField;
use App\Models\Setting;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Class CFieldController
 * @package App\Http\Controllers\Admin
 */
class CFieldController extends AdminController
{
    protected $model = 'App\Models\CField';
    protected $route = 'admin.c-fields';

    /**
     * @return View
     * @throws AuthorizationException
     */
    public function create(): View
    {
        list($data, $mergeData) = parent::create1();

        return view('admin.c-fields.create', $data, $mergeData);
    }

    /**
     * @param $id
     * @return View
     * @throws AuthorizationException
     */
    public function edit($id): View
    {
        list($data, $mergeData) = parent::edit1($id);

        return view('admin.c-fields.edit', $data, $mergeData);
    }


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
        $unit = $request->input('unit', null);
        $category_id = $request->input('category_id', null);
        $not_category_id = $request->input('not_category_id', null);
        $g_cfield_id = $request->input('g_cfield_id', null);
        $parent_category_id = $request->input('parent_category_id', null);
        $depend_category_id = $request->input('depend_category_id', null);
        $per_page = Setting::get('back.perpage', 20);

        $taken_ids = array_map(function ($c) {
            return $c->cfield_id;
        }, DB::table('api_category_cfield')
            ->select('cfield_id')
            ->where('category_id', $depend_category_id)
            ->get()
            ->toArray());

        $taken_ids[] = 0;
        $taken_ids = join(',', $taken_ids);

        //dd($taken_ids);

        $cfields = CField::select('api_cfields.*', DB::raw('id in (' . $taken_ids . ') as disabled'))
            ->where(function ($query) use ($q) {
                if ($q !== null) {
                    if (stripos($q, 'id:') === 0) {
                        $query->where('id', (int)substr($q, 3));
                    } else {
                        $query
                            ->where('label', 'like', '%' . $q . '%')
                            ->orWhere('name', 'like', '%' . $q . '%');
                    }
                }
            })
            ->where(function ($query) use ($category_id, $parent_category_id) {
                $cat_id = null;
                if ($category_id !== null) {
                    $cat_id = $category_id;
                } elseif ($parent_category_id !== null) {
                    $cat_id = $parent_category_id;
                }

                if ($cat_id !== null) {
                    $ids = array_map(function ($c) {
                        return $c->cfield_id;
                    }, DB::table('api_category_cfield')
                        ->select('cfield_id')
                        ->where('category_id', $cat_id)
                        ->get()
                        ->toArray());

                    $query->whereIn('id', $ids);
                }
            })
            ->where(function ($query) use ($status) {
                if ($status !== null) {
                    $query->where('status', $status);
                }
            })
            ->where(function ($query) use ($unit) {
                if ($unit !== null) {
                    $query->where('unit', $unit);
                }
            })
            /*->where(function ($query) use ($not_category_id) {
                if ($not_category_id !== null) {
                    $query->whereDoesntHave('gCfields', function ($query) use ($not_category_id) {
                        $query->where('category_id', $not_category_id);
                    });
                }
            })*/
            ->where(function ($query) use ($g_cfield_id) {
                if ($g_cfield_id !== null) {
                    $query->whereHas('gCfields', function ($query) use ($g_cfield_id) {
                        $query->where('id', $g_cfield_id);
                    });
                }
            })
            ->orderBy($col, $dir)->paginate($per_page);


        if ($request->wantsJson()) {
            return $cfields;
        }


        $allcategories = Category::select('id AS value', 'name AS text')
            ->whereNull('parent_id')
            ->orderBy('name', 'asc')
            ->get();

        $allsubcategories = Category::select('id AS value', 'name AS text', 'parent_id')
            ->whereNotNull('parent_id')
            ->get();

        $allunits = CField::select('unit AS value', 'unit AS text')
            ->groupBy('unit')
            ->orderBy('unit', 'asc')
            ->get();


        return view('admin.c-fields.index',
            compact('cfields'),
            [
                'user' => Auth::user(),
                'allunits' => $allunits,
                'allcategories' => $allcategories,
                'allsubcategories' => $allsubcategories,
            ]);
    }

    /**
     * @param null $item
     * @return array
     */
    protected function loadMergeData($item = null): array
    {
        // Get all categories
        $allcategories = Category::select('id', 'name', '_lft', '_rgt', 'parent_id')
            ->orderBy('ordering', 'asc')
            ->get()
            ->toTree();

        $isCheckedCategory = function ($id) use ($item) {
            $assigned_categories = $item ? $item->categories->pluck('id')->toArray() : [];
            return in_array($id, $assigned_categories);
        };
        $isForAd = function ($id) use ($item) {
            if ($item) {
                $categories = $item->categoriesWithPivot->where('id', $id)->values();
                if (count($categories)) {
                    return $categories[0]->pivot->ad == 1;
                }
            }

            return false;
        };

        return [
            'allcategories' => $allcategories,
            'isCheckedCategory' => $isCheckedCategory,
            'isForAd' => $isForAd,
        ];
    }

    /**
     * @param CFieldRequest $request
     * @return RedirectResponse
     * @throws AuthorizationException
     */
    public function store(CFieldRequest $request): RedirectResponse
    {
        // Check authorization
        $this->authorize('create', $this->model);


        // Get request data
        $data = $request->only('label', 'name', 'unit', 'status', 'categories');
        $user = Auth::user();
        if ($user->cant('status', $this->model)) {
            unset($data['status']);
        }
        $data['type'] = 'text';
        $data['name'] = '';  //$request -> name ?:
        $data['values'] = '[]';

        $data['categories'] = isset($data['categories']) ? $data['categories'] : [];

        // Create object
        $cfield = CField::create($data);


        // Sync assignment to categories
        $cfield->categories()->sync($data['categories']);


        return $this->redirect($request, $cfield->id, true);
    }

    /**
     * @param CFieldRequest $request
     * @param $id
     * @return RedirectResponse
     * @throws AuthorizationException
     */
    public function update(CFieldRequest $request, $id): RedirectResponse
    {
        // Check authorization
        $this->authorize('update', $this->model);


        // Get object
        $cfield = CField::findOrFail($id);

        // Get request data
        $data = $request->only('label', 'unit', 'status', 'categories', 'ad_categories');

        $user = Auth::user();
        if ($user->cant('status', $this->model)) {
            unset($data['status']);
        }

        $data['type'] = 'text';
        //$data['name'] = '';
        $data['values'] = '[]';

        $data['categories'] = $data['categories'] ?? [];

        // Update object
        // dd($data);
        $cfield->update($data);


        // Sync assignment to categories
        $cfield->categories()->sync($data['categories']);

        // Sync assignment to ad_categories
        DB::table('api_category_cfield')->where('cfield_id', $id)->update(['ad' => 0]);
        if (isset($data['ad_categories'])) {
            DB::table('api_category_cfield')
                ->whereIn('category_id', $data['ad_categories'])
                ->where('cfield_id', $id)
                ->update(['ad' => 1]);
        }

        // Return view
        return $this->redirect($request, $cfield->id);
    }
}
