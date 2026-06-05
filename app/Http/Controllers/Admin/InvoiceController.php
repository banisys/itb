<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\DestroyableTrait;
use App\Models\Invoice;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use App\Http\Controllers\AdminController;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;

class InvoiceController extends AdminController
{

    use DestroyableTrait;

    protected $model = 'App\Models\Invoice';
    protected $route = 'admin.invoices';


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
        $q = $request->input('q');
        $status = $request->input('status');
        $seen = $request->input('seen');
        $user_id = $request->input('user_id');
        $discountCodeId = $request->input('discount_code_id');
        $per_page = Setting::get('back.perpage', 20);

        $invoices = Invoice::with([
            'sellerPersonality' => function ($query) {
                $query->select('id','call_number','address','postal_code','code_melli','status','type');
            },
            'user' => function ($query) use ($q) {
                $query->select('id', 'name');
            },
            'payment' => function ($query) {
                $query->select(
                    'user_id', 'invoice_id',
                    'seller_bank_id', 'description', 'amount',
                    'method', 'batchnum', 'pay_date', 'pay_number', 'payer_name',
                    'reference_number', 'terminal'
                );
            }
        ])->
        where(function ($query) use ($q) {
                if ($q !== null) {
                    if (stripos($q, 'id:') === 0) {
                        $query->where('id', (int)substr($q, 3));
                    }
                }
            })->
        where(function ($query) use ($seen) {
            if ($seen !== null) {
                $query->where('seen', (int)$seen);
            }
        })->
        where(function ($query) use ($status) {
                if ($status !== null) {
                    $query->where('status', $status);
                }
            })->
        where(function ($query) use ($discountCodeId) {
                if ($discountCodeId !== null) {
                    $query->where('discount_code_id', $discountCodeId);
                }
            })->
        where(function ($query) use ($user_id) {
                if ($user_id !== null) {
                    $query->where('user_id', $user_id);
                }
            })->
        whereHas('user', function ($query) use ($q) {
            if($q){
                $query->where('name', 'like', '%' . $q . '%');
            }
        })->
        orderBy($col, $dir)->
        paginate($per_page);

        if ($request->wantsJson()) {
            return $invoices;
        }

        return view($this->route . '.index', compact('invoices'), ['user' => Auth::user()])
            ->with('i', (request()->input('page', 1) - 1) * $per_page);
    }


    public function updateInvoiceSeen(Request $request)
    {
        Invoice::whereIn('id', $request->invoice_ids)->update([
            'seen' => $request->seen
        ]);

        return response('successfully updated', 200);
    }

}
