<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\Helper;
use App\Http\Controllers\AdminController;
use App\Models\Setting;
use App\Models\TopBanner;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Lib\Traits\MakeBannerTrait;

/**
 * Class TopBannerController
 * @package App\Http\Controllers\Admin
 */
class TopBannerController extends AdminController
{
    use MakeBannerTrait;
    protected $model = 'App\Models\TopBanner';
    protected $route = 'admin.top-banners';

    /**
     * @param Request $request
     * @return LengthAwarePaginator|View
     * @throws AuthorizationException
     */
    public function index(Request $request): LengthAwarePaginator|View
    {
        // Check authorization
        $this->authorize('_list',$this->model);

        if ($request->wantsJson()) {
            $filters = [
                'sort' => $request->input('sort', 'id|asc'),
                'q' => $request->input('q', null),
                'status' => $request->input('status', null),
                'start_date_time' => $request->input('start_date_time') ? Helper::toGregorian($request->input('start_date_time')) : null,
                'end_date_time' => $request->input('end_date_time') ? Helper::toGregorian($request->input('end_date_time')) : null,
            ];
            $per_page = Setting::get('back.perpage', 20);
            $total_query = $this->prepareFilters($filters);
            return $total_query->paginate($per_page);
        }

        $user = Auth::user();
        return view($this->route.'.index',['user' => $user]);
    }
    /**
     * @param $filters
     * @return Builder
     */
    protected function prepareFilters($filters): Builder
    {

        if (isset($filters['sort'])) {
            list($col, $dir) = explode('|', $filters['sort']);
        } else {
            $col = 'id';
            $dir = 'asc';
        }
        $q = $filters['q'];
        $startDateTime = $filters['start_date_time'];
        $endDateTime = $filters['end_date_time'];
        $status = $filters['status'];

        return TopBanner::where(function ($query) use ($q){
                if($q !== null && trim($q) !== ''){
                    $query->where('title','like','%'.$q.'%');
                }
            })
            ->where(function ($query) use ($startDateTime) {
                if ($startDateTime !== null) {
                    $query->where('created_at', '>=', $startDateTime);
                }
            })
            ->where(function ($query) use ($status) {
                if ($status !== null) {
                    $query->where('status', $status);
                }
            })
            ->where(function ($query) use ($endDateTime) {
                if ($endDateTime !== null) {
                    $query->where('created_at', '<=', $endDateTime);
                }
            })
            ->orderBy($col, $dir);
    }


    /**
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function store(Request $request): JsonResponse
    {
        // Check authorization
        $this->authorize('create',$this->model);
        $request->merge(json_decode($request->data,true));
        $validateArray = [
            'title' => 'required|min:3',
            'link' => 'required|min:3',
            'alt' => 'required|min:3',
            'status' => 'required',
            'mobile_jpg' => 'required|mimes:jpg,bmp,png',
            'desktop_jpg' => 'required|mimes:jpg,bmp,png'
        ];
        $request->validate($validateArray);
        $data = $request->only('title','status','mobile_jpg','desktop_jpg','link','alt','back_color');
        $topBanner = TopBanner::create($data);
        $filesInfo = $this->makeTopBanner(
            $request->file('desktop_jpg'),
            $request->file('mobile_jpg'),
            $topBanner
        );
        $topBanner->update($filesInfo);
        $topBanner->save();
        return response()->json(['item' => $topBanner], 200);
    }

    /**
     * @param Request $request
     * @param $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function update(Request $request,$id): JsonResponse
    {
        $model = $this->model;
        // Check authorization
        $this->authorize('update',$model);
        unset($request->_method);
        $topBanner = $model::find($id);
        if (!$topBanner){
            return response()->json(['message' => 'شناسه مورد نظر اشتباه است'], 400);
        }
        $request->merge(json_decode($request->data,true));
        $validateArray = [
            'title' => 'required|min:3',
            'link' => 'required|min:3',
            'alt' => 'required|min:3',
            'status' => 'required'
        ];
        $request->validate($validateArray);
        $data = $request->only('title','status','link','alt','back_color');

        // upload files
        $filesInfo = $this->makeTopBanner(
            $request->file('desktop_jpg') ? $request->file('desktop_jpg') : null,
            $request->file('mobile_jpg') ? $request->file('mobile_jpg') : null,
            $topBanner
        );
        $topBanner->update(array_merge($data,$filesInfo));
        $topBanner->save();
        return response()->json(['item' => $topBanner], 200);
    }

    /**
     * @param Request $request
     * @param $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function publish(Request $request, $id): JsonResponse
    {
        $model = $this->model;

        // Check authorization
        $this->authorize('status', $model);

        $item = $model::findOrFail($id);
        $item->update(['status' => $request->status]);

        return response()->json([], 200);
    }

    /**
     * @param $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function destroy($id): JsonResponse
    {
        $model = $this->model;
        // Check authorization
        $this->authorize('delete', $model);
        $topBanner = $model::findOrFail($id);
        $dirPath = storage_path('app/public/top-banners/'.$topBanner->id.'/');
        $files = @glob( $dirPath . '*', GLOB_MARK );
        foreach( $files as $file ){
            @unlink( $file );
        }
        @rmdir($dirPath);
        $topBanner->delete();
        return response()->json([], 200);
    }

    /**
     * @return array|View
     * @throws AuthorizationException
     */
    public function create(): View|array
    {
        // Check authorization
        $this->authorize('create', $this->model);
        return view($this->route.'.create');
    }

    /**
     * @param $id
     * @return array|View
     * @throws AuthorizationException
     */
    public function edit($id): View|array
    {
        // Check authorization
        $this->authorize('update', $this->model);
        $data = parent::editData($id);
        return view($this->route . '.edit', $data);
    }
}
