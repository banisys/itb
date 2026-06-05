<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\DestroyableTrait;
use App\Http\Requests\Admin\SellerBankServiceRequest;
use App\Models\SellerBankService;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\AdminController;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;

class SellerBankServiceController extends AdminController
{

    use DestroyableTrait;

    protected $model = 'App\Models\SellerBankService';
    protected $route = 'admin.seller-bank-services';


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
        $per_page = Setting::get('back.perpage', 20);

	    $banks = SellerBankService::where(function ($query) use($q) {
				if ($q !== null) {
					if (stripos($q, 'id:') === 0)
					{
						$query->where('id', (int) substr($q, 3));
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
            'title','status','name','number','bank'
        );
    }
    /**
     * @param SellerBankServiceRequest $request
     * @return RedirectResponse
     * @throws AuthorizationException
     */
    public function store(SellerBankServiceRequest $request): RedirectResponse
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
        $bank = SellerBankService::create($data);

        return $this->redirect($request, $bank->id, true);
    }


    /**
     * @param SellerBankServiceRequest $request
     * @param $id
     * @return RedirectResponse
     * @throws AuthorizationException
     */
    public function update(SellerBankServiceRequest $request, $id): RedirectResponse
    {
        // Check authorization
        $this->authorize('update', $this->model);


        $bank = SellerBankService::findOrFail($id);

        // Get request data
        $data = $this->getRequestData($request);

        $user = Auth::user();
        if ($user->cant('status', $this->model)) {
            unset($data['status']);
        }
        // Update data
        $bank->update($data);

        // Return view
        return $this->redirect($request, $bank->id);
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

        $bank = SellerBankService::findOrFail($id);
        $bank->status = $request->status;
        $bank->save();

        return response()->json(['message' => "بانک مورد نظر با موفقیت تغییر وضعیت داده شد."], 200);
    }

}
