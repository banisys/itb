<?php

namespace App\Http\Controllers\Admin;

use App\Models\File;
use App\Helpers\Helper;
use App\Http\Requests\Admin\ItTakhfifBannerRequest;
use App\Models\ItTakhfifBanner;
use App\Models\ItTakhfifService;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Filesystem\FileNotFoundException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\AdminController;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Illuminate\Http\File as GetFile;
use App\Lib\Traits\MakeBannerTrait;

/**
 * Class ItTakhfifBannerController
 * @package App\Http\Controllers\Admin
 */
class ItTakhfifBannerController extends AdminController
{

    use MakeBannerTrait;

    protected $model = 'App\Models\ItTakhfifBanner';
    protected $route = 'admin.it-takhfif-banners';

    /**
     * @param Request $request
     * @return LengthAwarePaginator|View
     * @throws AuthorizationException
     */
    public function index(Request $request): LengthAwarePaginator|View
    {
        // Check authorization
        $this->authorize('_list', $this->model);

        $itTakhfifService = ItTakhfifService::findOrFail((int)$request->input('it_takhfif_service_id', null));

        list($col, $dir) = explode('|', $request->input('sort', 'id|asc'));
        $per_page = Setting::get('back.perpage', 20);

        return $itTakhfifService->banners()
            ->select(['id', 'it_takhfif_service_id', 'start_at', 'end_at', 'active',
                'title', 'link_owner', 'link_image', 'link_title', 'in_stock'])
            ->with([
                'service' => function ($query) {
                    $query->select(['id']);
                },
                'image' => function ($query) {
                    $query->select(['id', 'fileable_id', 'fileable_type', 'path']);
                },
                'categories' => function ($query) {
                    $query->select(['id', 'name']);
                },
                'pages' => function ($query) {
                    $query->select(['id', 'name']);
                },
            ])
            ->orderBy($col, $dir)
            ->paginate($per_page);
    }

    /**
     * @param $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function edit($id): JsonResponse
    {
        // Check authorization
        $this->authorize('update', $this->model);

        $itTakhfifBanner = ItTakhfifBanner::select(['id', 'it_takhfif_service_id', 'title', 'price',
            'price_with_discount', 'start_at', 'end_at', 'active', 'link_owner', 'link_image', 'link_title',
            'in_stock'])
            ->with([
                'service' => function ($query) {
                    $query->select(['id']);
                },
                'image' => function ($query) {
                    $query->select(['id', 'fileable_id', 'fileable_type', 'path']);
                }
            ])
            ->where('id', $id)
            ->first();

        $itTakhfifBanner->loadAssignedCategories();
        $itTakhfifBanner->loadAssignedPages();


        return response()->json([
            'itTakhfifBanner' => $itTakhfifBanner,
        ], 200);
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

        $itTakhfifBanner = ItTakhfifBanner::findOrFail($id);

        try {
            $itTakhfifBanner->delete();
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }

        return response()->json(['message' => 'با موفقیت حذف شد!'], 200);
    }

    /**
     * @param ItTakhfifBannerRequest $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function store(ItTakhfifBannerRequest $request): JsonResponse
    {
        // Check authorization
        $this->authorize('create', $this->model);

        $data = $request->only('it_takhfif_service_id', 'price', 'price_with_discount', 'start_at_fa',
            'end_at_fa', 'title', 'assigned_categories', 'assigned_pages', 'image', 'link_owner', 'link_image',
            'link_title', 'in_stock');

        // patch decode json data
        $data['assigned_categories'] = json_decode($data['assigned_categories'], true);
        $data['assigned_pages'] = json_decode($data['assigned_pages'], true);

        // get service
        $itTakhfifService = ItTakhfifService::findOrFail($data['it_takhfif_service_id']);
        unset($data['it_takhfif_service_id']);

        // check active
        $it_takhfif_extend_time = (int) Setting::get('it-takhfif.extend-time', 0);
        $data['active'] = Helper::isDateActive($data['start_at_fa'], $data['end_at_fa'], $it_takhfif_extend_time) ? 1 : 0;

        // clean price & price_with_discount
        $data['price'] = str_replace(',', '', $data['price']);
        $data['price_with_discount'] = str_replace(',', '', $data['price_with_discount']);

        // set start_at & end_at
        $data['start_at'] = Helper::toGregorian($data['start_at_fa'] . ':00');
        $data['end_at'] = Helper::toGregorian($data['end_at_fa'] . ':00');

        // create object
        $itTakhfifBanner = $itTakhfifService->banners()->create($data);

        // sync categories
        $itTakhfifBanner->syncCategories($data['assigned_categories']);

        // sync pages
        $itTakhfifBanner->syncPages($data['assigned_pages']);

        // upload image
        $file = null;
        if (isset($data['image']) && $data['image'] instanceof UploadedFile) {
            $file = $data['image'];
        }
        $this->makeBannerItTakhfif($itTakhfifBanner, $file);

        return response()->json(['message' => 'با موفقیت ایجاد شد!', 'id' => $itTakhfifBanner->id], 200);
    }

    /**
     * @param ItTakhfifBannerRequest $request
     * @param $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function update(ItTakhfifBannerRequest $request, $id): JsonResponse
    {
        // Check authorization
        $this->authorize('update', $this->model);

        // get object
        $itTakhfifBanner = ItTakhfifBanner::findOrFail($id);

        $data = $request->only('price', 'price_with_discount', 'start_at_fa', 'end_at_fa', 'title',
            'assigned_categories', 'assigned_pages', 'image', 'link_owner', 'link_image', 'link_title',
            'in_stock');

        // patch decode json data
        $data['assigned_categories'] = json_decode($data['assigned_categories'], true);
        $data['assigned_pages'] = json_decode($data['assigned_pages'], true);

        // check active
        $it_takhfif_extend_time = (int) Setting::get('it-takhfif.extend-time', 0);
        $data['active'] = Helper::isDateActive($data['start_at_fa'], $data['end_at_fa'], $it_takhfif_extend_time) ? 1 : 0;

        //dd($data);

        // clean price & price_with_discount
        $data['price'] = str_replace(',', '', $data['price']);
        $data['price_with_discount'] = str_replace(',', '', $data['price_with_discount']);

        // set start_at & end_at
        $data['start_at'] = Helper::toGregorian($data['start_at_fa'] . ':00');
        $data['end_at'] = Helper::toGregorian($data['end_at_fa'] . ':00');

        // update object
        $itTakhfifBanner->update($data);

        // sync categories
        $itTakhfifBanner->syncCategories($data['assigned_categories']);

        // sync pages
        $itTakhfifBanner->syncPages($data['assigned_pages']);

        // upload image
        $file = null;
        if (isset($data['image']) && $data['image'] instanceof UploadedFile) {
            $file = $data['image'];
        }
        $this->makeBannerItTakhfif($itTakhfifBanner, $file);

        return response()->json(['message' => 'با موفقیت بروزرسانی شد!'], 200);
    }

    /**
     * @throws FileNotFoundException
     */
    public function duplicate($id): JsonResponse
    {
        // get object
        $banner = ItTakhfifBanner::findOrFail($id);

        // copy object
        $itTakhfifBanner = $banner->replicate();
        $itTakhfifBanner->created_at = Carbon::now();
        $itTakhfifBanner->save();

        // attach categories
        $itTakhfifBanner->categories()->attach($banner->categories);
        // attach pages
        $itTakhfifBanner->pages()->attach($banner->pages);

        // copy image
        $fileRec = File::where('fileable_id', $banner->id)->where('fileable_type', 'it-takhfif')->first();
        if ($fileRec){
            if (Storage::disk('public')->exists($fileRec->path)){
                $path = public_path('storage/'.$fileRec->path);
                $getFile = new GetFile($path);
                $file = new UploadedFile( $path, $getFile->getFilename(), $getFile->getMimeType(), $getFile->getSize(), null, false );
                $this->makeBannerItTakhfif($itTakhfifBanner,$file);
            }
        }

        return response()->json(['message' => 'با موفقیت کپی شد!', 'id' => $itTakhfifBanner->id], 200);
    }


}
