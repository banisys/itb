<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use App\Http\Controllers\AdminController;
use App\Models\UserAction;
use App\Models\User;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;

class UserActionController extends AdminController
{
    protected $model = 'App\Models\UserAction';
    protected $route = 'admin.user-actions';


    /**
     * @param Request $request
     * @return LengthAwarePaginator|View
     * @throws AuthorizationException
     */
    public function index(Request $request): View|LengthAwarePaginator
    {
        // Check authorization
        $this->authorize('_list', $this->model);

	    list($col, $dir) = explode('|', $request->input('sort', 'created_at|desc'));
		$user_id = (integer) $request->input('user_id', 0);
		$action = $request->input('action', null);
		$actionable_type = $request->input('actionable_type', null);
		$actionableIds = $request->input('actionable_ids', null);

		$q = $request->input('q', null);
        $per_page = Setting::get('back.perpage', 20);

	    $userActions = UserAction::with('user', 'actionable')
		    ->where(function ($query) use ($user_id) {
			    if ($user_id !== 0) {
				    $query->where('user_id', '=', $user_id);
			    }
	        })
		    ->where(function ($query) use ($actionable_type) {
			    if ($actionable_type !== null) {
				    $query->where('actionable_type', '=', $actionable_type);
			    }
		    })
		    ->where(function ($query) use ($action) {
			    if ($action !== null) {
				    $query->where('action', '=', $action);
			    }
		    })
		    ->where(function ($query) use ($q) {
				if ($q !== null) {
					if (stripos($q, 'id:') === 0) {
						$query->where('id', '=', (int) substr($q, 3));
					}
				}
	        })
            ->when($actionableIds, function ($query) use ($actionableIds) {
                if (is_array($actionableIds)) {
                    $query->whereIn('actionable_id', $actionableIds);
                }
	        })
		    ->orderBy($col, $dir)->paginate($per_page);

	    if ($request->wantsJson()) {
		    return $userActions;
	    }

        $users = User::select('id', 'name')
            ->where('role_id', '!=', 2)
            ->where('role_id', '!=', 3)
            ->get();

	    return view($this->route . '.index', [
    		'useractions' => $userActions,
	        'users' => $users,
            'user' => Auth::user(),
            'i' => (request()->input('page', 1) - 1) * $per_page
        ]);
    }

}
