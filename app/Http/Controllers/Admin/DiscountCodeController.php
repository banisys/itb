<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\DestroyableTrait;
use App\Http\Requests\Admin\DiscountCodeRequest;
use App\Http\Requests\Admin\OrderRequest;
use App\Models\DiscountCode;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\AdminController;
use App\Models\Order;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;

class DiscountCodeController extends AdminController
{

    use DestroyableTrait;

    protected $model = 'App\Models\DiscountCode';
    protected $route = 'admin.discount-codes';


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
        $user_id = $request->input('user_id',null);
        $invoiceId = $request->input('invoice_id',null);
        $per_page = Setting::get('back.perpage', 20);

	    $discountCodes = DiscountCode::with([
                'user' => function($query){
                    $query->select('id','name');
                },
                'user.seller' => function($query){
                    $query->select('id','store_name','user_id');
                }
            ])
            ->withCount(['uses'])
            ->where(function ($query) use($q) {
				if ($q !== null) {
					if (stripos($q, 'id:') === 0)
					{
						$query->where('id', (int) substr($q, 3));
					}
					else
					{
						$query
							->orWhere('code', 'like', '%' . $q . '%');
					}
				}
	        })
            ->where(function ($query) use ($invoiceId) {
                if ($invoiceId !== null) {
                    $query->whereHas('invoices', function ($query) use ($invoiceId){
                        $query->where('invoice_id',$invoiceId);
                    });
                }
            })
            ->where(function ($query) use ($status) {
                if ($status !== null) {
                    $query->where('status', $status);
                }
            })
            ->where(function ($query) use ($user_id) {
                if ($user_id !== null) {
                    $query->where('user_id', $user_id);
                }
            })

		    ->orderBy($col, $dir)
            ->paginate($per_page);

	    if ($request->wantsJson()) {
		    return $discountCodes;
	    }

	    return view($this->route . '.index', compact('discountCodes'), ['user' => Auth::user()])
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


    private function getRequestData($request)
    {
        return $request->only(
            'user_id','code','amount','type',
            'start_date_time','end_date_time',
            'used','status'
        );
    }
    /**
     * @param DiscountCodeRequest $request
     * @return RedirectResponse
     * @throws AuthorizationException
     */
    public function store(DiscountCodeRequest $request): RedirectResponse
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
        $discountCode = DiscountCode::create($data);


        return $this->redirect($request, $discountCode->id, true);
    }


    /**
     * @param DiscountCodeRequest $request
     * @param $id
     * @return RedirectResponse
     * @throws AuthorizationException
     */
    public function update(DiscountCodeRequest $request, $id): RedirectResponse
    {
        // Check authorization
        $this->authorize('update', $this->model);


        $discountCode = DiscountCode::findOrFail($id);

        // Get request data
        $data = $this->getRequestData($request);
        $user = Auth::user();
        if ($user->cant('status', $this->model)) {
            unset($data['status']);
        }

        // Update data
        $discountCode->update($data);


        // Return view
        return $this->redirect($request, $discountCode->id);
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

        $discountCode = DiscountCode::findOrFail($id);
        $discountCode->status = $request->status;
        $discountCode->save();

        return response()->json(['message' => "کد تخفیف مورد نظر با موفقیت تغییر وضعیت داده شد."], 200);
    }

}
