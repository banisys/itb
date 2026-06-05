<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\Helper;
use App\Models\StoreRelation;
use App\Models\Task;
use App\Models\User;
use App\Models\Vacation;
use Carbon\Carbon;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\Factory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Morilog\Jalali\Jalalian;

class CalendarController extends AdminController
{

    protected $model = 'App\Models\Calendar';
    protected $route = 'admin.calendar';

    /**
     * @param Request $request
     * @return View|array|Collection
     * @throws AuthorizationException
     */
    public function index(Request $request): View|Collection|array
    {

        $this->authorize('view', $this->model);

        if ($request->wantsJson()) {
            $monthsOfYear = ['فروردین', 'اردیبشهت', 'خرداد', 'تیر', 'مرداد', 'شهریور', 'مهر', 'آبان', 'آذر', 'دی', 'بهمن', 'اسفند'];
            $daysOfWeek = ['شنبه', 'یکشنبه', 'دوشنبه', 'سه شنبه', 'چهارشنبه', 'پنجشنبه', 'جمعه'];

            $now_g = Carbon::now();
            $now_j = Helper::toJalali($now_g->format('Y-m-d H:i:s'));
            list($now_j_date, $now_j_time) = explode(' ', $now_j);
            list($now_j_y, $now_j_m, $now_j_d) = explode('/', $now_j_date);
            $now_j_h = explode(':', $now_j_time)[0];

            $month = $request->input('month', null);
            if (!$month) {
                $month = $now_j_y . '-' . $now_j_m;
            }

            list($active_j_y, $active_j_m) = explode('-', $month);
            $active_j_m = sprintf("%02d", $active_j_m);


            // load vacations
            $vacation = Vacation::where('year', (int)$active_j_y)->where('month', (int)$active_j_m)->first();


            // load tasks
            $allTasks = $this->tasks($request, $active_j_y . '-' . $active_j_m);


            // set weeks and days of active month
            //$active_j_m = '04';
            $J = new Jalalian($active_j_y, $active_j_m, 1);
            $monthLength = $J->getMonthDays();
            $offset = $J->getDayOfWeek();
            $weeks = [];
            $days = [];
            $w = 1;
            for ($d = 1; $d <= $monthLength; $d++) {
                if ((($d - 1 + $offset) % 7) === 0 && $d > 1) {
                    $w++;
                }

                $day_id = sprintf("%02d", $d);

                $vacation_value = 0;
                if ($vacation && in_array($day_id, $vacation->vacations)) {
                    $vacation_value = 1;
                }

                $tasks = [];
                foreach ($allTasks as $i => $task) {
                    if (substr($task->dodate, 0, 10) === $active_j_y . '-' . $active_j_m . '-' . $day_id) {
                        $tasks[] = $task;
                    }
                }

                $day = [
                    'id' => $day_id,
                    'year_id' => $active_j_y,
                    'month_id' => $active_j_m,
                    'week_id' => $w,
                    'name' => $daysOfWeek[(($d - 1 + $offset) % 7)],
                    'vacation' => $vacation_value,
                    'tasks' => $tasks
                ];

                $weeks[$w - 1]['id'] = $w;
                $weeks[$w - 1]['days'][] = $day;
            }

            // set month attributes
            $month = [
                'id' => $active_j_m,
                'year_id' => $active_j_y,
                'name' => $monthsOfYear[(int)$active_j_m - 1],
                'weeks' => $weeks
            ];


            return [
                'month' => $month,
                'now' => [
                    'y' => $now_j_y,
                    'm' => $now_j_m,
                    'd' => $now_j_d,
                    'h' => $now_j_h,
                ],
            ];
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
    public function update(Request $request): JsonResponse
    {
        // Check authorization
        $this->authorize('update', $this->model);


        // Get request data
        $data = $request->only('vacations');
        $years = [];
        foreach ($data['vacations'] as $vacation) {
            list($y, $m, $d) = explode('-', $vacation);

            $y = (int)$y;
            $m = (int)$m;
            $d = (int)$d;

            $years[$y][$m][] = sprintf("%02d", $d);
        }


        foreach ($years as $year => $months) {
            foreach ($months as $month => $vacations) {
                $vacation = Vacation::where('year', $year)->where('month', $month)->first();

                if ($vacation) {
                    $vacation->vacations = $vacations;
                    $vacation->save();
                } else {
                    Vacation::create([
                        'year' => $year,
                        'month' => $month,
                        'vacations' => $vacations,
                    ]);
                }
            }
        }


        return response()->json([], 200);
    }

    /**
     * @param Request $request
     * @param $month
     * @return array|Collection
     */
    public function tasks(Request $request, $month): array|Collection
    {
        $user = Auth::user();

        if (!$user->can('_list', 'App\Models\Task')) {
            return [];
        }

        list($y, $m) = explode('-', $month);
        $m = sprintf("%02d", $m);


        $month = $y . '-' . $m;

        $start = $month . '-01 00:00:00';
        $end = $month . '-' . ((new Jalalian($y, $m, 1))->getMonthDays()) . ' 23:59:59';

        return Task::select('id', 'dodate', 'comment', 'status')
            ->with([
                'storeRelation' => function ($query) {
                    $query->select('id', 'store_id', 'store_id', 'admin_id', 'text', 'task_id');
                },
                'storeRelation.admin' => function ($query) {
                    $query->select('id', 'name');
                },
                'storeRelation.store' => function ($query) {
                    $query->select('id');
                },
                'storeRelation.store.seller' => function ($query) {
                    $query->select('id', 'user_id', 'store_name', 'alias');
                },
            ])
            ->whereBetween('dodate', [$start, $end])
            // own
            ->where(function ($query) use ($user) {
                if ($user->can('onlyown', 'App\Models\Task')) {
                    $admin_ids = User::select('id')->whereIn('role_id', [1, 11])->get()->pluck('id');
                    $admin_ids[] = $user->id;
                    $query
                        ->whereHas('storeRelation', function ($query) use ($admin_ids) {
                            $query
                                ->whereIn('admin_id', $admin_ids);
                        })
                        ->whereHas('storeRelation.store.salesExperts', function ($query) use ($user) {
                            $query
                                ->where('api_sales_expert_store.sales_expert_id', $user->id)
                                ->where('api_sales_expert_store.active', 1);
                        });
                }
            })
            ->orderby('dodate', 'asc')
            ->get();
    }

    /**
     * @param Request $request
     * @param $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function taskDone(Request $request, $id): JsonResponse
    {
        // Check authorization
        $this->authorize('update', 'App\Models\Task');

        $validatedData = $request->validate([
            'comment' => 'required',
        ]);

        $data = $request->only(['comment', 'dodate']);

        $task = Task::findOrFail($id);

        $task->update([
            'comment' => $data['comment'],
            'status' => 'd',
        ]);


        // if dodate then create a new task
        $user = Auth::user();
        if ($data['dodate'] && $user->can('create', 'App\Models\StoreRelation') && $user->can('create', 'App\Task')) {
            if ($user->cant('onlyown', 'App\Models\Crm') ||
                ($user->can('onlyown', 'App\Models\Crm') && $task->storeRelation->admin_id === $user->id)) {
                $store_id = $task->storeRelation->store_id;
                $admin_id = $user->id;

                $data['dodate'] = str_replace(['/'], ['-'], $data['dodate']) . ':00';

                $task = Task::create([
                    'dodate' => $data['dodate'],
                ]);

                StoreRelation::create([
                    'store_id' => $store_id,
                    'admin_id' => $admin_id,
                    'text' => $data['comment'],
                    'task_id' => $task->id,
                ]);
            }
        }


        return response()->json([], 200);
    }

    /**
     * @param Request $request
     * @param $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function taskPostpone(Request $request, $id): JsonResponse
    {
        // Check authorization
        $this->authorize('update', 'App\Models\Task');


        $validatedData = $request->validate([
            'time' => 'required',
        ]);

        $data = $request->only(['time']);

        $task = Task::findOrFail($id);

        $dodate_g = Helper::toGregorian($task->dodate);

        $carbon_date = new Carbon($dodate_g);
        $max_date = new Carbon($carbon_date->format('Y-m-d') . ' 23:59:59');

        $t = mb_substr($data['time'], mb_strlen($data['time']) - 1, 1);
        $v = mb_substr($data['time'], 0, mb_strlen($data['time']) - 1);
        $v = (int)$v;
        switch ($t) {
            case 'm':
                $carbon_date->addMinutes($v);
                break;
            case 'h':
                $carbon_date->addHours($v);
                break;
            default:
                return response()->json([], 500);
        }

        if ($carbon_date->greaterThanOrEqualTo($max_date)) {
            $carbon_date = $max_date;
        }

        $dodate_j = Helper::toJalali($carbon_date->format('Y-m-d H:i:s'), '-');


        $task->update([
            'dodate' => $dodate_j,
        ]);


        return response()->json([], 200);
    }

}
