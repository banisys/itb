<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\DestroyableTrait;
use App\Http\Requests\Admin\SellerServiceRequest;
use App\Models\SellerService;
use App\Models\SellerServiceItem;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\AdminController;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class SellerServiceController extends AdminController
{
    use DestroyableTrait;

    protected $model = 'App\Models\SellerService';
    protected $route = 'admin.seller-services';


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
        $user_id = $request->input('user_id', null);
        $per_page = Setting::get('back.perpage', 20);

        $sellerServices = SellerService::withCount(['items'])
            ->with([
                'items' => function ($query) {
                    $query->select(
                        'card_background',
                        'card_border_color',
                        'card_button_color',
                        'id',
                        'title',
                        'seller_service_id',
                        'days_count',
                        'prices_count',
                        'status',
                        'type',
                        'gift',
                        'show_amount',
                        'price',
                        'ordering'
                    );
                }
            ])
            ->where(function ($query) use ($q) {
                if ($q !== null) {
                    if (stripos($q, 'id:') === 0) {
                        $query->where('id', (int)substr($q, 3));
                    }
                }
            })
            ->where(function ($query) use ($status) {
                if ($status !== null) {
                    $query->where('status', $status);
                }
            })
            ->orderBy($col, $dir)
            ->paginate($per_page);

        if ($request->wantsJson()) {
            return $sellerServices;
        }

        return view($this->route . '.index', compact('sellerServices'), ['user' => Auth::user()])
            ->with('i', (request()->input('page', 1) - 1) * $per_page);
    }


    /**
     * @return array|View
     * @throws AuthorizationException
     */
    public function create(): View|array
    {
        parent::create1();

        return view($this->route . '.create');
    }


    /**
     * @param $id
     * @return array|View
     * @throws AuthorizationException
     */
    public function edit($id): View|array
    {
        $data = parent::editData($id);

        return view($this->route . '.edit', $data);
    }


    private function deleteServiceItem() {}

    private function updateServiceItems($request, $sellerService): void
    {
        if (isset($request->items) && count($request->items) > 0) {
            $items = collect($request->items);
            foreach ($sellerService->items as $db_item) {
                if (!$items->where('id', $db_item->id)->count()) {
                    $db_item->delete();
                }
            }
            foreach ($items as $item) {
                if (isset($item['id']) && $existsItem = SellerServiceItem::where('id', $item['id'])->first()) {
                    $existsItem->update($item);
                } else {
                    $validator = Validator::make($item, [
                        'card_background' => ['nullable'],
                        'card_border_color' => ['nullable'],
                        'card_button_color' => ['nullable'],
                        'title' => ['required'],
                        'days_count' => ['required', 'numeric'],
                        'prices_count' => ['required', 'numeric'],
                        'price' => ['numeric'],
                        //                        'show_amount' => ['required', 'boolean']
                    ]);
                    $validator->validate();
                    SellerServiceItem::create([
                        ...$item,
                        'seller_service_id' => $sellerService->id
                    ]);
                }
            }
        } else {
            $sellerService->items()->delete();
        }
    }


    private function getRequestData($request)
    {
        return $request->only(
            'type',
            'title',
            'status',
            'options',
            'ordering',
            'card_background',
            'card_border_color',
            'card_button_color'
        );
    }

    /**
     * @param SellerServiceRequest $request
     * @return RedirectResponse
     * @throws AuthorizationException
     */
    public function store(SellerServiceRequest $request): RedirectResponse
    {
        // Check authorization
        $this->authorize('create', $this->model);

        // Get request data
        $data = $this->getRequestData($request);
        $user = Auth::user();

        if ($user->cant('status', $this->model)) {
            unset($data['status']);
        }

        // Create object
        $sellerService = SellerService::updateOrCreate([
            'title' => $data['title']
        ], $data);

        $this->updateServiceItems($request, $sellerService);

        return $this->redirect($request, $sellerService->id, true);
    }


    /**
     * @param SellerServiceRequest $request
     * @param $id
     * @return RedirectResponse
     * @throws AuthorizationException
     */
    public function update(SellerServiceRequest $request, $id): RedirectResponse
    {
        // Check authorization
        $this->authorize('update', $this->model);


        $sellerService = SellerService::findOrFail($id);

        // Get request data
        $data = $this->getRequestData($request);
        $user = Auth::user();
        if ($user->cant('status', $this->model)) {
            unset($data['status']);
        }

        // Update data
        $sellerService->update($data);

        $this->updateServiceItems($request, $sellerService);
        // Return view
        return $this->redirect($request, $sellerService->id);
    }

    /**
     * @param $id
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function publish($id, Request $request): JsonResponse
    {
        // Check authorization
        $this->authorize('status', $this->model);

        $sellerService = SellerService::findOrFail($id);
        $sellerService->status = $request->status;
        $sellerService->save();

        return response()->json(['message' => "سرویس مشتری مورد نظر با موفقیت تغییر وضعیت داده شد."], 200);
    }

    public function destroy($seller_service)
    {
        $sellerService = SellerService::findOrFail($seller_service);

        $sellerService->items()->delete();
        $sellerService->delete();

        return response()->json(['message' => "سرویس مشتری مورد نظر با موفقیت حذف شد."], 200);
    }

}
