<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\DestroyableTrait;
use App\Http\Requests\Admin\OrderRequest;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\AdminController;
use App\Models\Order;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;

class OrderController extends AdminController
{

    use DestroyableTrait;

    protected $model = 'App\Models\Order';
    protected $route = 'admin.orders';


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
        $order_status = $request->input('order_status', null);
        $user_id = $request->input('user_id', null);
        $product_orderable_id = $request->input('product_orderable_id', null);
        $product_orderable_type = $request->input('product_orderable_type', null);
        $per_page = Setting::get('back.perpage', 20);

	    $orders = Order::with(['user.seller', 'productOrderable', 'serviceOrderable'])
            ->where(function ($query) use($q) {
				if ($q !== null) {
					if (stripos($q, 'id:') === 0)
					{
						$query->where('id', (int) substr($q, 3));
					}
					else
					{
						$query
							->orWhere('order_num', 'like', '%' . $q . '%')
							->orWhere('amount', 'like', '%' . $q . '%')
							->orWhere('description', 'like', '%' . $q . '%');
					}
				}
	        })
            ->where(function ($query) use ($order_status) {
                if ($order_status !== null) {
                    $query->where('order_status', $order_status);
                }
            })
            ->where(function ($query) use ($user_id) {
                if ($user_id !== null) {
                    $query->where('user_id', $user_id);
                }
            })
            ->where(function ($query) use ($product_orderable_id) {
                if ($product_orderable_id !== null) {
                    $query->where('product_orderable_id', $product_orderable_id);
                }
            })
            ->where(function ($query) use ($product_orderable_type) {
                if ($product_orderable_type !== null) {
                    $query->where('product_orderable_type', $product_orderable_type);
                }
            })
		    ->orderBy($col, $dir)
            ->paginate($per_page);

	    if ($request->wantsJson()) {
		    return $orders;
	    }

	    return view($this->route . '.index', compact('orders'), ['user' => Auth::user()])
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

    /**
     * @param OrderRequest $request
     * @return RedirectResponse
     * @throws AuthorizationException
     */
    public function store(OrderRequest $request): RedirectResponse
    {
        // Check authorization
        $this->authorize('create', $this->model);


        // Get request data
        $data = $request->only('user_id', 'order_num', 'product_orderable_id',
            'product_orderable_type', 'service_orderable_id', 'service_orderable_type',
            'amount', 'description', 'order_status');
        $user = Auth::user();
        if ($user->cant('status', $this->model)) {
            unset($data['order_status']);
        }

        // Create object
        $order = Order::create($data);


        return $this->redirect($request, $order->id, true);
    }


    /**
     * @param OrderRequest $request
     * @param $id
     * @return RedirectResponse
     * @throws AuthorizationException
     */
    public function update(OrderRequest $request, $id): RedirectResponse
    {
        // Check authorization
        $this->authorize('update', $this->model);


        $order = Order::findOrFail($id);

        // Get request data
        $data = $request->only('user_id', 'order_num', 'product_orderable_id',
            'product_orderable_type', 'service_orderable_id', 'service_orderable_type',
            'amount', 'description', 'order_status');
        $user = Auth::user();
        if ($user->cant('status', $this->model)) {
            unset($data['order_status']);
        }

        // Update data
        $order->update($data);


        // Return view
        return $this->redirect($request, $order->id);
    }

}
