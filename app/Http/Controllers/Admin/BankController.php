<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\DestroyableTrait;
use App\Http\Controllers\PublishableTrait;
use App\Http\Requests\Admin\BankRequest;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\AdminController;
use App\Models\Bank;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;

class BankController extends AdminController
{

    use DestroyableTrait, PublishableTrait;

    protected $model = 'App\Models\Bank';
    protected $route = 'admin.banks';

    /**
     * @param Request $request
     * @return View|LengthAwarePaginator
     * @throws AuthorizationException
     */
    public function index(Request $request): View|LengthAwarePaginator
    {
        // Check authorization
        $this->authorize('_list', $this->model);

        list($col, $dir) = explode('|', $request->input('sort', 'id|asc'));
        $q = $request->input('q', null);
        $status = $request->input('status', null);
        $per_page = Setting::get('back.perpage', 20);

        $banks =
            Bank::where(function ($query) use ($q) {
                if ($q !== null) {
                    if (stripos($q, 'id:') === 0) {
                        $query->where('id', (int)substr($q, 3));
                    } else {
                        $query
                            ->orWhere('name', 'like', '%' . $q . '%')
                            ->orWhere('owner', 'like', '%' . $q . '%')
                            ->orWhere('account_no', 'like', '%' . $q . '%')
                            ->orWhere('card_no', 'like', '%' . $q . '%');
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
            return $banks;
        }

        return view($this->route . '.index', compact('banks'), ['user' => Auth::user()])
            ->with('i', (request()->input('page', 1) - 1) * $per_page);
    }

    /**
     * @return View|LengthAwarePaginator
     * @throws AuthorizationException
     */
    public function create(): View|LengthAwarePaginator
    {
        parent::create1();

        return view($this->route . '.create');
    }

    /**
     * @param $id
     * @return View|LengthAwarePaginator
     * @throws AuthorizationException
     */
    public function edit($id): View|LengthAwarePaginator
    {
        $data = parent::editData($id);

        return view($this->route . '.edit', $data);
    }

    /**
     * @param BankRequest $request
     * @return RedirectResponse
     * @throws AuthorizationException
     */
    public function store(BankRequest $request): RedirectResponse
    {
        // Check authorization
        $this->authorize('create', $this->model);


        // Get request data
        $data = $request->only('name', 'owner', 'account_no', 'card_no', 'status');
        $user = Auth::user();
        if ($user->cant('status', $this->model)) {
            unset($data['status']);
        }

        // Create object
        $bank = Bank::create($data);


        return $this->redirect($request, $bank->id, true);
    }

    /**
     * @param BankRequest $request
     * @param $id
     * @return RedirectResponse
     * @throws AuthorizationException
     */
    public function update(BankRequest $request, $id): RedirectResponse
    {
        // Check authorization
        $this->authorize('update', $this->model);


        // Get object
        $bank = Bank::findOrFail($id);

        // Get request data
        $data = $request->only('name', 'owner', 'account_no', 'card_no', 'status');
        $user = Auth::user();
        if ($user->cant('status', Bank::class)) {
            unset($data['status']);
        }

        // Update object
        $bank->update($data);


        // Return view
        return $this->redirect($request, $bank->id);
    }

}
