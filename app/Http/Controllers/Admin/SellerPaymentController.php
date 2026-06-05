<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\DestroyableTrait;
use App\Http\Requests\Admin\SellerPaymentRequest;
use App\Models\SellerPayment;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\AdminController;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;

class SellerPaymentController extends AdminController
{
    use DestroyableTrait;

    protected $model = 'App\Models\SellerPayment';
    protected $route = 'admin.seller-payments';

    public function index(Request $request)
    {
        // Check authorization
        $this->authorize('_list', $this->model);

        list($col, $dir) = explode('|', $request->input('sort', 'id|asc'));
        $q = $request->input('q', null);
        $status = $request->input('status', null);
        $user_id = $request->input('user_id', null);
        $invoice_id = $request->input('invoice_id', null);
        $bank_id = $request->input('bank_id', null);
        $per_page = Setting::get('back.perpage', 20);
        $seen = $request->input('seen');
        $payments = SellerPayment::with([
            'user' => function ($query) {
                $query->select('id', 'name');
            },
            'bank' => function ($query) {
                $query->select('id', 'name');
            },
            'invoice' => function ($query) {
                $query->select(
                    'id',
                    'user_id',
                    'code',
                    'discount_code_id',
                    'amount',
                    'discount_amount',
                    'tax_amount',
                    'final_amount',
                    'status',
                    'items',
                    'factor_url'
                );
            }
        ])->

                    whereHas('user', function ($query) use ($q) {
                        if($q){
                            $query->where('name', 'like', '%' . $q . '%');
                        }
                    })
            ->where(function ($query) use ($seen) {
                        if ($seen !== null) {
                            $query->where('seen', (int)$seen);
                        }
                    })
            ->where(function ($query) use ($q) {
                if ($q !== null) {
                    if (stripos($q, 'id:') === 0) {
                        $query->where('id', (int) substr($q, 3));
                    }
                }
            })->orderBy($col, $dir)
            ->paginate($per_page);
        //            foreach ([
        //                'status' => $status,
        //                 'user_id' => $user_id,
        //                 'invoice_id' => $invoice_id,
        //                 'bank_id' => $bank_id
        //            ] as  $key => $field){
        //                $payments->where(function ($query) use ($key,$field) {
        //                    if ($field !== null) {
        //                        $query->where($key, $field);
        //                    }
        //                });
        //            }
        //        $payments;

        if ($request->wantsJson()) {
            return $payments;
        }

        return view($this->route . '.index', compact('payments'), ['user' => Auth::user()])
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
            'user_id',
            'invoice_id',
            'bank_id',
            'description',
            'amount',
            'method',
            'batchnum',
            'pay_date',
            'status',
            'pay_number',
            'payer_name',
            'reference_number',
            'terminal'
        );
    }
    /**
     * @param SellerPaymentRequest $request
     * @return RedirectResponse
     * @throws AuthorizationException
     */
    public function store(SellerPaymentRequest $request): RedirectResponse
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
        $payment = SellerPayment::create($data);

        return $this->redirect($request, $payment->id, true);
    }


    /**
     * @param SellerPaymentRequest $request
     * @param $id
     * @return RedirectResponse
     * @throws AuthorizationException
     */
    public function update(SellerPaymentRequest $request, $id): RedirectResponse
    {
        // Check authorization
        $this->authorize('update', $this->model);


        $payment = SellerPayment::findOrFail($id);

        // Get request data
        $data = $this->getRequestData($request);
        $user = Auth::user();
        if ($user->cant('status', $this->model)) {
            unset($data['status']);
        }

        // Update data
        $payment->update($data);

        // Return view
        return $this->redirect($request, $payment->id);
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

        $payment = SellerPayment::findOrFail($id);
        $payment->status = $request->status;
        $payment->save();

        return response()->json(['message' => "پرداخت مورد نظر با موفقیت تغییر وضعیت داده شد."], 200);
    }

    public function updatePaymentSeen(Request $request)
    {
        SellerPayment::whereIn('id', $request->invoice_ids)->update([
            'seen' => $request->seen
        ]);

        return response('successfully updated', 200);
    }
}
