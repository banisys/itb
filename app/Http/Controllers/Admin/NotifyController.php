<?php

namespace App\Http\Controllers\Admin;

use App\Models\Notify;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\AdminController;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;

class NotifyController extends AdminController
{

    protected $model = 'App\Models\Notify';
    protected $route = 'admin.notifies';


    /**
     * @param Request $request
     * @return array|LengthAwarePaginator
     * @throws AuthorizationException
     */
    public function index(Request $request): array|LengthAwarePaginator
    {
        // Check authorization
        $this->authorize('_list', $this->model);

        $user = Auth::user();
        if ($request->wantsJson()) {
            // tasks
            return Notify::select('id', 'user_id', 'notifiable_type', 'notifiable_id', 'created_at', 'updated_at')
                ->with(
                [
                    'notifiable.storeRelation' => function ($query) {
                        $query->select('id', 'store_id', 'admin_id', 'text', 'created_at', 'updated_at', 'task_id');
                    },
                    'notifiable.storeRelation.store' => function ($query) {
                        $query->select('id');
                    },
                    'notifiable.storeRelation.store.seller' => function ($query) {
                        $query->select('id', 'user_id', 'store_name');
                    }
                ])
                ->where('user_id', $user->id)
                ->where('notifiable_type', 'task')
                ->orderBy('id', 'desc')
                ->paginate(100);
        }

        return [];
    }

    /**
     * @param $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function destroy($id): JsonResponse
    {
        // Check authorization
        $this->authorize('delete', $this->model);


        try {
            Notify::findOrFail($id)->delete();
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }


        return response()->json([], 200);
    }

}
