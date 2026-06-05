<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\AdminController;
use App\Models\Role;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\View\View;

/**
 * Class LaboratoryAccessibilityController
 * @package App\Http\Controllers\Admin
 */
class LaboratoryAccessibilityController extends AdminController
{

    protected $model = 'App\Models\Accessibility';
    /**
     * @param Request $request
     * @return LengthAwarePaginator|View
     * @throws AuthorizationException
     */
    public function index(Request $request): LengthAwarePaginator|View
    {

        // Check authorization
        $this->authorize('_list', $this->model);

        $roles = Role::all();

        return view('admin.laboratory.accessibility', [
            'roles' => $roles,
            'user' => Auth::user(),
        ]);
    }

    /**
     * @param $routeName
     * @return array
     */
    protected function getRoutesByName($routeName): array
    {

        $routes_name = [];
        foreach (Route::getRoutes() as $key => $route) {
            if (str_contains($route->uri, $routeName)){
                $action = $route->getAction();
                if (array_key_exists('as', $action)) {
                    $routes_name[$key]['actions'] = $action['as'];
                }
                $routes_name[$key]['url'] = $route->uri;
            }
        }
        return $routes_name;
    }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function run(Request $request): JsonResponse
    {
        // Check authorization
        $this->authorize('view', 'App\Accessibility');

        $roleId = $request->role_id;
        $result = [];
        $type = '';
        if ($request->model) {
            $roles = Role::all();
            foreach ($roles as $role) {
                foreach ($role->permissions as $key => $permission) {
                    if (str_contains($request->model, $key)) {
                        $result[] = $role;
                    }
                }
            }
            $type = 'model';
        }else if ($request->user_id){
            $user = User::where('id',$request->user_id)->first();
            if (!$user){
                return response()->json(['message' => 'شناسه کاربر اشتباه است'], 404);
            }
            $result = [Role::find($user->role_id)];
            $type = 'role';
        }else if ($roleId){
            $result = [Role::find($roleId)];
            $type = 'role';
        }

        return response()->json(['roles' => $result,'type' => $type], 200);
    }

}
