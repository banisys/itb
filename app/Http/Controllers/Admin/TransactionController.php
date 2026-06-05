<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\DestroyableTrait;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use App\Http\Controllers\AdminController;
use App\Models\Transaction;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;

class TransactionController extends AdminController
{

    use DestroyableTrait;

    protected $model = 'App\Models\Transaction';
    protected $route = 'admin.transactions';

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
		$q = $request->q;
        $verified = $request->verified;
        $user_id = $request->user_id;
        $transaction_id = $request->transaction_id;
        $per_page = Setting::get('back.perpage', 20);

	    $transactions = Transaction::with(['user.seller', 'ad'])
            ->where(function ($query) use ($q) {
				if ($q !== null) {
					if (stripos($q, 'id:') === 0) {
						$query->where('id', (int) substr($q, 3));
					} else {
						$query->orWhere('transaction_reference_id', 'like', '%' . $q . '%')
							->orWhere('trace_number', 'like', '%' . $q . '%')
							->orWhere('reference_number', 'like', '%' . $q . '%')
							->orWhere('description', 'like', '%' . $q . '%');
					}
				}
	        })
            ->where(function ($query) use ($verified) {
                if ($verified !== null) {
                    $query->where('verified', $verified);
                }
            })
            ->where(function ($query) use ($user_id) {
                if ($user_id !== null) {
                    $query->where('user_id', $user_id);
                }
            })
            ->where(function ($query) use ($transaction_id) {
                if ($transaction_id !== null) {
                    $query->where('transaction_id', $transaction_id);
                }
            })
		    ->orderBy($col, $dir)
            ->paginate($per_page);

	    if ($request->wantsJson()) {
		    return $transactions;
	    }

	    return view($this->route . '.index', compact('transactions'), ['user' => Auth::user()])
		    ->with('i', (request()->input('page', 1) - 1) * $per_page);
    }

    /**
     * @return array|View
     */
    public function create(): array|View
    {
        abort(404);
//        parent::create();
//
//        return view($this->route . '.create');
    }


    /**
     * @param $id
     * @return array|View
     */
    public function edit($id): View|array|Application
    {
        abort(404);
//        $data = parent::edit($id);
//
//        return view($this->route . '.edit', $data);
    }

    /**
     * @param $request
     * @return void
     */
    public function store($request): void
    {
        abort(404);
//        // Check authorization
//        $this->authorize('create', $this->model);
//
//
//        // Get request data
//        $data = $request->only('user_id', 'transaction_num', 'product_transactionable_id',
//            'product_transactionable_type', 'service_transactionable_id', 'service_transactionable_type',
//            'amount', 'description', 'transaction_status');
//        $user = Auth::user();
//        if ($user->cant('status', $this->model)) {
//            unset($data['transaction_status']);
//        }
//
//        // Create object
//        $transaction = Transaction::create($data);
//
//
//        return $this->redirect($request, $transaction->id, true);
    }

    /**
     * @param $request
     * @param $id
     * @return void
     */
    public function update($request, $id): void
    {
        abort(404);
//        // Check authorization
//        $this->authorize('update', $this->model);
//
//
//        $transaction = Transaction::findOrFail($id);
//
//        // Get request data
//        $data = $request->only('user_id', 'transaction_num', 'product_transactionable_id',
//            'product_transactionable_type', 'service_transactionable_id', 'service_transactionable_type',
//            'amount', 'description', 'transaction_status');
//        $user = Auth::user();
//        if ($user->cant('status', $this->model)) {
//            unset($data['transaction_status']);
//        }
//
//        // Update data
//        $transaction->update($data);
//
//
//        // Return view
//        return $this->redirect($request, $transaction->id);
    }

}
