<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\SellerController;
use App\Http\Requests\Seller\OrderRequest;
use App\Models\Membership;
use Carbon\Carbon;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;
use App\Models\Page;
use App\Models\Setting;
use App\Models\Order;
use App\Helpers\ModuleHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

/**
 * Class OrderController
 * @package App\Http\Controllers\Seller
 */
class OrderController extends SellerController
{

    /**
     * @param Request $request
     * @return LengthAwarePaginator|View
     */
    public function index(Request $request): LengthAwarePaginator|View
    {
        // Load data with no cache
        list($col, $dir) = explode('|', $request->input('sort', 'id|asc'));
        $q = $request->input('q', null);
        $user_id = Auth::user()->id;
        $order_status = $request->input('order_status', null);
        $product_orderable_type = $request->input('product_orderable_type', null);
        $per_page = Setting::get('back.perpage', 20);

        $orders = Order::with(['productOrderable', 'serviceOrderable'])
            ->where(function ($query) use ($q) {
                if ($q !== null) {
                    $query
                        ->orWhere('order_num', 'like', '%' . $q . '%')
                        ->orWhere('description', 'like', '%' . $q . '%');
                }
            })
            ->where(function ($query) use ($order_status) {
                if ($order_status !== null) {
                    $query->where('order_status', $order_status);
                }
            })
            ->where(function ($query) use ($product_orderable_type) {
                if ($product_orderable_type !== null) {
                    $query->where('product_orderable_type', $product_orderable_type);
                }
            })
            ->where('user_id', $user_id)
            ->orderBy($col, $dir)
            ->paginate($per_page);

        if ($request->wantsJson()) {
            return $orders;
        }

        // Load page component and modules
        list($component_data, $modules_data) = $this->loadPage($request);

        // Set aditional data
        $component_data['orders'] = $orders;

        // component_data, modules_data
        return view('seller.orders.index', $component_data, $modules_data);
    }


    /**
     * @param $id
     * @return LengthAwarePaginator|View
     * @throws AuthorizationException
     */
    public function show($id): LengthAwarePaginator|View
    {
        $order = Order::findOrFail($id);

        // Check authorization
        $this->authorize('own', $order);


        // Get route
        $route = Route::current();

        // get cache_key
        $cache_key = url()->full();


        // Load page component
        $component_data = Cache::remember($cache_key, 900, function () use ($route) {
            // Load page
            $page = Page::where('route_uri', 'seller')->first();

            // Return
            return [
                'page' => $page,
            ];
        });

        if (!$component_data)
            abort(404);

        $component_data['order'] = $order;

        // Load page modules
        $modules_data = ModuleHelper::getAll($component_data['page'], $route);

        // component_data, modules_data
        return view('seller.orders.edit', $component_data, $modules_data);
    }


    /**
     * @param OrderRequest $request
     * @return RedirectResponse
     */
    public function store(OrderRequest $request): RedirectResponse
    {
        // Get request data
        $data = $request->only('product_orderable_id', 'amount', 'description', 'product_orderable_type');
        $now = Carbon::now();

        $user = Auth::user();

        if (isset($data['product_orderable_type'])) {
            switch ($data['product_orderable_type']) {
                case 'membership':
                    $product = Membership::findOrFail($data['product_orderable_id']);
                    break;
                default:
                    return redirect()->route('seller.index', [])->with('danger', 'Error!');
            }

            if (!$product) {
                return redirect()->route('seller.index', [])->with('danger', 'Error!');
            }

            $data['amount'] = $product->price;
        } else {
            $data['amount'] = str_replace(',', '', $data['amount']);
            $data['amount'] = (int) $data['amount'];
        }

        // Check amount
        if (!$data['amount'] || $data['amount'] < 1000) {
            return redirect()->route('seller.pay.index')->with('danger', __('Price must be greather than 100000!'));
        }

        // Create order
        $data['user_id'] = $user->id;
        $data['order_status'] = 'created';
        $data['order_num'] = Order::createOrderNumber();
        if (isset($data['product_orderable_type'])) {
            $data['service_orderable_type'] = $data['product_orderable_type'] . 'service';
        }
        if (!isset($data['description']) || !$data['description']) {
            $data['description'] = '';
        }

        $order = Order::create($data);

        Session::put('order_id', $order->id);

        // show thank-you page
        return redirect()->route('site.pay.thank-you', [])->with('success', 'Your order successfully created!');
    }

}
