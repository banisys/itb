<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\DestroyableTrait;
use App\Http\Requests\Admin\DiscountCodeRequest;
use App\Http\Requests\Admin\OrderRequest;
use App\Models\DiscountCode;
use App\Models\DiscountCodeLog;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\AdminController;
use App\Models\Order;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;

class DiscountCodeLogController extends AdminController
{

    use DestroyableTrait;

    protected $model = 'App\Models\DiscountCode';
    protected $route = 'admin.discount-code-logs';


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

	    $discountCodeLogs = DiscountCodeLog::with([])
            ->where(function ($query) use($q) {
				if ($q !== null) {
					if (stripos($q, 'id:') === 0)
					{
						$query->where('id', (int) substr($q, 3));
					}
					else
					{
						$query->orWhereHas('discountCode',function ($query) use ($q){
                            $query->where('code', 'like', '%' . $q . '%');
                        });
					}
				}
	        })
            ->where(function ($query) use ($user_id) {
                if ($user_id !== null) {
                    $query->where('user_id', $user_id);
                }
            })
            ->with([
               'user' => function($query){
                    $query->select('id','name');
               },
                'discountCode' => function($query){
                    $query->select('id','code','amount','type');
                }
            ])
		    ->orderBy($col, $dir)
            ->paginate($per_page);

	    if ($request->wantsJson()) {
		    return $discountCodeLogs;
	    }

	    return view($this->route . '.index', compact('discountCodeLogs'), ['user' => Auth::user()])
		    ->with('i', (request()->input('page', 1) - 1) * $per_page);
    }

}
