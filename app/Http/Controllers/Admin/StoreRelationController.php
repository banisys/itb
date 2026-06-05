<?php

namespace App\Http\Controllers\Admin;

use App\Events\CrmEvent;
use App\Helpers\Helper;
use App\Http\Requests\Admin\StoreRelationRequest;
use App\Models\Setting;
use App\Models\StoreRelation;
use App\Models\Task;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Auth\Access\AuthorizationException;
use App\Http\Controllers\AdminController;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Class StoreRelationController
 * @package App\Http\Controllers\Admin
 */
class StoreRelationController extends AdminController
{

    protected $model = 'App\Models\StoreRelation';
    protected $route = 'admin.store-relations';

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
            $date = $request->input('date', 't');
            $per_page = Setting::get('back.perpage', 20);
            $admin_id = $request->input('admin_id', null);
            $user = Auth::user();

            return StoreRelation::select(['id', 'store_id', 'admin_id', 'text', 'created_at'])
                ->with([
                    'store' => function ($query) {
                        $query->select(['id']);
                    },
                    'store.seller' => function ($query) {
                        $query->select(['id', 'user_id', 'store_name', 'website']);
                    },
                    'admin' => function ($query) {
                        $query->select(['id', 'name']);
                    },
                ])
                ->where(function ($query) use ($q) {
                    if ($q !== null) {
                        if (stripos($q, 'id:') === 0) {
                            $query->where('id', (int)substr($q, 3));
                        } else {
                            $q = '%' . $q . '%';
                            $query
                                ->where('text', 'like', $q)
                                ->orWhereHas('store.seller', function ($query) use ($q) {
                                    $query
                                        ->where('store_name', 'like', $q)
                                        ->orWhere('store_name_official', 'like', $q)
                                        ->orWhere('website', 'like', $q);
                                });
                        }
                    }
                })

                // own
                ->where(function ($query) use ($user) {
                    if ($user->can('onlyown', 'App\Models\Crm')) {
                        $query->where('admin_id', $user->id);
                    }
                })

                // admin_id
                ->where(function ($query) use ($admin_id) {
                    if ($admin_id !== null) {
                        $query->where('admin_id', $admin_id);
                    }
                })

                ->where(function ($query) use ($date) {

                    if (in_array($date, ['t', 'y', 'tw', 'lw', 'tm', 'lm'])) {
                        $d = now();
                        if ($date === 't') {
                            list($s, $e) = Helper::today();
                        } elseif ($date == 'y') {
                            list($s, $e) = Helper::yesterday();
                        } elseif ($date == 'tw') {
                            list($s, $e) = Helper::thisWeek();
                        } elseif ($date == 'lw') {
                            list($s, $e) = Helper::lastWeek();
                        } elseif ($date == 'tm') {
                            list($s, $e) = Helper::thisMonth();
                        } elseif ($date == 'lm') {
                            list($s, $e) = Helper::lastMonth();
                        }
                        $query->whereBetween('created_at', [$s, $e]);
                    }
                })
                ->orderBy($col, $dir)
                ->paginate($per_page);
        }

        $allSalesExperts = User::select('id AS value', 'name AS text')
            ->whereHas('role', function ($query) {
                $query->where('is_sales_expert', 1);
            })
            ->orderBy('active', 'desc')
            ->orderBy('name', 'asc')
            ->get();

        return view($this->route . '.index',
            [
                'user' => Auth::user(),
                'allSalesExperts' => $allSalesExperts,
            ]);
    }

    /**
     * @param StoreRelationRequest $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function store(StoreRelationRequest $request)
    {
        // Check authorization
        $this->authorize('create', $this->model);

        // Get request data
        $data = $request->only('store_id', 'text', 'relation_tags', 'dodate');


        // onlyown check
        $user = Auth::user();
        $onlyOwn = $user->can('onlyown', 'App\Models\Crm');
        $seller_user = User::findOrFail($data['store_id']);
        if ($onlyOwn) {
            if (!$seller_user->sales_expert || $seller_user->sales_expert->id !== $user->id) {
                abort(404);
            }
        }

        $user = Auth::user();
        $data['admin_id'] = $user->id;

        // if dodate then create task
        if ($data['dodate']) {
            if ($user->can('create', 'App\Models\Task') && $user->can('update', 'App\Models\Task')) {
                $dodate = $data['dodate'];

                $dodate_j = Helper::toGregorian($dodate);
                $now = Carbon::now();
                if ($dodate_j <= $now->format('Y-m-d H:i:s')) {
                    return response()->json(['message' => __('Dodate must be greather than now!')], 500);
                }
                if ($dodate === '0000-00-00 00:00:00') {
                    return response()->json(['message' => __('Invalid Dodate!')], 500);
                }

                $dodate = str_replace('/', '-', $dodate) . ':00';

                $task = Task::create([
                    'dodate' => $dodate
                ]);

                $data['task_id'] = $task->id;
            }
        }
        unset($data['dodate']);


        // Create object
        $storeRelation = StoreRelation::create($data);


        $storeRelation->tags()->sync($data['relation_tags']);


        // event
        $seller = $seller_user->seller;
        event(new CrmEvent($seller->user));

        return response()->json(['message' => __('Successfully created.')], 200);
    }


    /**
     * @param StoreRelationRequest $request
     * @param $id
     * @return JsonResponse
     */
    public function update(StoreRelationRequest $request, $id): JsonResponse
    {
        $user = Auth::user();
        $now = Carbon::now();
        $now->subSeconds(300);

        // Get object
        $storeRelation = StoreRelation::findOrFail($id);

        // Check authorization
        if ($user->cant('update', $this->model)) {
            if ($storeRelation->updated_at < $now->format('Y-m-d H:i:s')) {
                return response()->json(['message' => __('Can not save!')], 403);
            }
        }

        // Get request data
        $data = $request->only('store_id', 'text', 'relation_tags', 'dodate');

        // onlyown check
        $onlyOwn = $user->can('onlyown', 'App\Models\Crm');
        $seller_user = User::findOrFail($data['store_id']);
        if ($onlyOwn) {
            if (!$seller_user->sales_expert || $seller_user->sales_expert->id !== $user->id) {
                abort(404);
            }
        }

        if ($storeRelation->admin_id !== $user->id) {
            return response()->json(['message' => __('Can not save!')], 403);
        }

        // if dodate then create or update task
        if ($data['dodate']) {
            if ($user->can('create', 'App\Models\Task') && $user->can('update', 'App\Models\Task')) {
                $dodate = $data['dodate'];
                $dodate_g = Helper::toGregorian($dodate);
                $now = now();
                $now_g = $now->format('Y-m-d H:i:s');

                if ($dodate_g <= $now_g) {
                    return response()->json(['message' => __('Dodate must be greather than now!')], 500);
                }

                if ($dodate === '0000-00-00 00:00:00') {
                    return response()->json(['message' => __('Invalid Dodate!')], 500);
                }

                $dodate = str_replace('/', '-', $dodate) . ':00';

                if ($storeRelation->task) {
                    $status = $storeRelation->task->status === 'p' ? 'c' : $storeRelation->task->status;

                    $storeRelation->task->update([
                        'dodate' => $dodate,
                        'status' => $status,
                    ]);
                } else {
                    $task = Task::create([
                        'dodate' => $dodate
                    ]);

                    $data['task_id'] = $task->id;
                }
            }
        }
        unset($data['dodate']);

        // Update object
        $storeRelation->update($data);

        $storeRelation->tags()->sync($data['relation_tags']);

        // event
        $seller = $seller_user->seller;
        event(new CrmEvent($seller->user));


        // redirect
        return response()->json(['message' => __('Successfully updated.')], 201);
    }


    /**
     * @param $id
     * @return JsonResponse
     */
    public function destroy($id): JsonResponse
    {
        $user = Auth::user();
        $now = Carbon::now();
        $now->subSeconds(300);

        // Get object
        $storeRelation = StoreRelation::findOrFail($id);

        // Check authorization
        if ($user->cant('delete', $this->model)) {
            if ($storeRelation->updated_at < $now->format('Y-m-d H:i:s')) {
                return response()->json(['message' => __('Can not delete!')], 403);
            }
        }


        try {
            $seller = $storeRelation->store->seller;

            if ($storeRelation->admin_id !== $user->id) {
                return response()->json(['message' => __('Can not delete!')], 403);
            }

            $storeRelation->delete();
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }


        // event
        event(new CrmEvent($seller->user));

        return response()->json(['message' => __('Successfully deleted.')], 200);
    }

}
