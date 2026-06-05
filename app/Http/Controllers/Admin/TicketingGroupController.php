<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\AdminController;
use App\Models\TicketingGroup;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class TicketingGroupController extends AdminController
{
    protected $model = 'App\Models\TicketingGroup';

    /**
     * @param Request $request
     * @return LengthAwarePaginator|View
     * @throws AuthorizationException
     */
    public function index(Request $request): LengthAwarePaginator|View
    {
        $this->authorize('_list', $this->model);
        if ($request->wantsJson()) {
            return TicketingGroup::with(['users' => function ($query) {
                $query->select('api_users.id', 'name', 'id AS value');
            }])->
            select
            ([
                'id',
                'name',
                'status',
                DB::raw('count(wp_api_ticketing_group_user.user_id) AS admins_count')
            ])->
            leftJoin('api_ticketing_group_user', function ($join) {
                $join->on('api_ticketing_group_user.ticketing_group_id', '=', 'api_ticketing_groups.id');
            })->
            groupBy('api_ticketing_groups.id')->
            paginate(20);
        }
        $users = User::whereNotIn('role_id', [2, 3])->select('name', 'id AS value')->get();
        $user = Auth::user();
        return view('admin.support-groups.index', compact('user', 'users'));
    }

    /**
     * @param Request $request
     * @param $id
     * @return Response
     * @throws AuthorizationException
     * @throws ValidationException
     */
    public function _edit(Request $request, $id): Response
    {
        $this->authorize('update', $this->model);
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'max:191'],
            'ids' => ['required'],
        ]);
        $validator->validate();
        $users = User::whereIn('id', $request->ids)->whereNotIn('role_id', [2, 3])->get();
        if (!$users->count()) {
            return response(['message' => 'کاربران انتخاب شده نامعتبر می باشند، لطفا مجداد امتحان فرمایید!'], 403);
        }
        $group = TicketingGroup::findOrFail($id);
        $group->update(['name' => $request->name,]);//ok
        $group->users()->detach($users);
        $group->users()->sync($users);
        return response(['message' => 'done'], 200);
    }

    /**
     * @param Request $request
     * @return Response
     * @throws AuthorizationException
     * @throws ValidationException
     */
    public function store(Request $request): Response
    {
        $this->authorize('create', $this->model);
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'max:191'],
            'ids.*' => ['required'],
        ]);
        $validator->validate();
        $users = User::whereIn('id', $request->ids)->whereNotIn('role_id', [2, 3])->get();
        if (!$users->count()) {
            return response(['message' => 'کاربران انتخاب شده نامعتبر می باشند، لطفا مجداد امتحان فرمایید!'], 403);
        }
        TicketingGroup::create([
            'name' => $request->name,
        ])->users()->sync($users);
        return response(['message' => 'done'], 200);
    }

    /**
     * @param $id
     * @return Response
     * @throws AuthorizationException
     */
    public function destroy($id): Response
    {
        $this->authorize('delete', $this->model);
        $group = TicketingGroup::findOrFail($id);
        if ($group->tickets()->exists()) {
            return response(['message' => 'شما قادر به حذف گروه هایی که تیکت دارند نمی باشید!'], 403);
        }
        $group->delete();
        return response(['message' => 'done'], 200);
    }
}
