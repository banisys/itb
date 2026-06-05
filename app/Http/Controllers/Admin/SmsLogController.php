<?php

namespace App\Http\Controllers\Admin;

use App\Models\Role;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\AdminController;
use App\Models\Setting;
use App\Models\SmsLog;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Class SmsLogController
 * @package App\Http\Controllers\Admin
 */
class SmsLogController extends AdminController
{

    /**
     * @param Request $request
     * @return Application|Factory|View|\Illuminate\Foundation\Application|JsonResponse
     * @throws AuthorizationException
     */
    public function index(Request $request): \Illuminate\Foundation\Application|View|Factory|JsonResponse|Application
    {
        // Check authorization
        $this->authorize('_list', SmsLog::class);

        if ($request->wantsJson()) {
            $per_page = Setting::get('back.perpage', 20);
            $q = $request->input('q', null);
            $template = $request->input('template', null);
            $role_id = $request->input('role_id', null);

            list($col, $dir) = explode('|', $request->input('sort', 'id|desc'));

            $smsLog = SmsLog::select(['id', 'user_id', 'mobile', 'template', 'tokens', 'status', 'response',
                'created_at'])
                ->with([
                    'user' => function ($query) {
                        $query->select(['id', 'role_id', 'name']);
                    },
                    'user.role' => function ($query) {
                        $query->select(['id', 'name']);
                    }
                ])

                // search
                ->when($q, function ($query) use ($q) {
                    if (stripos($q, 'id:') === 0) {
                        $query->where('id', (int)substr($q, 3));
                    } else {
                        $query
                            ->whereHas('user', function ($query) use ($q) {
                                $query
                                    ->fromOwnDb()
                                    ->where('name', 'like', '%' . $q . '%');
                            })
                            ->orWhere('mobile', 'like', '%' . $q . '%')
                            ->orWhere('tokens', 'like', '%' . $q . '%')
                            ->orWhereRaw('response like ' . str_replace(['\\'], ['\\\\\\\\'], json_encode('%' . $q . '%')));
                    }
                })

                // filter on template
                ->when($template, function ($query) use ($template) {
                    $query->where('template', $template);
                })

                // filter on role_id
                ->when($role_id, function ($query) use ($role_id) {
                    $query
                        ->whereHas('user', function ($query) use ($role_id) {
                            $query
                                ->fromOwnDb()
                                ->where('role_id', $role_id);
                        });
                })
                ->orderBy($col, $dir)
                ->paginate($per_page);


            return response()->json($smsLog, 200);
        }

        $templates = SmsLog::select('template AS value', 'template AS text')
            ->distinct('template')
            ->orderBy('template', 'asc')
            ->get();

        $roles = Role::whereIn('id', [2, 3])->select('id AS value', 'name AS text')
            ->orderBy('name', 'asc')
            ->get();

        return view('admin.sms-logs.index', [
            'user' => auth()->user(),
            'templates' => $templates,
            'roles' => $roles
        ]);
    }

    public function deleteByMonth($month)
    {
        $this->authorize('delete', 'App\Models\SmsLog');

        $smsLogDeletedNum = SmsLog::where('created_at', '<', Carbon::now()->subMonths($month))->delete();

        return response($smsLogDeletedNum);
    }
}
