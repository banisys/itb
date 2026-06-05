<?php

namespace App\Http\Controllers\Admin;

use App\Lib\Traits\BSendMessageTrait;
use App\Models\City;
use App\Http\Controllers\AdminController;
use App\Notifications\AdminMessage;
use App\Models\Pack;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;
use App\Models\Setting;
use App\Models\State;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\Admin\UserRequest;
use Illuminate\Support\Facades\Notification;

class UserController extends AdminController
{

    use BSendMessageTrait;

    protected $model = 'App\Models\User';
    protected $route = 'admin.users';

    /**
     * @param $filters
     * @return mixed
     */
    protected function prepareFilters($filters)
    {
        if (isset($filters['sort'])) {
            list($col, $dir) = explode('|', $filters['sort']);
        } else {
            $col = 'id';
            $dir = 'asc';
        }

        $q = $filters['q'];
        $role_id = $filters['role_id'];
        $active = $filters['active'];
        $city_id = $filters['city_id'];
        $state_id = $filters['state_id'];
        $gender = $filters['gender'];


        return User::select('id', 'role_id', 'city_id', 'name', 'email', 'birth_date', 'gender', 'mobile', 'active',
            'created_at', 'updated_at', 'email_verified_at', 'active_email', 'active_mobile')
            ->with(
                [
                    'role' => function ($query) {
                        $query->select('id', 'name');
                    },
                    'city' => function ($query) {
                        $query->select('id', 'name', 'state_id');
                    },
                    'lastLogin' => function ($query) {
                        $query->select('id', 'created_at', 'properties', 'subject_id');
                    },
                    'lastLogout' => function ($query) {
                        $query->select('id', 'created_at', 'properties', 'subject_id');
                    },
                ]
            )
            //->LeftJoin('api_cities', 'api_cities.id', '=', 'api_users.city_id')
            //->LeftJoin('api_states', 'api_states.id', '=', 'api_cities.state_id')
            ->where(function ($query) use ($q) {
                if ($q !== null) {
                    if (stripos($q, 'id:') === 0) {
                        $query->where('id', (int)substr($q, 3));
                    } else {
                        $query
                            ->orWhere('name', 'like', '%' . $q . '%')
                            ->orWhere('email', 'like', '%' . $q . '%')
                            ->orWhere('mobile', 'like', '%' . $q . '%');
                    }
                }
            })
            ->where(function ($query) use ($role_id) {
                if ($role_id !== null) {
                    $query->whereHas('role', function ($query) use ($role_id) {
                        $query->where('id', (int)$role_id);
                    });
                }
            })
            ->where(function ($query) use ($active) {
                if ($active !== null) {
                    $query->where('active', (int)$active);
                }
            })
            ->where(function ($query) use ($city_id) {
                if ($city_id !== null) {
                    $query->where('city_id', (int)$city_id);
                }
            })
            ->where(function ($query) use ($state_id) {
                if ($state_id !== null) {
                    $query->whereHas('city', function ($query) use ($state_id) {
                        $query->where('state_id', (int)$state_id);
                    });
                }
            })
            ->where(function ($query) use ($gender) {
                if ($gender !== null) {
                    $query->where('gender', $gender);
                }
            })
            ->orderBy($col, $dir);
    }


    /**
     * @param Request $request
     * @return Application|Factory|View|\Illuminate\Foundation\Application|JsonResponse
     * @throws AuthorizationException
     * January 08, 2024
     */
    public function index(Request $request): \Illuminate\Foundation\Application|View|Factory|JsonResponse|Application
    {
        // Check authorization
        $this->authorize('_list', $this->model);


        if ($request->wantsJson()) {

            $filters = [
                'sort' => $request->input('sort', 'id|asc'),
                'q' => $request->input('q', null),
                'role_id' => $request->input('role_id', null),
                'active' => $request->input('active', null),
                'city_id' => $request->input('city_id', null),
                'state_id' => $request->input('state_id', null),
                'gender' => $request->input('gender', null),
            ];

            $per_page = Setting::get('back.perpage', 20);


            $users_query = $this->prepareFilters($filters);
            $users = $users_query->paginate($per_page);

            return response()->json($users, 200);
        }

        $allroles = Role::select('id AS value', 'name AS text')->where('id', '<>', 4)->get();
        $allstates = State::select('id AS value', 'name AS text')->orderBy('name', 'asc')->get();
        $allcities = City::select('id AS value', 'name AS text', 'state_id')->orderBy('name', 'asc')->get();


        return view($this->route . '.index',
            [
                'allroles' => $allroles,
                'user' => Auth::user(),
                'allstates' => $allstates,
                'allcities' => $allcities,
            ]);
    }


    /**
     * @return View|array
     * @throws AuthorizationException
     */
    public function create(): View|array
    {
        parent::create1();

        // Get all roles
        $allRoles = Role::pluck('name', 'id');

        // Get all states and cities
        // $roles->prepend(__('Select from the list'), '');
        $allStates = State::pluckGroupCities();

        return view($this->route . '.create', [
            'allroles' => $allRoles,
            'allstates' => $allStates,
            //'currentUser' => $currentUser,
        ]);
    }


    /**
     * @param $id
     * @return array|View
     * @throws AuthorizationException
     */
    public function edit($id): array|View
    {
        $data = parent::editData($id);
        //$currentUser = Auth::user();

        // Get all roles
        $allRoles = Role::pluck('name', 'id');


        // Get all states and cities
        // $roles->prepend(__('Select from the list'), '');
        $mergeData = [
            //'currentUser' => $currentUser,
            'allstates' => State::pluckGroupCities(),
            'allroles' => $allRoles,
        ];


        return view($this->route . '.edit', $data, $mergeData);
    }


    /**
     * @param UserRequest $request
     * @return RedirectResponse
     * @throws AuthorizationException
     */
    public function store(UserRequest $request): RedirectResponse
    {
        // Check authorization
        $this->authorize('create', $this->model);

        // Get request data
        $data = $request->only('role_id', 'city_id', 'name', 'email', 'birth_date',
            'gender', 'mobile', 'mobile_public', 'active', 'password', 'ret_password');
        $user = Auth::user();
        if ($user->cant('status', $this->model)) {
            unset($data['active']);
        }

        // Check for unique email
        $temp = User::where('email', $data['email'])->first();
        if ($temp) {
            return redirect()->back()->with('danger', 'The email has already been taken.');
        }

        // Means password not set
        if (empty($data['password']) && empty($data['ret_password'])) {
            $data['password'] = '';
            unset($data['ret_password']);
        } else {
            if ($data['password'] !== $data['ret_password']) {
                return redirect()->back()->with('danger', 'The ret password and password must match.');
            } else {
                $data['password'] = bcrypt($data['password']);
                unset($data['ret_password']);
            }
        }

        // Create object
        $user = User::create($data);


        return $this->redirect($request, $user->id, true);
    }

    /**
     * @param UserRequest $request
     * @param $id
     * @return RedirectResponse
     * @throws AuthorizationException
     */
    public function update(UserRequest $request, $id): RedirectResponse
    {
        // Check authorization
        $this->authorize('update', $this->model);

        // Get object
        $user = User::findOrFail($id);

        // Get request data
        $data = $request->only('role_id', 'city_id', 'name', 'email', 'birth_date',
            'gender', 'mobile', 'mobile_public', 'active', 'password', 'ret_password');
        if (Auth::user()->cant('status', $user)) {
            unset($data['active']);
        }

        // Check for unique email
        $temp = User::where('email', $data['email'])->first();
        if ($temp && $temp->id !== $user->id) {
            return redirect()->back()->with('danger', 'The email has already been taken.');
        }


        // Update password

        // Means password not changed
        if (empty($data['password']) && empty($data['ret_password'])) {
            unset($data['password']);
            unset($data['ret_password']);
        } else {
            if ($data['password'] !== $data['ret_password']) {
                return redirect()->back()->with('danger', 'The ret password and password must match.');
            } else {
                $data['password'] = bcrypt($data['password']);
                unset($data['ret_password']);
            }
        }


        // Update user
        $user->update($data);


        // Return view
        return $this->redirect($request, $user->id);
    }


    /**
     * @param $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function show($id): JsonResponse
    {
        // Check authorization
        $this->authorize('view', $this->model);

        $user = User::with(['seller', 'bot'])->findOrFail($id);

        return response()->json(['user' => $user], 200);
    }


    /**
     * @param $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function active($id): JsonResponse
    {
        $user = User::findOrFail($id);

        // Check authorization
        $this->authorize('status', $user);


        $user->update(['active' => !$user->active]);


        return response()->json([], 200);
    }

    /**
     * @param array $ids
     * @return mixed
     */
    private function getUsersBySelected(array $ids = []): mixed
    {
        return User::whereIn('id', $ids)->get();
    }

    /**
     * @param array $filters
     * @return mixed
     */
    private function getUsersByFilter(array $filters): mixed
    {
        $users_query = $this->prepareFilters($filters);
        return $users_query->get();
    }

    /**
     * @param $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function destroy($id): JsonResponse
    {
        $user = User::findOrFail($id);

        // Check authorization
        $this->authorize('delete', $user);


        try {
            $user->delete();
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }


        return response()->json([], 200);
    }


    /**
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function clearMobileVerify(Request $request): JsonResponse
    {
        // Check authorization
        $this->authorize('clearmobileverify', $this->model);

        $ids = $request->input('ids', []);

        $affected = User::whereIn('id', $ids)
            ->whereIn('role_id', [2, 3])
            ->where('active_mobile', 1)
            ->update([
                'active' => 2,
                'active_mobile' => 0
            ]);

        return response()->json(['count' => $affected, 'message' => 'تاییدیه موبایل' . ' ' .
            $affected . ' ' . 'کاربر با موفقیت حذف شد!'], 200);
    }

}
