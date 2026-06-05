<?php

namespace App\Http\Controllers\Admin;

use App\Models\UserReport;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\AdminController;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;

/**
 * Class UserReportController
 * @package App\Http\Controllers\Admin
 */
class UserReportController extends AdminController
{


    protected $model = 'App\Models\UserReport';
    protected $route = 'admin.user-reports';


    /**
     * @param Request $request
     * @return LengthAwarePaginator|View
     * @throws AuthorizationException
     */
    public function index(Request $request): LengthAwarePaginator|View
    {
        // Check authorization
        $this->authorize('_list', $this->model);


        if ($request->wantsJson()) {
            list($col, $dir) = explode('|', $request->input('sort', 'id|desc'));
            $q = $request->input('q', null);
            $per_page = Setting::get('back.perpage', 20);

            $filters = $request->only(['done', 'reply', 'user_id']);

            return UserReport::with(['price.user.seller', 'message.sender.seller', 'price.product'])
                ->searchId($q)
                ->search($q)
                ->filter($filters)
                ->orderBy($col, $dir)
                ->paginate($per_page);
        }

        return view($this->route . '.index',
            [
                'user' => Auth::user(),
            ]);
    }


    /**
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function bDone(Request $request): JsonResponse
    {
        // Check authorization
        $this->authorize('status', $this->model);

        $items = $request->input('items');

        $ids = [];
        if (count($items)) {
            $done = $items[0]['done'];
            foreach ($items as $i => $item) {
                $ids[] = $item['id'];

                UserReport::whereIn('id', $ids)
                    ->update(['done' => $done]);
            }
        }
        return response()->json(['success' => count($ids) . ' ' . __('items successfully updated!'), 'error' => ''], 200);
    }

    /**
     * @param $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function destroy($id): JsonResponse
    {
        $model = $this->model;

        // Check authorization
        $this->authorize('delete', $model);
        try {
            $model::findOrFail($id)->delete();
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }

        return response()->json([], 200);
    }

}
