<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\DestroyableTrait;
use App\Http\Requests\Admin\PaymentRequest;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\AdminController;
use App\Models\Payment;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;

class PaymentController extends AdminController
{

    use DestroyableTrait;

    protected $model = 'App\Models\Payment';
    protected $route = 'admin.payments';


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
        $bank_id = $request->input('bank_id', null);
        $user_id = $request->input('user_id', null);
        $method = $request->input('method', null);
        $per_page = Setting::get('back.perpage', 20);

        $payments = Payment::where(function ($query) use ($q) {
            if ($q !== null) {
                if (stripos($q, 'id:') === 0) {
                    $query->where('id', (int)substr($q, 3));
                } else {
                    $query
                        ->orWhere('description', 'like', '%' . $q . '%')
                        ->orWhere('amount', 'like', '%' . $q . '%')
                        ->orWhere('batchnum', 'like', '%' . $q . '%');
                }
            }
        })
            ->where(function ($query) use ($status) {
                if ($status !== null) {
                    $query->where('status', $status);
                }
            })
            ->where(function ($query) use ($bank_id) {
                if ($bank_id !== null) {
                    $query->where('bank_id', $bank_id);
                }
            })
            ->where(function ($query) use ($user_id) {
                if ($user_id !== null) {
                    $query->where('user_id', $user_id);
                }
            })
            ->where(function ($query) use ($method) {
                if ($method !== null) {
                    $query->where('method', $method);
                }
            })
            ->orderBy($col, $dir)
            ->paginate($per_page);

        if ($request->wantsJson()) {
            return $payments;
        }

        return view($this->route . '.index', compact('payments'), ['user' => Auth::user()])
            ->with('i', (request()->input('page', 1) - 1) * $per_page);
    }


    /**
     * @return LengthAwarePaginator|View
     * @throws AuthorizationException
     */
    public function create(): LengthAwarePaginator|View
    {
        parent::create1();

        return view($this->route . '.create');
    }

    /**
     * @param $id
     * @return array|View
     * @throws AuthorizationException
     */
    public function edit($id): array|View
    {
        $data = parent::editData($id);

        return view($this->route . '.edit', $data);
    }

    /**
     * @param PaymentRequest $request
     * @return RedirectResponse
     * @throws AuthorizationException
     */
    public function store(PaymentRequest $request): RedirectResponse
    {
        // Check authorization
        $this->authorize('create', $this->model);


        // Get request data
        $data = $request->only('user_id', 'order_id', 'bank_id', 'description',
            'amount', 'method', 'batchnum', 'pay_date', 'status');
        $user = Auth::user();
        if ($user->cant('status', $this->model)) {
            unset($data['status']);
        }

        // Create object
        $payment = Payment::create($data);


        return $this->redirect($request, $payment->id, true);
    }

    /**
     * @param PaymentRequest $request
     * @param $id
     * @return RedirectResponse
     * @throws AuthorizationException
     */
    public function update(PaymentRequest $request, $id): RedirectResponse
    {
        // Check authorization
        $this->authorize('update', $this->model);


        // Get page
        $payment = Payment::findOrFail($id);

        // Get request data
        $data = $request->only('user_id', 'order_id', 'bank_id', 'description',
            'amount', 'method', 'batchnum', 'pay_date', 'status');
        $user = Auth::user();
        if ($user->cant('status', $this->model)) {
            unset($data['status']);
        }

        // Update page
        $payment->update($data);


        // Return view
        return $this->redirect($request, $payment->id);
    }

}
