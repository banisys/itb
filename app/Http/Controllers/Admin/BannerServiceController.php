<?php

namespace App\Http\Controllers\Admin;

use App\Models\Category;
use App\Events\CrmEvent;
use App\Models\File;
use App\Helpers\Helper;
use App\Http\Controllers\SpaController;
use App\Http\Requests\Admin\BannerModuleRequest;
use App\Http\Requests\Admin\BannerServiceRequest;
use App\Lib\Traits\MakeBannerTrait;
use App\Models\Module;
use App\Models\Moduleposition;
use App\Models\Page;
use App\Models\Role;
use App\Models\TerminateCause;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\BannerService;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\JsonResponse;
use Illuminate\Auth\Access\AuthorizationException;

/**
 * Class BannerServiceController
 * @package App\Http\Controllers\Admin
 */
class BannerServiceController extends SpaController
{

    use MakeBannerTrait;

    protected $model = 'App\Models\BannerService';
    protected $route = 'admin.banner-services';

    /**
     * @param Request $request
     * @param $store_id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function index(Request $request, $store_id): JsonResponse
    {
        // Check authorization
        $this->authorize('_list', $this->model);


        // Check onlyown
        $user = Auth::user();
        $onlyOwn = $user->can('onlyown', $this->model);


        // Load store
        $store = User::with(['seller' => function ($query) {
            $query->select('id', 'user_id', 'store_name', 'alias');
        }])->findOrFail($store_id, ['id']);


        // Check own
        if ($onlyOwn) {
            if (!$store->sales_expert || ($store->sales_expert && $store->sales_expert->id !== $user->id)) {
                abort(404);
            }
        }


        list($col, $dir) = explode('|', $request->input('sort', 'end_at|desc'));
        $per_page = Setting::get('back.perpage', 20);


        // Load list
        $bannerServices = $store->bannerServices()
            ->with([
                'modules.image' => function ($query) {
                    $query->select('id', 'fileable_id', 'fileable_type', 'path', 'title', 'alt', 'link', 'link_target', 'ordering', 'rel');
                },
                'modules.moduleposition' => function ($query) {
                    $query->select('id', 'name', 'label', 'capacity', 'code');
                },
                'modules.categories' => function ($query) {
                    $query->select('id', 'name');
                },
                'modules.categories1' => function ($query) {
                    $query->select('id', 'name', 'alias');
                },
                'modules.pages' => function ($query) {
                    $query->select('id', 'name');
                },
                'salesExpert' => function ($query) {
                    $query->select(['id', 'name']);
                },
                'terminateCause' => function ($query) {
                    $query->select(['title', 'status','id']);
                }
            ])
            ->orderBy($col, $dir)
            ->paginate($per_page);


        $custom = collect(['store' => $store]);
        $data = $custom->merge($bannerServices);

        return response()->json($data);
    }

    /**
     * @param Request $request
     * @param $store_id
     * @return JsonResponse
     */
    public function create(Request $request, $store_id): JsonResponse
    {
        // Load store
        $store = User::with(['seller' => function ($query) {
            $query->select('id', 'user_id', 'store_name', 'alias');
        }])->findOrFail($store_id, ['id']);


        return response()->json(['store' => $store]);
    }

    /**
     * @param Request $request
     * @param $id
     * @return JsonResponse
     */
    public function edit(Request $request, $id): JsonResponse
    {
        // Load bannerService
        $bannerService = BannerService::withCount(['modules'])->with('terminateCause')
            ->findOrFail($id, [
                'id', 'user_id', 'start_at', 'end_at', 'type', 'amount', 'active',
                'status', 'service_date',
                'comment','terminated_date',
                'return_amount','is_deduction_sales_expert',
                'terminate_cause_id'
            ]);


        // Load store
        $store = User::with(['seller' => function ($query) {
            $query->select('id', 'user_id', 'store_name', 'alias');
        }])->findOrFail($bannerService->user_id, ['id']);

        $causes = TerminateCause::select('id', 'title', 'status')->get()->toArray();
        return response()->json(['store' => $store, 'item' => $bannerService,'causes' => $causes]);
    }

    /**
     * @param BannerServiceRequest $request
     * @param $store_id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function store(BannerServiceRequest $request, $store_id): JsonResponse
    {
        // Check authorization
        $this->authorize('create', $this->model);

        $store = User::findOrFail($store_id);

        // Get request data
        $data = $request->only('start_at', 'end_at', 'type', 'amount',
            'comment','service_date',
        );

        // Check status
        $data['active'] = (Helper::isDateActive($data['start_at'], $data['end_at'])) ? 1 : 0;

        // Clean amount
        $data['amount'] = str_replace(',', '', $data['amount']);
        $module_status = $data['active'] ? 'p' : 'u';

        // set saleExpert
        if ($store->sales_expert){
            $data['sales_expert_id'] = $store->sales_expert->id;
        }
        // Create object
        $bannerService = $store->bannerServices()->create($data);

        // update related modules
        $bannerService->modules()->update(['status' => $module_status]);

        // event
        event(new CrmEvent($bannerService->user));

        return response()->json(['message' => __('Successfully Created.'), 'item' => $bannerService], 200);
    }

    /**
     * @param BannerServiceRequest $request
     * @param $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function update(BannerServiceRequest $request, $id): JsonResponse
    {
        // Check authorization
        $this->authorize('update', $this->model);


        // Get object
        $bannerService = BannerService::findOrFail($id);


        // Get request data
        $data = $request->only('start_at', 'end_at', 'type', 'amount',
            'comment','status','terminated_date',
            'service_date','return_amount',
            'is_deduction_sales_expert',
            'terminate_cause_id'
        );

        if ($data['return_amount'] > $data['amount']){
            return response()->json(['message' => 'مبلغ عودت داده شده نمی تواند بزرگتر از مبلغ قرارداد باشد!'], 422);
        }

        // check request status and reformat data
        if ($data['status'] === 'a'){
            $data['return_amount'] = 0;
            $data['terminated_date'] = null;
            $data['is_deduction_sales_expert'] = false;
            $data['terminate_cause_id'] = null;
        }

        // Check status
        $data['active'] = (Helper::isDateActive($data['start_at'], $data['end_at'])) ? 1 : 0;
        $module_status = $data['active'] ? 'p' : 'u';

        // Clean amount
        $data['amount'] = str_replace(',', '', $data['amount']);


        // Update object
        $bannerService->update($data);


        // update related modules
        $bannerService->modules()->update(['status' => $module_status]);


        // event
        event(new CrmEvent($bannerService->user));


        return response()->json(['message' => __('Successfully Updated.'), 'item' => $bannerService], 201);
    }

    /**
     * @param $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function destroy($id): JsonResponse
    {
        // Check authorization
        $this->authorize('delete', $this->model);

        try {
            BannerService::findOrFail($id)->delete();
        } catch (\Exception $e) {
            return response()->json(['message' => 'ابتدا بنرهای این قرارداد را حذف کنید!'], 500);
        }

        return response()->json(['message' => __('Successfully Removed.')], 200);
    }

    /**
     * @param Request $request
     * @param $banner_service_id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function bannersIndex(Request $request, $banner_service_id): JsonResponse
    {
        // Check authorization
        $this->authorize('update', $this->model);

        // Check onlyown
        $user = Auth::user();
        $onlyOwn = $user->can('onlyown', $this->model);

        // Load bannerService
        $bannerService = BannerService::findOrFail($banner_service_id, ['id', 'user_id']);

        // Load store
        $store = User::with(['seller' => function ($query) {
            $query->select('id', 'user_id', 'store_name', 'alias');
        }])->findOrFail($bannerService->user_id, ['id']);


        // Check own
        if ($onlyOwn) {
            if (!$store->sales_expert || ($store->sales_expert && $store->sales_expert->id !== $user->id)) {
                abort(404);
            }
        }


        list($col, $dir) = explode('|', $request->input('sort', 'id|asc'));
        $per_page = Setting::get('back.perpage', 20);


        // Load list
        $modules = $bannerService
            ->modules()
            ->with([
                'image' => function ($query) {
                    $query->select('id', 'fileable_id', 'fileable_type', 'path', 'title', 'alt', 'link', 'link_target', 'ordering', 'rel',
                        'type');
                },
                'moduleposition' => function ($query) {
                    $query->select('id', 'name', 'label', 'capacity', 'code');
                },
                'categories' => function ($query) {
                    $query->select('id', 'name', 'alias');
                },
                'categories1' => function ($query) {
                    $query->select('id', 'name', 'alias');
                },
                'pages' => function ($query) {
                    $query->select('id', 'name');
                },
            ])
            ->orderBy($col, $dir)
            ->paginate($per_page);


        return response()->json($modules);
    }

    /**
     * @param Request $request
     * @param $banner_service_id
     * @return JsonResponse
     */
    public function bannersCreate(Request $request, $banner_service_id): JsonResponse
    {
        // Load bannerService
        $bannerService = BannerService::findOrFail($banner_service_id, ['id', 'user_id']);


        // Load store
        $store = User::with(['seller' => function ($query) {
            $query->select('id', 'user_id', 'store_name', 'alias');
        }])->findOrFail($bannerService->user_id, ['id']);


        // Load allPositions
        $allPositions = Moduleposition::select('id', 'label', 'code')->whereNotNull('code')->get();

        // Load allPages
        $allPages = Page::descendantsAndSelf(1)->toTree();

        // Load allCategories
        $allCategories = Category::select('id', 'name', '_lft', '_rgt', 'parent_id')
            ->orderBy('ordering', 'asc')
            ->get()
            ->toTree();

        return response()->json(['store' => $store, 'bannerService' => $bannerService, 'allPositions' => $allPositions,
            'allPages' => $allPages, 'allCategories' => $allCategories]);
    }

    /**
     * @param $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function bannersdestroy($id): JsonResponse
    {
        // Check authorization
        $this->authorize('update', $this->model);


        Module::findOrFail($id)->delete();


        return response()->json(['message' => __('Successfully Removed.')], 200);
    }

    /**
     * @param Request $request
     * @param $id
     * @return JsonResponse
     */
    public function bannersEdit(Request $request, $id): JsonResponse
    {
        // Load module
        $module = Module::with(['image'])
            ->findOrFail($id, ['id', 'moduleposition_id', 'banner_service_id', 'ordering', 'status', 'note']);


        // Load bannerService
        $bannerService = BannerService::findOrFail($module->banner_service_id, ['id', 'user_id', 'start_at', 'end_at', 'type', 'amount', 'active']);


        // Load store
        $store = User::with(['seller' => function ($query) {
            $query->select('id', 'user_id', 'store_name', 'alias');
        }])->findOrFail($bannerService->user_id, ['id']);


        // Load allPositions
        $allPositions = Moduleposition::select('id', 'label', 'code')->whereNotNull('code')->get();

        // Load allPages
        $allPages = Page::descendantsAndSelf(1)->toTree();

        // Load allCategories
        $allCategories = Category::select('id', 'name', '_lft', '_rgt', 'parent_id','status')
            ->orderBy('ordering', 'asc')
            ->get()
            ->toTree();

        $module->assigned_categories = $module->categories()->pluck('id')->toArray();
        $module->assigned_categories_1 = $module->categories1()->pluck('id')->toArray();

        $module->assigned_pages = $module->pages()->pluck('id')->toArray();



        return response()->json(['store' => $store, 'bannerService' => $bannerService, 'allPositions' => $allPositions,
            'allPages' => $allPages, 'allCategories' => $allCategories,
            'item' => $module]);
    }

    /**
     * @param BannerModuleRequest $request
     * @param $banner_service_id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function bannersStore(BannerModuleRequest $request, $banner_service_id): JsonResponse
    {
        // Check authorization
        $this->authorize('update', $this->model);


        $bannerService = BannerService::findOrFail($banner_service_id);


        // Get request data
        $data = $request->only('data');
        $data = json_decode($data['data']);


        // Create object
        $module = $bannerService->modules()->create([
            'moduleposition_id' => $data->moduleposition_id,
            'ordering' => 0,
            'status' => $bannerService->active ? 'p' : 'u',
            'roles' => Helper::convert2Numbers(Role::get()->pluck('id')->toArray()),
            'note' => $data->note,
        ]);

        //print_r($module->status);exit;

        // sync categories
        $assigned_categories = $data->assigned_categories;
        $module->categories()->sync($assigned_categories);


        // sync categories-1
        $assigned_categories_1 = $data->assigned_categories_1;
        $module->categories1()->sync($assigned_categories_1);


        // sync pages
        $assigned_pages = $data->assigned_pages;
        $module->pages()->sync($assigned_pages);


        // If image upload
        $image = $request->file('image');
        $this->createOrUpdateImage($module, $image, [
            'link' => $data->image->link,
            'link_target' => $data->image->link_target,
            'alt' => $data->image->alt,
            'title' => $data->image->title,
            'ordering' => 0,
            'rel' => $data->image->rel,
        ]);


        // event
        event(new CrmEvent($bannerService->user));


        return response()->json(['message' => __('Successfully Created.'), 'item' => $module], 200);
    }

    /**
     * @param Module $module
     * @param $image
     * @param $extra_data
     */
    private function createOrUpdateImage(Module $module, $image, $extra_data)
    {
        if ($image) {
            // Upload image
            $ret = $this->makeBanner($module->moduleposition->name, $image);


            $extra_data['path'] = 'banners/' . $ret['file_name'];
            $extra_data['type'] = $ret['type'];
        }


        if ($module->image->id) {
            $module->image()->update($extra_data);
        } else {
            if (isset($extra_data['path'])) {
                $module->image()->create($extra_data);
            }
        }
    }

    /**
     * @param Module $module
     * @param $image
     * @param $extra_data
     */
    private function createOrUpdateImage1(Module $module, $image, $extra_data)
    {

        if ($image) {
            // Upload image
            $fileName = Helper::secureUpload($image, 'public/banners');

            $extra_data['path'] = 'banners/' . $fileName;

            // Make thumbnails
            $fileExt = $image->getClientOriginalExtension();
            if ($fileExt !== 'gif') {
                $sizes = array_merge(File::$sizes['module'], File::$sizes['banner']);
                Helper::makeThumbnails('app/public/banners/' . $fileName, $sizes);
            }
        }


        if ($module->image->id) {
            $module->image()->update($extra_data);
        } else {
            if (isset($extra_data['path'])) {
                $module->image()->create($extra_data);
            }
        }

    }

    /**
     * @param BannerModuleRequest $request
     * @param $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function bannersUpdate(BannerModuleRequest $request, $id): JsonResponse
    {
        // Check authorization
        $this->authorize('update', $this->model);

        // Get object
        $module = Module::findOrFail($id);


        // Get request data
        $data = $request->only('data');
        $data = json_decode($data['data']);


        // Update object
        $module->update([
            'moduleposition_id' => $data->moduleposition_id,
            'note' => $data->note,
        ]);


        // sync categories
        $assigned_categories = $data->assigned_categories;
        $module->categories()->sync($assigned_categories);


        // sync categories-1
        $assigned_categories_1 = $data->assigned_categories_1;
        $module->categories1()->sync($assigned_categories_1);


        // sync pages
        $assigned_pages = $data->assigned_pages;
        $module->pages()->sync($assigned_pages);


        // If image upload
        $image = $request->file('image');
        $this->createOrUpdateImage($module, $image, [
            'link' => $data->image->link,
            'link_target' => $data->image->link_target,
            'alt' => $data->image->alt,
            'title' => $data->image->title,
            'ordering' => 0,
            'rel' => $data->image->rel,
        ]);


        // event
        event(new CrmEvent($module->bannerService->user));


        return response()->json(['message' => __('Successfully Updated.'), 'item' => $module], 201);
    }

}
