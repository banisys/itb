<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Middleware\CheckAdmin;
use App\Models\Category;
use App\Helpers\Helper;
use App\Http\Requests\Admin\ItTakhfifServiceRequest;
use App\Models\ItTakhfifService;
use App\Models\Page;
use App\Models\Setting;
use App\Models\TerminateCause;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;


/**
 * Class ItTakhfifServiceController
 * @package App\Http\Controllers\Admin
 */
class ItTakhfifServiceController extends Controller
{

    protected $model = 'App\Models\ItTakhfifService';
    protected $route = 'admin.it-takhfif-services';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware(['auth', CheckAdmin::class]);
    }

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
            $per_page = Setting::get('back.perpage', 20);
            $user_id = $request->input('user_id', null);
            $active = $request->input('active', null);
            $type = $request->input('type', null);

            return ItTakhfifService::select(['id', 'user_id', 'start_at', 'end_at', 'type',
                'amount', 'active','sales_expert_id'])
                ->with([
                    'user' => function ($query) {
                        $query->select(['id']);
                    },
                    'user.seller' => function ($query) {
                        $query->select(['id', 'user_id', 'store_name', 'website']);
                    },
                    'salesExpert' => function ($query) {
                        $query->select(['id', 'name']);
                    },
                    'terminateCause' => function ($query) {
                        $query->select(['title', 'status','id']);
                    }
                ])
                ->withCount([
                    'active_banners',
                    'inactive_banners',
                ])
                ->where(function ($query) use ($user_id) {
                    if ($user_id !== null) {
                        $query->where('user_id', $user_id);
                    }
                })
                ->where(function ($query) use ($active) {
                    if ($active !== null) {
                        if (in_array($active, ['0', '1'])) {
                            $query->where('active', $active);
                        }
                    }
                })
                ->where(function ($query) use ($type) {
                    if ($type !== null) {
                        if (in_array($type, ['new', 'renew'])) {
                            $query->where('type', $type);
                        }
                    }
                })
                ->orderBy($col, $dir)
                ->paginate($per_page);
        }

        $user = Auth::user();
        $apiToken = $user->makeOrUpdateApiToken();

        return view($this->route . '.index',
            [
                'user' => Auth::user(),
                'apiToken' => $apiToken
            ]);
    }

    /**
     * @return LengthAwarePaginator|View
     * @throws AuthorizationException
     */
    public function create(): LengthAwarePaginator|View
    {
        // Check authorization
        $this->authorize('create', $this->model);

        $user = Auth::user();
        $apiToken = $user->makeOrUpdateApiToken();
        return view($this->route . '.create',
            [
                'user' => Auth::user(),
                'apiToken' => $apiToken
            ]);
    }


    public function edit($id)
    {
        // Check authorization
        $this->authorize('update', $this->model);
        $causes = TerminateCause::select('id', 'status','title')->get();
        $request = Request::capture();

        if ($request->wantsJson()) {
            $itTakhfifService = ItTakhfifService::select(['id', 'user_id', 'start_at', 'end_at', 'type', 'amount','active',
                'comment','status','terminated_date',
                'service_date','return_amount',
                'is_deduction_sales_expert',
                'terminate_cause_id'
            ])
                ->with([
                    'user' => function ($query) {
                        $query->select(['id']);
                    },
                    'user.seller' => function ($query) {
                        $query->select(['id', 'user_id', 'store_name', 'website']);
                    },
                    'terminateCause' => function ($query) {
                        $query->select(['title', 'status','id']);
                    }
                ])
                ->withCount(['banners'])
                ->where('id', $id)
                ->first();
            return response()->json([
                'itTakhfifService' => $itTakhfifService
            ], 200);
        }

        $user = Auth::user();
        $apiToken = $user->makeOrUpdateApiToken();


        // categories
        $allCategories = Category::select(['id', 'name', '_lft', '_rgt', 'parent_id'])
            ->orderBy('ordering', 'asc')->get()->toTree();

        $categories = Helper::traverseTree($allCategories);

        //dd($categories);

        // pages
        $allPages = Page::select(['id', 'name', '_lft', '_rgt', 'parent_id'])
            ->get()->toTree();

        $pages = Helper::traverseTree($allPages);

        return view($this->route . '.edit',
            [
                'user' => Auth::user(),
                'apiToken' => $apiToken,
                'itTakhfifServiceId' => $id,
                'categories' => $categories,
                'pages' => $pages,
                'causes' => $causes,
            ]);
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

        $itTakhfifService = ItTakhfifService::findOrFail($id);

        try {
            $itTakhfifService->delete();
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }

        return response()->json(['message' => 'با موفقیت حذف شد!'], 200);
    }

    /**
     * @param ItTakhfifServiceRequest $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function store(ItTakhfifServiceRequest $request): JsonResponse
    {
        // Check authorization
        $this->authorize('create', $this->model);

        $data = $request->only('user_id', 'type', 'amount', 'start_at_fa', 'end_at_fa',
            'comment',
        );

        // get store
        $store = User::findOrFail($data['user_id']);
        unset($data['user_id']);

        // check active
        $data['active'] = Helper::isDateActive($data['start_at_fa'], $data['end_at_fa']) ? 1 : 0;

        // clean amount
        $data['amount'] = str_replace(',', '', $data['amount']);

        // set start_at & end_at
        $data['start_at'] = Helper::toGregorian($data['start_at_fa'] . ':00');
        $data['end_at'] = Helper::toGregorian($data['end_at_fa'] . ':00');

        // set saleExpert
        if ($store->sales_expert){
            $data['sales_expert_id'] = $store->sales_expert->id;
        }
        // create object
        $itTakhfifService = $store->itTakhfifServices()->create($data);

        return response()->json(['message' => 'با موفقیت ایجاد شد!', 'id' => $itTakhfifService->id], 200);
    }

    /**
     * @param ItTakhfifServiceRequest $request
     * @param $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function update(ItTakhfifServiceRequest $request, $id): JsonResponse
    {
        // Check authorization
        $this->authorize('update', $this->model);

        // get object
        $itTakhfifService = ItTakhfifService::findOrFail($id);

        $data = $request->only('type', 'amount', 'start_at_fa', 'end_at_fa',
            'comment','status','terminated_date',
            'service_date','return_amount',
            'is_deduction_sales_expert',
            'terminate_cause_id',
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

        // check active
        $data['active'] = (Helper::isDateActive($data['start_at_fa'], $data['end_at_fa'])) ? 1 : 0;

        // clean amount
        $data['amount'] = str_replace(',', '', $data['amount']);

        // set start_at & end_at
        $data['start_at'] = Helper::toGregorian($data['start_at_fa'] . ':00');
        $data['end_at'] = Helper::toGregorian($data['end_at_fa'] . ':00');

        // update object
        $itTakhfifService->update($data);

        return response()->json(['message' => 'با موفقیت بروزرسانی شد!'], 200);
    }

}
