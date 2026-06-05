<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\Helper;
use App\Http\Controllers\SpaController;
use App\Lib\Traits\FileTrait;
use App\Lib\Traits\MakeBannerTrait;
use App\Models\Setting;
use App\Models\SliderService;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Illuminate\Contracts\Routing\ResponseFactory;
use Illuminate\Http\Response;

/**
 * Class BannerServiceController
 * @package App\Http\Controllers\Admin
 */
class SliderServiceController extends SpaController
{

    use MakeBannerTrait, FileTrait;

    protected $model = 'App\Models\SliderService';
    protected $route = 'admin.slider-services';
    protected array $desktop_sizes =
        [
            [
                'key' => 'lg',
                'size' => 992,
                'sizes' => [
                    '1x' => 1,
                    '1.5x' => 1.5,
                    //'2x' => 2,
                ],
            ],
            [
                'key' => 'xl',
                'size' => 1200,
                'sizes' => [
                    '1x' => 1,
                    '1.5x' => 1.5,
                    //'2x' => 2,
                ],
            ],
            [
                'key' => 'el',
                'size' => 1300,
                'sizes' => [
                    '1x' => 1,
                    '1.5x' => 1.5,
                    //'2x' => 2,
                ],
            ],
            [
                'key' => 'xx',
                'size' => 1500,
                'sizes' => [
                    '1x' => 1,
                    '1.5x' => 1.5,
                    //'2x' => 2,
                ],
            ]
        ];
    protected array $mobile_sizes =
        [
            [
                'key' => 'md',
                'size' => 655,
                'sizes' => [
                    '1.5x' => 1.5,
                    '2x' => 2,
                    '2.5x' => 2.5,
                    '3x' => 3,
                ],
            ],
            [
                'key' => 'sm',
                'size' => 490,
                'sizes' => [
                    '1.5x' => 1.5,
                    '2x' => 2,
                    '2.5x' => 2.5,
                    '3x' => 3,
                ],
            ],
            [
                'key' => 'tm',
                'size' => 300,
                'sizes' => [
                    '1.5x' => 1.5,
                    '2x' => 2,
                    '2.5x' => 2.5,
                    '3x' => 3,
                ],
            ],
        ];

    /**
     * @param $key
     * @param $item
     * @return void
     */
    static function removeImages($key, $item): void
    {
        if ($item) {
            $options = $item[$key]['alternatives'];
            foreach ($options as $option) {
                if (is_array($option)) {
                    foreach ($option as $image) {
                        Storage::delete('public/' . $image);
                    }
                } else {
                    Storage::delete('public/' . $option);
                }
            }
            Storage::delete('public/' . $item[$key]['main']);
        }
    }

    /**
     * @param Request $request
     * @param $store_id
     * @return JsonResponse|View
     * @throws AuthorizationException
     */
    public function index(Request $request, $store_id): JsonResponse|View
    {
        $this->authorize('_list', $this->model);
        $user = Auth::user();
        $onlyOwn = $user->can('onlyown', $this->model);
        $store = User::with(['seller' => function ($query) {
            $query->select('id', 'user_id', 'store_name', 'alias');
        }])->findOrFail($store_id, ['id']);
        if ($onlyOwn) {
            if (!$store->sales_expert || ($store->sales_expert && $store->sales_expert->id !== $user->id)) {
                abort(404);
            }
        }
        if ($request->wantsJson()) {
            list($col, $dir) = explode('|', $request->input('sort', 'end_at|desc'));
            $per_page = Setting::get('back.perpage', 20);
            $sliderServices = $store->sliderServices()
                ->orderBy($col, $dir)
                ->paginate($per_page);
            foreach ($sliderServices as $key => $sliderService) {
                $now = Carbon::now();
                $start_at = Helper::toGregorian($sliderService->start_at);
                $end_at = Helper::toGregorian($sliderService->end_at);
                if ($now >= $start_at && $now <= $end_at) {
                    $sliderService['active'] = 1;
                } else {
                    $sliderService['active'] = 0;
                }
                if ($sliderService->content && count($sliderService->content)) {
                    $sliderService['content'] = json_encode(array_merge($sliderService->content, ['direction' => '/storage/']));
                }
                $sliderServices[$key] = $sliderService;
            }
            $custom = collect(['store' => $store]);
            $data = $custom->merge($sliderServices);
            return response()->json($data);
        }
        return view('admin.slider-services.index', compact('store'));
    }

    /**
     * @param Request $request
     * @param $store_id
     * @return void
     * @throws ValidationException
     */
    public function store(Request $request, $store_id): void
    {
        $validator = Validator::make($request->all(), [
            'mobile_image_file' => [
                'required',
                Rule::notIn(['undefined', 'null']),
            ],
            'desktop_image_file' => [
                'required',
                Rule::notIn(['undefined', 'null']),
            ],
            'start_at' => [
                'required',
                Rule::notIn(['undefined', 'null']),
            ],
            'end_at' => [
                'required',
                Rule::notIn(['undefined', 'null']),
            ],
            'amount' => [
                'required',
                'numeric',
                Rule::notIn(['undefined', 'null']),
            ],
            'contract_type' => [
                'required',
                Rule::In(['renew', 'new']),
            ],
            'explain' => ['nullable',],
            'link' => [
                'nullable',
                Rule::notIn(['undefined', 'null']),
            ],
            'title' => ['nullable',],
            'link_target' => [
                'nullable',
                Rule::In(['_blank', 'null']),
            ],
            'alt' => [
                'required',
                Rule::notIn(['undefined', 'null']),
            ],
            'rel' => [
                'required',
                Rule::In(['nofollow', 'noopener', 'nofollow noopener']),
            ],
        ]);
        $validator->validate();
        $slider_service = SliderService::create([
            'user_id' => $store_id,
            'start_at' => $request->all()['start_at'],
            'end_at' => $request->all()['end_at'],
            'amount' => $request->all()['amount'],
            'contract_type' => $request->all()['contract_type'],
            'explain' => $request->all()['explain'],
            'active' => $request->all()['active'],
            'ordering' => 0,
            'content' => null
        ]);
        $mobile_image_file = '';
        $desktop_image_file = '';
        if ($request->hasFile('mobile_image_file')) {
            $mobile_image_file = $this->storeClassicFile
            (
                'app/public/sliders/',
                $request->file('mobile_image_file'),
                'sliders/',
                $slider_service->id,
                'sliderservice',
                'fixed-relative',
                $this->mobile_sizes,
                true
            );
        }

        if ($request->hasFile('desktop_image_file')) {
            $desktop_image_file = $this->storeClassicFile
            (
                'app/public/sliders/',
                $request->file('desktop_image_file'),
                'sliders/',
                $slider_service->id,
                'sliderservice',
                'fixed-relative',
                $this->desktop_sizes,
                true,
            );
        }
        $data = [
            'mobile_image_file' => $mobile_image_file,
            'desktop_image_file' => $desktop_image_file,
            'link' => $request->all()['link'],
            'link_target' => $request->all()['link_target'],
            'alt' => $request->all()['alt'],
            'rel' => $request->all()['rel'],
            'title' => $request->all()['title'],
        ];
        $slider_service->update([
            'content' => json_encode($data)
        ]);
    }

    /**
     * @param Request $request
     * @param $slider_service_id
     * @return JsonResponse
     * @throws AuthorizationException
     * @throws ValidationException
     */
    public function update(Request $request, $slider_service_id): JsonResponse
    {
        $this->authorize('update', $this->model);
        $slider_service = SliderService::findOrFail($slider_service_id);
        $validator = Validator::make($request->all(), [
            'mobile_image_file' => [
                'nullable',
            ],
            'desktop_image_file' => [
                'nullable',
            ],
            'start_at' => [
                'required',
                Rule::notIn(['undefined', 'null']),
            ],
            'end_at' => [
                'required',
                Rule::notIn(['undefined', 'null']),
            ],
            'amount' => [
                'required',
                'numeric',
                Rule::notIn(['undefined', 'null']),
            ],
            'contract_type' => [
                'required',
                Rule::In(['renew', 'new']),
            ],
            'explain' => ['nullable',],
            'link' => [
                'nullable',
                Rule::notIn(['undefined', 'null']),
            ],
            'title' => ['nullable',],
            'link_target' => [
                'nullable',
                Rule::In(['_blank', 'null']),
            ],
            'alt' => [
                'required',
                Rule::notIn(['undefined', 'null']),
            ],
            'rel' => [
                'required',
                Rule::In(['nofollow', 'noopener', 'nofollow noopener']),
            ],
        ]);
        $validator->validate();
        $slider_service->update([
            'start_at' => $request->all()['start_at'],
            'end_at' => $request->all()['end_at'],
            'amount' => $request->all()['amount'],
            'contract_type' => $request->all()['contract_type'],
            'explain' => $request->all()['explain'],
            'active' => $request->all()['active'],
            'ordering' => 0,
        ]);
        $mobile_image_file = null;
        $desktop_image_file = null;
        if ($request->hasFile('mobile_image_file')) {
            $this->removeImages('mobile_image_file', $slider_service->content);
            $mobile_image_file = $this->storeClassicFile
            (
                'app/public/sliders/',
                $request->file('mobile_image_file'),
                'sliders/',
                $slider_service->id,
                'sliderservice',
                'fixed-relative',
                $this->mobile_sizes,
                true
            );
        }
        if ($request->hasFile('desktop_image_file')) {
            $this->removeImages('desktop_image_file', $slider_service->content);
            $desktop_image_file = $this->storeClassicFile
            (
                'app/public/sliders/',
                $request->file('desktop_image_file'),
                'sliders/',
                $slider_service->id,
                'sliderservice',
                'fixed-relative',
                $this->desktop_sizes,
                true
            );
        }
        $data = [
            'mobile_image_file' => $mobile_image_file ? $mobile_image_file : $slider_service->content['mobile_image_file'],
            'desktop_image_file' => $desktop_image_file ? $desktop_image_file : $slider_service->content['desktop_image_file'],
            'link' => $request->all()['link'],
            'link_target' => $request->all()['link_target'] === 'null' ? null : $request->all()['link_target'],
            'alt' => $request->all()['alt'],
            'rel' => $request->all()['rel'],
            'title' => $request->all()['title'],
        ];
        $slider_service->update([
            'content' => json_encode($data)
        ]);
        return response()->json(['message' => 'done!']);
    }

    /**
     * @param $slider_service_id
     * @return ResponseFactory|Response
     * @throws AuthorizationException
     */
    public function destroy($slider_service_id): Response|ResponseFactory
    {
        $this->authorize('delete', $this->model);
        $slider_service = SliderService::findOrFail($slider_service_id);
        $this->removeImages('mobile_image_file', $slider_service->content);
        $this->removeImages('desktop_image_file', $slider_service->content);
        $slider_service->delete();
        return response(['message' => 'done']);
    }

}
