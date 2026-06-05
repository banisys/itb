<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\Helper;
use App\Http\Controllers\AdminController;
use App\Lib\Traits\GetUserTrait;
use App\Models\Category;
use App\Models\ReportSetting;
use App\Models\User;
use App\Models\UserAction;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Routing\ResponseFactory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Morilog\Jalali\Jalalian;

/**
 * Class ReportController
 * @package App\Http\Controllers\Admin
 */
class ReportController extends AdminController
{
    use GetUserTrait;
    public $model = 'App\Models\Report';

    /**
     * @var array|string[]
     */
    public array $actionable_types = ['user', 'product', 'sbproduct', 'price'];

    /**
     * @param Request $request
     * @return View|JsonResponse
     * @throws AuthorizationException
     */
    public function techWorkers(Request $request): View|JsonResponse
    {
        // check authorization
        $this->authorize('tech-workers', $this->model);

        // get current user
        $user = $this->getCurrentUser();

        // this will run only on ajax requests
        if ($request->ctrl === 'ajax') {
            list($col, $dir) = explode('|', $request->input('sort', 'id|asc'));
            $q = $request->input('q', null);
            $date = $request->input('date', 't');
            $type = $request->input('type', null);

            $admin_id = (int)$request->input('admin_id', null);
            if ($user->can('onlyown', $this->model)) {
                $admin_id = $user->id;
            }

            $user_actions = UserAction::select(['id', 'user_id', 'action', 'actionable_id', 'actionable_type', 'created_at'])
                ->with([
                    'user' => function ($query) {
                        $query->select(['id', 'name', 'role_id']);
                    },
                    'user.role' => function ($query) {
                        $query->select(['id', 'is_operator']);
                    },
                    'actionable',
                ])
                ->whereIn('actionable_type',$this->actionable_types)
                // search
                ->where(function ($query) use ($q) {
                    if ($q !== null) {
                        if (stripos($q, 'id:') === 0) {
                            $query->where('id', (int)substr($q, 3));
                        }
                    }
                })

                // filter on type
                ->where(function ($query) use ($type) {
                    if ($type !== null && in_array($type, ['user.login', 'user.logout', 'product.created',
                            'product.updated', 'sbproduct.joined', 'sbproduct.unjoined', 'sbproduct.created',
                            'sbproduct.updated', 'price.bot-link-approved', 'price.bot-link-rejected',
                            'sbproduct.permanent_rejection','sbproduct.temporary_rejection'])) {
                        list($actionable_type, $action) = explode('.', $type);
                        $query
                            ->where('actionable_type', $actionable_type)
                            ->where('action', $action);
                    }
                })

                // filter on admin_id
                ->where(function ($query) use ($admin_id) {
                    if ($admin_id) {
                        $query->where('user_id', $admin_id);
                    }
                })

                // filter on date
                ->where(function ($query) use ($date) {
                    if (in_array($date, ['t', 'y', 'tw', 'lw', 'tm', 'lm'])) {
                        if ($date == 't') {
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

                ->whereHas('user.role', function ($query) {
                    $query->where('is_operator', 1);
                })
                ->orderBy($col, $dir)
                ->paginate(20);


            foreach ($user_actions as $user_action) {
                $user_action->getDayOfWeek();
            }

            // return json data
            return response()->json($user_actions, 200);
        }
        $all_admins = User::select(['id as value', 'name as text'])
            ->whereHas('role', function ($query){
                $query->where('is_operator', 1);
            })->orderBy('active', 'desc')
            ->orderBy('name', 'asc')
            ->get();
        // return html view
        return view('admin.reports.tech-workers', ['user' => $user, 'all_admins' => $all_admins]);
    }

    /**
     * @param Request $request
     * @return View|JsonResponse
     * @throws AuthorizationException
     */
    public function techWorkersChart(Request $request): View|JsonResponse
    {
        // check authorization
        $this->authorize('tech-workers-chart', $this->model);
        // get current user
        $user = $this->getCurrentUser();



        // this will run only on ajax requests
        if ($request->ctrl === 'ajax') {
            $date = $request->input('date', 't');
            $user_id = $request->input('user_id', null);
            if ($user->can('onlyown', $this->model)) {
                $user_id = $user->id;
            }
            // return json data
            $result = $this->getData($user_id,$date);
            return response()->json($result, 200);
        }

        // return html view
        return view('admin.reports.tech-workers-chart', ['user' => $user, 'all_users' => $this->getUsers('t')]);
    }

    /**
     * @param Request $request
     * @return View|JsonResponse
     * @throws AuthorizationException
     */
    public function techWorkersMyChart(Request $request): View|JsonResponse
    {
        // check authorization
        $this->authorize('onlyown', $this->model);
        // get current user
        $user = $this->getCurrentUser();

        // this will run only on ajax requests
        if ($request->ctrl === 'ajax') {
            $date = $request->input('date', 't');
            // return json data
            $result = $this->getData($user->id,$date);
            return response()->json($result, 200);
        }

        // return html view
        return view('admin.reports.tech-workers-chart', ['user' => $user, 'all_users' => [$user]]);
    }

    /**
     * @param $collection
     * @return array
     */
    private function getDataByGroup($collection): array
    {
        $result = [];
        foreach ($collection as $key => $row){
            $r = [];
            foreach ($row->groupBy('year_month') as $actionKey => $item){
                $r[$actionKey] = $item->sum('count');
            }
            $result[$key] = $r;
        }
        return $result;
    }

    /**
     * @param $user_id
     * @param $date
     * @return array
     */
    private function getData($user_id, $date): array
    {
        $key = $date ? 'day' : ['year_month'];
        $sbProductResult = $this->chartQuery('sbproduct',$date,$user_id,true);
        $productResult = $this->chartQuery('product',$date,$user_id,true);
        // get rows chart
        $sbPRowsTitle = $sbProductResult->map->only($key)->unique()->toArray();
        $pRowsTitle = $productResult->map->only($key)->unique()->toArray();

        $rowsIndex = array_values(collect(array_merge($sbPRowsTitle,$pRowsTitle))->unique()->sortBy(function ($item) use ($date){
            if ($date){
                return $item['day'];
            }else{
                return $item['year_month'];
            }
        })->toArray());

        $pRemoveDuplicateProducts = $this->chartQuery('product',$date,$user_id,true,true);
        if ($date) {
            $loopProductResult = $pRemoveDuplicateProducts->groupBy('action');
            $loopSbProductResult = $sbProductResult->groupBy('action');
        }else{
            $loopProductResult = $this->getDataByGroup($pRemoveDuplicateProducts->groupBy('action'));
            $loopSbProductResult = $this->getDataByGroup($sbProductResult->groupBy('action'));
        }

        $botColumns = [
            ['key' => 3,'value' => 'temporary_rejection','fa_value' => 'رد موقت','hex' => '#0f9d58'],
            ['key' => 4,'value' => 'permanent_rejection','fa_value' => 'رد دائم','hex' => '#ff6d00'],
            ['key' => 5,'value' => 'joined','fa_value' => 'اتصال','hex' => '#46bdc6'],
            ['key' => 6,'value' => 'created','fa_value' => 'ایجاد','hex' => '#ab30c4']
        ];
        $manColumns = [
            ['key' => 0,'value' => 'created','fa_value' => 'ساخت','hex' => '#4285f4'],
            ['key' => 1,'value' => 'updated','fa_value' => 'ویرایش','hex' => '#db4437'],
            ['key' => 2,'value' => 'pricing','fa_value' => 'اتصال','hex' => '#0f0']
        ];

        $result = [];
        $labels = [];
        $datasets = [];
        $totals = [];
        foreach ($manColumns as $manColumn) {
            $datasets[$manColumn['key']] = $this->setDatasetOptions($manColumn);

        }
        foreach ($botColumns as $botColumn) {
            $datasets[$botColumn['key']] = $this->setDatasetOptions($botColumn,true);
        }
        foreach ($rowsIndex as $j => $row){
            if ($date){
                $k = $row['day'];
                $title = jdate($k)->format('l').' - '.jdate($k)->format('Y/m/d');
            }else{
                $k = $row['year_month'];
                $title = jdate(Jalalian::fromFormat('Y-m-d', $k."-01")->toCarbon())->format('%B %Y');
            }

            $labels[] = $title;
            $result[$j]['j_date'] = $title;
            $result[$j]['date'] = $k;
            foreach ($manColumns as $manColumn){
                $manCount = 0;

                if (isset($loopProductResult[$manColumn['value']])){

                    if (!isset($totals['m_'.$manColumn['value']])) $manColumnTotal = 0;

                    foreach ($loopProductResult[$manColumn['value']] as $itemKey => $item){

                        $item = (array) $item;
                        if (!isset($totals['m_'.$manColumn['value']])) $manColumnTotal += $date ? $item['count'] : $item[0];
                        if ($date){
                            if ($item['day'] === $k){
                                $manCount = $item['count'];
                            }
                        }else{
                            if ($itemKey === $k){
                                $manCount = $item[0];
                            }
                        }
                    }
                    if (!isset($totals['m_'.$manColumn['value']])) $totals['m_'.$manColumn['value']] = $manColumnTotal;
                }
                $result[$j]['m_'.$manColumn['value']] = $manCount;

                $datasets[$manColumn['key']]['data'][] = $manCount;

            }
            foreach ($botColumns as $botColumn){
                $botCount = 0;
                if (isset($loopSbProductResult[$botColumn['value']])){
                    if (!isset($totals['b_'.$botColumn['value']])) $botColumnTotal = 0;
                    foreach ($loopSbProductResult[$botColumn['value']] as $botItemKey => $botItem){
                        if (!isset($totals['b_'.$botColumn['value']])) $botColumnTotal += $date ? $botItem['count'] : $botItem;
                        if ($date){
                            if ($botItem['day'] === $k){
                                $botCount = $botItem['count'];
                            }
                        }else{
                            if ($botItemKey === $k){
                                $botCount = $botItem;
                            }
                        }
                    }
                    if (!isset($totals['b_'.$botColumn['value']])) $totals['b_'.$botColumn['value']] = $botColumnTotal;
                }
                $result[$j]['b_'.$botColumn['value']] = $botCount;
                $datasets[$botColumn['key']]['data'][] = $botCount;
            }
        }
        foreach ($datasets as $i => $dataset){
            if (array_sum($dataset['data']) === 0){
                unset($datasets[$i]);
            }
        }
        $scoreSetting = ReportSetting::where('unit','t')
            ->whereTitle('score')
            ->where('status',1)
            ->first();
        $totalScore = 0;
        if ($scoreSetting && $scoreSetting->value){
            $scores = explode(',',$scoreSetting->value);
            foreach ($scores as $score){
                $s = explode(':',$score);
                if (isset($s[1])){
                    if (isset($totals[$s[0]])){
                        $totalScore += $s[1] * $totals[$s[0]];
                    }
                }
            }
        }
        return [
            'totalScore' => number_format($totalScore,2),
            'totals' => $totals,
            'rows' => $result,
            'labels' => array_reverse($labels),
            'datasets' => array_values($datasets)
        ];
    }

    /**
     * @param $col
     * @param bool $bot
     * @return array
     */
    private function setDatasetOptions($col, bool $bot = false): array
    {
        $rgb = Helper::hexToRgb($col['hex']);
        $val = $col['fa_value'].($bot ? " 🤖" : '');
        return [
            'borderColor' => $col['hex'],
            'color' => $col['hex'],
            'label' => $val,
            'data' => [],
            'borderWidth' => 1,
            'backgroundColor'=> 'rgba('.$rgb['r'].','.$rgb['g'].','.$rgb['b'].',0.5)',
        ];
    }

    /**
     * @param $actionable_type
     * @param $date
     * @param $user_id
     * @param bool $typeGroupBy
     * @param bool $duplicate
     * @return Collection
     */
    private function chartQuery($actionable_type, $date, $user_id,bool $typeGroupBy = false,bool $duplicate = false): Collection
    {

        $s = null;
        $e = null;
        if ($date && in_array($date, ['t', 'y', 'tw', 'lw', 'tm', 'lm'])) {
            switch ($date) {
                case 't':
                    list($s, $e) = Helper::today();
                    break;
                case 'y':
                    list($s, $e) = Helper::yesterday();
                    break;
                case 'tw':
                    list($s, $e) = Helper::thisWeek();
                    break;
                case 'lw':
                    list($s, $e) = Helper::lastWeek();
                    break;
                case 'tm':
                    list($s, $e) = Helper::thisMonth();
                    break;
                case 'lm':
                    list($s, $e) = Helper::lastMonth();
                    break;
            }
        }
        $getData = function ($selections,$groups,$order,$asc = 'asc') use ($actionable_type,$user_id,$s,$e) {
            $sql = "SELECT $selections FROM
(SELECT t10.*,t11.past_two_day_count,t12.action as `sb_action` FROM
(SELECT actionable_id,selected_date,
(SELECT action FROM wp_api_user_actions
WHERE user_id = $user_id AND
actionable_type = 'product' AND
actionable_id = t1.actionable_id AND
CAST(created_at as date) = t1.selected_date
ORDER BY action
LIMIT 1
) AS 'action' FROM
 (SELECT actionable_id,actionable_type,user_id,CAST(created_at AS DATE) AS `selected_date`
              from wp_api_user_actions
              WHERE created_at >= '2023-01-21'
    ) AS t1
WHERE t1.user_id = $user_id AND t1.actionable_type = 'product'
GROUP BY selected_date,actionable_id
) AS t10
LEFT JOIN
(
SELECT actionable_id,CASE WHEN COUNT(*) IS NULL THEN 0 ELSE COUNT(*) END AS 'past_two_day_count',CAST(created_at AS DATE) AS selected_date
FROM wp_api_user_actions
WHERE user_id = $user_id AND actionable_type = 'product'
GROUP BY CAST(created_at AS DATE),actionable_id
) AS t11 ON
t10.actionable_id = t11.actionable_id
AND t11.selected_date < t10.selected_date
AND t11.selected_date >= DATE_ADD(t10.selected_date,INTERVAL -2 DAY)

LEFT JOIN (
SELECT t13.*,t14.product_id FROM
	(SELECT actionable_id,action,CAST(created_at AS DATE) AS 'selected_date' FROM wp_api_user_actions
	where user_id = $user_id AND actionable_type = 'sbproduct' AND action = 'created'
	) AS t13
	LEFT JOIN (
	SELECT id , product_id FROM wp_api_sb_products
	) AS t14 ON t13.actionable_id = t14.id
) AS t12 ON t10.actionable_id = t12.product_id AND t10.selected_date = t12.selected_date
WHERE t11.past_two_day_count IS NULL AND t12.action IS NULL
) AS t15 GROUP BY $groups";

            $result = collect(DB::select($sql));
            foreach ($result as $r){
                $r->year_month = jdate($r->day)->format('Y-m');
            }

            if ($s){
                $result = $result->whereBetween('day',[substr($s,0,10),substr($e,0,10)]);
            }
            return $result;
        };


        if ($duplicate){
            $selections = 'COUNT(*) as `count`';
            $groups = '';
        }else{
            $selections = [DB::raw('count(*) as `count`')];
            $groups = [];
        }
        $order = 'user_id';
        if ($typeGroupBy){
            if ($duplicate){
                $selections .= ',action,';
                $groups .= 'action,';
            }else{
                $selections[] = 'action';
                $groups[] = 'action';
            }
        }
        if ($duplicate){
            $selections .= 'DATE(selected_date) day';
            $groups .= 'day';
        }else{
            $selections[] = DB::raw('DATE(created_at) day');
            $groups[] = 'day';
        }

        $asc = 'asc';

        if ($duplicate){
            return $getData($selections,$groups,$order);
        }else{
            $result = UserAction::select($selections)

                // filter on type
                ->where('actionable_type',$actionable_type)
                // filter on admin_id
                ->where(function ($query) use ($user_id) {
                    if ($user_id) {
                        $query->where('user_id', $user_id);
                    }
                })
                // filter on date
                ->where('created_at','>','2023-01-21')
                ->where(function ($query) use ($s,$e) {
                    if ($s && $e) {
                        $query->whereBetween('api_user_actions.created_at', [$s, $e]);
                    }
                })->groupBy($groups)
                ->orderBy($order,$asc)->get();
            foreach ($result as $r){
                $r->year_month = jdate($r->day)->format('Y-m');
            }
            return $result;
        }
    }

    /**
     * @param $unit
     * @return mixed
     */
    private function getUsers($unit): mixed
    {
        $set = ReportSetting::select('value')
            ->whereUnit($unit)
            ->whereTitle('custom_users')
            ->whereStatus(1)
            ->first();

        return User::select(['id as value', 'name as text'])
            ->whereHas('role', function ($query) use ($unit){
                if($unit == 't'){
                    $query->where('is_operator', 1);
                }
            })
            ->where(function ($query) use ($set){
                if ($set->value){
                    $query->whereIn('id',explode(',',$set->value));
                }else{
                    $query->where('active', 1);
                }
            })
            ->orderBy('active', 'desc')
            ->orderBy('name', 'asc')
            ->get();
    }

    /**
     * @param Request $request
     * @return View
     * @throws AuthorizationException
     */
    public function saleWorkers(Request $request): View
    {
        // check authorization
        $this->authorize('sale-workers', $this->model);
        return view('admin.reports.sale-workers', ['user' => Auth::user()]);
    }

    /**
     * @param $start
     * @param $end
     * @return null[]
     */
    public function getDate($start = null, $end = null): array
    {
        $s = null;
        $e = null;
        if($start && $end){
            $s = Jalalian::fromFormat('Y-m-d', $start)->toCarbon()->format('Y-m-d');
            $e = Jalalian::fromFormat('Y-m-d', $end)->toCarbon()->format('Y-m-d');
        }
        return ['e' => $e,'s' => $s];
    }

    /**
     * @param Request $request
     * @return Response|View|ResponseFactory
     * @throws AuthorizationException
     */
    public function salesChart(Request $request): View|Response|ResponseFactory
    {
        // check authorization
        $this->authorize('sales-chart', $this->model);

        $models = [
            'it_takhfif' => '\App\Models\ItTakhfifService',
            'banner' => '\App\Models\BannerService',
            'membership' => '\App\Models\MembershipService',
        ];
        $types = $request->input('types',[]);
        $salesExpertId = $request->input('sales_expert_id',null);
        $sellerType = $request->input('seller_type',null);
        $category = $request->input('category',null);
        foreach ($models as $modKey => $mod){
            if (!in_array($modKey,$types)){
                unset($models[$modKey]);
            }
        }
        $betweenData = function($model,$not_extended,$type = null,$date = ['s' => null, 'e' => null]) use (
            $salesExpertId,$sellerType,$category
        ){
            $table = '';
            switch ($model){
                case '\App\Models\MembershipService':
                    $table = 'api_membership_services';
                    break;
                case '\App\Models\ItTakhfifService':
                    $table = 'api_it_takhfif_services';
                    break;
                case '\App\Models\BannerService':
                    $table = 'api_banner_services';
                    break;
            }
            if ($not_extended){
                $q = $model::select("*",DB::raw("(SELECT CASE WHEN SUM(amount) > 0 THEN 1 ELSE 0 END from wp_$table as tbl1
                where tbl1.created_at >= wp_$table.end_at and tbl1.user_id = wp_$table.user_id) AS `extended`"));
            }else{
                $q = $model::select("*");
            }

            $q = $q->with(['user.bot'])
                ->where(function ($query) use ($salesExpertId){
                    if ($salesExpertId){
                        $query->where('sales_expert_id',$salesExpertId)->where('is_deduction_sales_expert',0);
                    }
                })
                ->where(function ($query) use ($sellerType){
                    if ($sellerType && $sellerType == 'physical_market'){
                        $query->whereDoesntHave('user.bot',function ($query) use ($sellerType){
                            $query->where('status','a')->where('active',1);
                        });
                    }elseif ($sellerType && $sellerType == 'net_market'){
                        $query->whereHas('user.bot',function ($query) use ($sellerType){
                            $query->where('status','a')->where('active',1);
                        });
                    }
                })
//            ->whereHas('user.prices.product', function($query) use ($category){
//                if ($category){
//                    $min_category_products_count = ReportSetting::where('title','category_products_count')->first();
//                    $ratio_category_products = ReportSetting::where('title','category_products_ratio_to_all_products_count')->first();
//                    if ($min_category_products_count || $ratio_category_products){
//                        $category_ids = array_map(function ($c) {
//                            return $c['id'];
//                        }, Category::descendantsAndSelf($category)->toArray());
//                        $query->whereIn('category_id',$category_ids);
//                    }
//                }
//            })
//            ->where(function ($query) use ($category){
//                if ($category){
//                    $min_category_products_count = ReportSetting::where('title','category_products_count')->first();
//                    $ratio_category_products = ReportSetting::where('title','category_products_ratio_to_all_products_count')->first();
//                    if ($min_category_products_count || $ratio_category_products){
//                        dd($ratio_category_products);
//                    }
//                }
//            })
                ->where('amount','>',1000)
                ->where(function ($query) use ($type){
                    if ($type){
                        $query->where('type',$type);
                    }
                });
            return $q->where(function ($query) use ($date,$not_extended) {
                if(isset($date['s']) && $date['s']){
                    if ($not_extended){
                        $query->where('end_at','>=',$date['s']);
                    }else{
                        $query->where('service_date','>=',$date['s']);
                    }
                }
                if(isset($date['e']) && $date['e']){
                    if ($not_extended){
                        $query->where('end_at','<=',$date['e']);
                    }else{
                        $query->where('service_date','<=',$date['e']);
                    }
                }
            });
        };
        $getTotals = function($date,$period = null) use ($betweenData,$models){
            $result = [];
            $result[] = [
                'key' => 'totals',
                'new' => 0,
                'total' => 0,
                'not_extended_sales' => 0
            ];
            $t_new = 0;
            $t_total = 0;
            $t_not_extended_sales = 0;
            $t_return = 0;
            foreach($models as $modelKey => $m){
                $totalSalesQuery = $betweenData($m,false,null,$date);
                $totalSalesReturnAmount = (int) $totalSalesQuery->sum('return_amount');
                $totalSalesReturnCount = (int) $totalSalesQuery->count('return_amount');
                $totalSalesAmount = (int) $totalSalesQuery->sum('amount') - $totalSalesReturnAmount;
                $totalSalesCount = (int) $totalSalesQuery->count();

                $newSalesQuery = $betweenData($m,false,'new',$date);
                $newSalesAmount = (int) $newSalesQuery->sum('amount');
                $newSalesCount = (int) $newSalesQuery->count();

                $notExtendedSalesQuery = $betweenData($m,true,null,$date)->get()
                    ->where('extended',0)
                    ->where('type','<>','new');
                $notExtendedSalesAmount = (int) $notExtendedSalesQuery->sum('amount');
                $notExtendedSalesCount = (int) $notExtendedSalesQuery->count();
                $ndr = ($totalSalesAmount + $newSalesAmount - $notExtendedSalesAmount) > 0 ?
                    (($totalSalesAmount - $notExtendedSalesAmount + $newSalesAmount) / ($totalSalesAmount ? $totalSalesAmount : 1))
                    : 0;
                $result[] = [
                    'key' => $modelKey,
                    'new' => number_format($newSalesAmount),
                    'new_count' => $newSalesCount,
                    'total' => number_format($totalSalesAmount),
                    'total_count' => $totalSalesCount,
                    'ndr' => number_format($ndr,3),
                    'return' => number_format($totalSalesReturnAmount),
                    'return_count' => $totalSalesReturnCount,
                    'not_extended_sales' => number_format($notExtendedSalesAmount),
                    'not_extended_sales_count' => $notExtendedSalesCount,
                ];
                $t_new += $newSalesAmount;
                $t_total += $totalSalesAmount;
                $t_not_extended_sales += $notExtendedSalesAmount;
                $t_return += $totalSalesReturnAmount;
            }
            $result[0]['ndr'] = $t_total - $t_not_extended_sales + $t_new > 0
                ? number_format(($t_total - $t_not_extended_sales + $t_new) / ($t_total ? $t_total : 1),3)
                : 0;
            $result[0]['new'] = number_format($t_new);
            $result[0]['total'] = number_format($t_total);
            $result[0]['not_extended_sales'] = number_format($t_not_extended_sales);
            $result[0]['return'] = number_format($t_return);
            return array_reverse($result);
        };


        if ($request->ctrl === 'ajax') {
            $year = $request->input('year');
            $period = $request->input('period','y');
            $labels = [];
            $charts = [];
            $items = [];

            $datasetsOptions = [
                ['key' => 0,'value' => 'total','fa_value' => 'کل','hex' => '#4285f4'],
                ['key' => 1,'value' => 'new','fa_value' => 'جدید','hex' => '#db4437'],
                ['key' => 2,'value' => 'not_extended_sales','fa_value' => 'تمدید نشده','hex' => '#0f0']
            ];
            if (in_array($period,['m','s'])){
                if (!$year) $year = jdate(now())->getYear();
                foreach(array_reverse($models) as $modelKey => $model){
                    $charts[$modelKey] = [];
                    foreach($datasetsOptions as $datasetOption){
                        $charts[$modelKey][$datasetOption['key']] = $this->setDatasetOptions($datasetOption);
                    }
                }
            }
            $getDateBetween = $this->getDate($year ? $year."-01-01" : null,$year ? $year."-12-30" : null);
            $now = jdate()->format('Y-m');
            if ($period == 'm'){
                $months = [
                    ['title' => 'فروردین','start_at' => $year."-01-01",'end_at' => $year."-01-31"],
                    ['title' => 'اردیبهشت','start_at' => $year."-02-01",'end_at' => $year."-02-31"],
                    ['title' => 'خرداد','start_at' => $year."-03-01",'end_at' => $year."-03-31"],
                    ['title' => 'تیر','start_at' => $year."-04-01",'end_at' => $year."-04-31"],
                    ['title' => 'مرداد','start_at' => $year."-05-01",'end_at' => $year."-05-31"],
                    ['title' => 'شهریور','start_at' => $year."-06-01",'end_at' => $year."-06-31"],
                    ['title' => 'مهر','start_at' => $year."-07-01",'end_at' => $year."-07-30"],
                    ['title' => 'آبان','start_at' => $year."-08-01",'end_at' => $year."-08-30"],
                    ['title' => 'آذر','start_at' => $year."-09-01",'end_at' => $year."-09-30"],
                    ['title' => 'دی','start_at' => $year."-10-01",'end_at' => $year."-10-30"],
                    ['title' => 'بهمن','start_at' => $year."-11-01",'end_at' => $year."-11-30"],
                    ['title' => 'اسفند','start_at' => $year."-12-01",'end_at' => $year."-12-30"],
                ];
                foreach($months as $monthKey => $month){
                    if (substr($month['start_at'],0,7) <= $now){
                        $date = $this->getDate($month['start_at'],$month['end_at']);
                        $labels[] = $month['title'];
                        $rows = $getTotals($date,$period);
                        foreach($datasetsOptions as $datasetOption){
                            foreach ($rows as $row){
                                if (isset($charts[$row['key']])){
                                    if (isset($row[$datasetOption['value']])){
                                        $charts[$row['key']][$datasetOption['key']]['data'][] = (int) $row[$datasetOption['value']];
                                    }
                                }
                            }
                        }
                        $items[] = ['month' => $month['title'],'items' => $rows];
                    }else{
                        unset($months[$monthKey]);
                    }
                }
            }elseif($period === 's'){
                $seasons = [
                    ['title' => 'بهار','start_at' => $year."-01-01",'end_at' => $year."-03-31"],
                    ['title' => 'تابستان','start_at' => $year."-04-01",'end_at' => $year."-06-31"],
                    ['title' => 'پاییز','start_at' => $year."-07-01",'end_at' => $year."-09-30"],
                    ['title' => 'زمستان','start_at' => $year."-10-01",'end_at' => $year."-12-30"]
                ];
                foreach($seasons as $seasonKey => $season){
                    if (substr($season['start_at'],0,7) <= $now) {
                        $date = $this->getDate($season['start_at'], $season['end_at']);
                        $labels[] = $season['title'];
                        $rows = $getTotals($date, $period);
                        foreach ($datasetsOptions as $datasetOption) {

                            foreach ($rows as $row) {
                                if (isset($charts[$row['key']])) {
                                    if (isset($row[$datasetOption['value']])) {
                                        $charts[$row['key']][$datasetOption['key']]['data'][] = (int)$row[$datasetOption['value']];
                                    }
                                }
                            }
                        }
                        $items[] = ['season' => $season['title'], 'items' => $getTotals($date, $period)];
                    }else{
                        unset($seasons[$seasonKey]);
                    }
                }
            }else{
                $items = $getTotals($getDateBetween,$period);
            }
            return response([
                'items' => (array) $items,
                'labels' => $labels,
                'charts' => $charts,
                'year' => $year,
                'period' => $period
            ],200);
        }
        $salesExperts = User::select('name', 'role_id','active','id')
            ->where('role_id',14)
            ->orderBy('active','desc')
            ->orderBy('id','asc')
            ->get();
        $categories = Category::select('name','id','status')->whereNull('parent_id')->get();
        return view('admin.reports.sales.chart', [
            'user' => Auth::user(),
            'salesExperts' => $salesExperts,
            'categories' => $categories
        ]);
    }

}
