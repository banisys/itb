<?php

namespace App\Http\Controllers\Admin;

use App\Models\Category;
use App\Models\File;
use App\Helpers\Helper;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DestroyableTrait;
use App\Models\Module;
use App\Models\Moduleposition;
use App\Models\SpecialSuggestion;
use App\Models\Widget;
use App\Models\Widgettype;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Models\Page;
use App\Models\Setting;
use App\Models\Role;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\Admin\WidgetRequest;
use Illuminate\Support\Facades\DB;

class WidgetController extends AdminController
{

    use DestroyableTrait;

    protected $model = 'App\Models\Widget';
    protected $route = 'admin.widgets';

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
        $role_id = $request->input('role_id', null);
        $status = $request->input('status', null);
        $moduleposition_id = $request->input('moduleposition_id', null);
        $widgettype_id = $request->input('widgettype_id', null);
        $per_page = Setting::get('back.perpage', 20);

        $widgets = Widget::with(['module.moduleposition', 'widgettype'])
            ->where(function ($query) use ($q) {
                if ($q !== null) {
                    if (stripos($q, 'id:') === 0) {
                        $query->where('id', (int)substr($q, 3));
                    } else {
                        $query
                            ->orWhere('title', 'like', '%' . $q . '%')
                            ->orWhere('content', 'like', '%' . $q . '%');
                    }
                }
            })
            ->where(function ($query) use ($status) {
                if ($status !== null) {
                    $module_ids = array_map(function ($m) {
                        return $m['id'];
                    }, Module::where('status', $status)->get()->toArray());

                    $query->whereIn('module_id', $module_ids);
                }
            })
            ->where(function ($query) use ($moduleposition_id) {
                if ($moduleposition_id !== null) {
                    $module_ids = array_map(function ($m) {
                        return $m['id'];
                    }, Module::where('moduleposition_id', $moduleposition_id)->get()->toArray());

                    $query->whereIn('module_id', $module_ids);
                }
            })
            ->where(function ($query) use ($widgettype_id) {
                if ($widgettype_id !== null) {
                    $query->where('widgettype_id', $widgettype_id);
                }
            })
            ->where(function ($query) use ($role_id) {
                if ($role_id !== null) {

                    $module_ids = array_map(function ($m) {
                        return $m['id'];
                    }, Module::has('widget')
                        ->select('id')
                        ->where(function ($query) use ($role_id) {
                            $query
                                ->orWhere('roles', 'like', '[' . $role_id . ',%')
                                ->orWhere('roles', 'like', '%,' . $role_id . ',%')
                                ->orWhere('roles', 'like', '%,' . $role_id . ']')
                                ->orWhere('roles', 'like', '[' . $role_id . ']');
                        })
                        ->get()
                        ->toArray());

                    $query->whereIn('module_id', $module_ids);
                }
            })
            ->orderBy($col, $dir)
            ->paginate($per_page);


        if ($request->wantsJson()) {
            return $widgets;
        }

        $allRoles = Role::select('id as value', 'name as text')->get();
        $allWidgetTypes = Widgettype::select('id as value', 'label as text')->get();

        $allmodulepositions = Moduleposition::select('id as value', DB::raw('CONCAT(name, " (", label, ")") as text'))
            ->where('label', 'not like', '%بنر%')
            ->get();

        return view($this->route . '.index', compact('widgets'),
            [
                'user' => Auth::user(),
                'allmodulepositions' => $allmodulepositions,
                'allwidgettypes' => $allWidgetTypes,
                'allroles' => $allRoles,
            ])
            ->with('i', (request()->input('page', 1) - 1) * $per_page);
    }


    /**
     * @param null $item
     * @return array
     */
    protected function loadMergeData($item = null): array
    {
        // Get all pages
        $allpages = Page::descendantsAndSelf(1)->toTree();

        // Get all categories
        $allcategories = Category::select('id', 'name', '_lft', '_rgt', 'parent_id')
            ->orderBy('ordering', 'asc')
            ->get()
            ->toTree();

        // Get all roles
        $allroles = Role::select('name', 'id')
            ->orderBy('id', 'asc')
            ->get();

        // Get all modulepositions
        $allmodulepositions = Moduleposition::select('id', DB::raw('CONCAT(name, " (", label, ")") as name'))
            ->orderBy('id', 'asc')
            ->get();

        // Get all widgettypes
        $allwidgettypes = Widgettype::Select('id', 'label as name')
            ->orderBy('label', 'asc')
            ->get();

        $isCheckedPage = function($id) use($item) {
            $assigned_pages = $item ? $item->module->pages->pluck('id')->toArray() : [];
            return in_array($id, $assigned_pages);
        };

        $isCheckedCategory = function ($id) use($item) {
            $assigned_categories = $item ? $item->module->categories->pluck('id')->toArray() : [];
            return in_array($id, $assigned_categories);
        };


        return [
            'allpages' => $allpages,
            'allcategories' => $allcategories,
            'allroles' => $allroles,
            'allmodulepositions' => $allmodulepositions,
            'allwidgettypes' => $allwidgettypes,
            'isCheckedPage' => $isCheckedPage,
            'isCheckedCategory' => $isCheckedCategory,
            'user' => Auth::user()
        ];
    }


    /**
     * @return View|array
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


//    /**
//     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
//     * @throws \Illuminate\Auth\Access\AuthorizationException
//     */
//    public function create()
//    {
//        parent::create();
//
//
//        // Get pages
//        $allpages = Page::descendantsAndSelf(1)->toTree();
//
//
//        // Get categories
//        $allcategories = Category::select('id', 'name', '_lft', '_rgt', 'parent_id')->orderBy('ordering', 'asc')->get()->toTree();
//
//
//        // Get roles
//        $allroles = Role::select('id', 'name as title')->get();
//        $assigned_roles = Role::select('id', 'name as title')->get();
//
//
//        $isCheckedPage = function ($id) {
//            return false;
//        };
//
//        $isCheckedCategory = function ($id) {
//            return false;
//        };
//
//
//        // Get modulepositions
//        $allmodulepositions = Moduleposition::select('id', DB::raw('CONCAT(name, " (", label, ")") as name'))
//            ->where('label', 'not like', '%بنر%')
//            ->get();
//        $allmodulepositions = array_pluck($allmodulepositions, 'name', 'id');
//
//
//        // Get widgettypes
//        $allwidgettypes = Widgettype::orderBy('label', 'asc')->pluck('label', 'id');
//
//
//        $mergeData = [
//            'allpages' => $allpages,
//            'allcategories' => $allcategories,
//            'isCheckedPage' => $isCheckedPage,
//            'isCheckedCategory' => $isCheckedCategory,
//            'allroles' => $allroles,
//            'assigned_roles' => $assigned_roles,
//            'allmodulepositions' => $allmodulepositions,
//            'allwidgettypes' => $allwidgettypes,
//        ];
//
//
//        return view($this->route . '.create', [], $mergeData);
//    }

//    /**
//     * @param $id
//     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
//     * @throws \Illuminate\Auth\Access\AuthorizationException
//     */
//    public function edit($id)
//    {
//        $data = parent::edit($id);
//
//        $user = Auth::user();
//
//        // Get pages
//        $allpages = Page::descendantsAndSelf(1)->toTree();
//        $assigned_pages = $data['widget']->module->pages->pluck('id')->toArray();
//
//        // Get categories
//        $allcategories = Category::select('id', 'name', '_lft', '_rgt', 'parent_id')->orderBy('ordering', 'asc')->get()->toTree();
//        $assigned_categories = $data['widget']->module->categories->pluck('id')->toArray();
//
//        $isCheckedPage = function ($id) use ($assigned_pages) {
//            return in_array($id, $assigned_pages);
//        };
//
//        $isCheckedCategory = function ($id) use ($assigned_categories) {
//            return in_array($id, $assigned_categories);
//        };
//
//
//        // Get roles
//        $allroles = Role::select('id', 'name as title')
//            ->get();
//        $assigned_roles = Role::select('id', 'name as title')
//            ->whereIn('id', $data['widget']->module->roles)
//            ->get();
//
//
//        // Get modulepositions
//        $allmodulepositions = Moduleposition::select('id', DB::raw('CONCAT(name, " (", label, ")") as name'))
//            ->where('label', 'not like', '%بنر%')
//            ->get();
//        $allmodulepositions = array_pluck($allmodulepositions, 'name', 'id');
//
//
//        // Get widgettypes
//        $allwidgettypes = Widgettype::orderBy('label', 'asc')->pluck('label', 'id');
//
//
//        $mergeData = [
//            'allpages' => $allpages,
//            'allcategories' => $allcategories,
//            'isCheckedPage' => $isCheckedPage,
//            'isCheckedCategory' => $isCheckedCategory,
//            'allroles' => $allroles,
//            'assigned_roles' => $assigned_roles,
//            'allmodulepositions' => $allmodulepositions,
//            'allwidgettypes' => $allwidgettypes,
//            'params' => $data['widget']->params,
//            'allparams' => $data['widget']->widgettype->params,
//            'user' => $user,
//        ];
//
//        return view($this->route . '.edit', $data, $mergeData);
//    }


    /**
     * @param WidgetRequest $request
     * @return RedirectResponse
     * @throws AuthorizationException
     */
    public function store(WidgetRequest $request): RedirectResponse
    {
        // Check authorization
        $this->authorize('create', $this->model);


        // Get request data
        $data = $request->only('title', 'content', 'moduleposition_id', 'status',
            'widgettype_id', 'ordering', 'pages', 'categories', 'show_title', 'link_title', 'css_class',
            'roles', 'note');
        $user = Auth::user();
        if ($user->cant('status', $this->model)) {
            unset($data['status']);
        }

        $data['roles'] = Helper::convert2Numbers($data['roles']);
        $data['pages'] = isset($data['pages']) ? $data['pages'] : [];
        $data['categories'] = isset($data['categories']) ? $data['categories'] : [];

        // Create module
        $module = Module::create($data);
        $data['module_id'] = $module->id;

        // Create object
        $widget = Widget::create($data);

        // Sync assignment to pages
        $widget->module->pages()->sync($data['pages']);

        // Sync assignment to categories
        $widget->module->categories()->sync($data['categories']);


        return $this->redirect($request, $widget->id, true);
    }


    /**
     * @param $id
     * @return RedirectResponse
     */
    protected function copy($id): RedirectResponse
    {
        $widget = Widget::findOrFail($id);

        $data = $widget->module->toArray();
        $data['status'] = 'u';
        $data['note'] = 'این ویجت از روی ویجت با شناسه ' . $id . 'کپی شده است!';
        $module = Module::create($data);

        $data = $widget->toArray();
        unset($data['module']);
        $data['module_id'] = $module->id;
        $data['title'] = 'کپی ' . $data['title'];
        $copy_widget = Widget::create($data);

        // For special suggestion widgets
        $specials = $widget->specialSuggestions;
        if ($specials->count() > 0) {
            foreach ($specials as $i => $special) {
                $data = $special->toArray();
                $data['widget_id'] = $copy_widget->id;
                $copy = SpecialSuggestion::create($data);

                if ($special->image) {
                    $data = $special->image->toArray();
                    $data['fileable_id'] = $copy->id;
                    $file = File::create($data);

                    // Copy physical files
                    $file->duplicateImages();
                }
            }
        }

        return redirect()->route($this->route . '.edit', ['widget' => $copy_widget->id])
            ->with('success', __('Successfully copied.'));
    }


    /**
     * @param WidgetRequest $request
     * @param $id
     * @return RedirectResponse
     * @throws AuthorizationException
     */
    public function update(WidgetRequest $request, $id): RedirectResponse
    {
        // Copy widget
        if ($request->input('save') == 'copy') {
            return $this->copy($id);
        }

        // Check authorization
        $this->authorize('update', $this->model);

        $widget = Widget::findOrFail($id);

        // Get request data
        $data = $request->only('title', 'content', 'moduleposition_id', 'status',
            'widgettype_id', 'ordering', 'pages', 'categories', 'show_title', 'link_title', 'css_class',
            'roles', 'note');
        $user = Auth::user();
        if ($user->cant('status', $this->model)) {
            unset($data['status']);
        }
        $data['roles'] = Helper::convert2Numbers($data['roles']);
        $data['pages'] = isset($data['pages']) ? $data['pages'] : [];
        $data['categories'] = isset($data['categories']) ? $data['categories'] : [];

        // Update module
        $widget->module->update($data);

        // Update data
        $widget->update($data);
        if (!in_array($widget->widgettype->name, ['html', 'html.javascript'])) {
            $widget->content = null;
            $widget->save();
        }

        // Sync assignment to pages
        $widget->module->pages()->sync($data['pages']);

        // Sync assignment to categories
        $widget->module->categories()->sync($data['categories']);

        // Return view
        return $this->redirect($request, $widget->id);
    }


    /**
     * @param $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function publish($id): JsonResponse
    {
        // Check authorization
        $this->authorize('status', $this->model);

        $widget = Widget::findOrFail($id);
        $widget->module->update(['status' => ($widget->module->status == 'p' ? 'u' : 'p')]);

        return response()->json([], 200);
    }

}
