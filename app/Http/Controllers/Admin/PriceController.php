<?php

namespace App\Http\Controllers\Admin;

use App\Models\Category;
use App\Events\PriceEvent;
use App\Models\Guaranty;
use App\Http\Controllers\DestroyableTrait;
use App\Http\Requests\Admin\PriceRequest;
use App\Lib\CrawlerSinglePrice;
use App\Models\Seller;
use App\Models\Violation;
use Carbon\Carbon;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Http\Request;
use App\Http\Controllers\AdminController;
use App\Models\Price;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Class PriceController
 * @package App\Http\Controllers\Admin
 */
class PriceController extends AdminController
{

    use DestroyableTrait;

    protected $model = 'App\Models\Price';
    protected $route = 'admin.prices';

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
            list($col, $dir) = explode('|', $request->input('sort', 'id|asc'));
            $q = $request->input('q', null);
            $product_id = $request->input('product_id', null);
            $user_id = $request->input('user_id', null);
            $guaranty_id = $request->input('guaranty_id', null);
            $status = $request->input('status', null);
            $bot_status = $request->input('bot_status', null);
            $seller_bot_status = $request->input('seller_bot_status', null);
            $seller_bot_active = $request->input('seller_bot_active', null);
            $last_updated_by = $request->input('last_updated_by', null);
            $category_id = $request->input('category_id', null);
            $parent_category_id = $request->input('parent_category_id', null);
            $brand_id = $request->input('brand_id', null);

            $per_page = Setting::get('back.perpage', 20);

            //dd(User::has('bot')->get()->toArray());
            return Price::with([
                'product' => function ($query) {
                    $query->select('id', 'name', 'brand_id', 'category_id', 'updated_at');
                },
                'user' => function ($query) {
                    $query->select('id');
                },
                'user.seller' => function ($query) {
                    $query->select('id', 'user_id', 'store_name', 'website', 'alias');
                },
                'user.bot' => function ($query) {
                    $query->select('id', 'user_id', 'active', 'status');
                },
                'logs' => function($query){
                    $query->select('id', 'error_code', 'error_message','price_id','created_at');
                }
            ])
                ->where(function ($query) use ($q) {
                    if ($q !== null) {
                        $search = false;

                        if (stripos($q, 'id:') === 0) {
                            // example: id:23
                            $query->where('id', (int)substr($q, 3));

                            $search = true;
                        } elseif (stripos($q, 'seller:') === 0) {
                            // example: seller:!23,29,30        means: exclude seller ids
                            // example: seller:=23,29,30              means: include seller ids
                            $o = explode(':', $q);
                            if (isset($o[1])) {
                                $v = substr($o[1], 1);
                                $o = substr($o[1], 0, 1);
                                $v = explode(',', $v);

                                switch ($o) {
                                    case '!':
                                        $search = true;
                                        $query->whereHas('user.seller', function ($query) use ($v) {
                                            $query->whereNotIn('id', $v);
                                        });
                                        break;
                                    case '=':
                                        $query->whereHas('user.seller', function ($query) use ($v) {
                                            $query->whereIn('id', $v);
                                        });
                                        $search = true;
                                        break;
                                }
                            }
                        }

                        if ($search === false) {
                            // search strings
                            $query->orWhere('bot_url', 'like', '%' . $q . '%');
                        }
                    }
                })
                ->where(function ($query) use ($product_id) {
                    if ($product_id !== null) {
                        $query->where('product_id', $product_id);
                    }
                })
                ->where(function ($query) use ($user_id) {
                    if ($user_id !== null) {
                        $query->where('user_id', $user_id);
                    }
                })
                ->where(function ($query) use ($guaranty_id) {
                    if ($guaranty_id !== null) {
                        $query->where('guaranty_id', $guaranty_id);
                    }
                })
                ->where(function ($query) use ($status) {
                    if ($status !== null) {
                        $query->where('status', $status);
                    }
                })
                ->where(function ($query) use ($last_updated_by) {
                    if ($last_updated_by !== null) {
                        $query->where('last_updated_by', $last_updated_by);
                    }
                })
                // filter on bot_status
                ->where(function ($query) use ($bot_status) {
                    if ($bot_status !== null) {
                        $query
                            ->whereHas('user.bot')
                            ->where('bot_url', '<>', '')
                            ->whereNotNull('bot_url')
                            ->where('bot_status', $bot_status);
                    }
                })
                ->where(function ($query) use ($seller_bot_status, $seller_bot_active) {
                    if ($seller_bot_status !== null || $seller_bot_active !== null) {
                        $user_ids = array_map(function ($s) {
                            return $s->user_id;
                        },
                            DB::table('api_bots')
                                ->select('user_id')
                                ->where(function ($query) use ($seller_bot_status) {
                                    if ($seller_bot_status !== null) {
                                        $query->where('status', $seller_bot_status);
                                    }
                                })
                                ->where(function ($query) use ($seller_bot_active) {
                                    if ($seller_bot_active !== null) {
                                        $query->where('active', $seller_bot_active);
                                    }
                                })
                                ->get()
                                ->toArray());

                        $query->whereIn('user_id', $user_ids);
                    }
                })
                ->where(function ($query) use ($parent_category_id) {
                    if ($parent_category_id !== null) {
                        $query->whereHas('product.category', function ($query) use ($parent_category_id) {
                            $query->where('parent_id', $parent_category_id);
                        });
                    }
                })
                ->where(function ($query) use ($category_id) {
                    if ($category_id !== null) {
                        $query->whereHas('product', function ($query) use ($category_id) {
                            $query->where('category_id', $category_id);
                        });
                    }
                })
                ->where(function ($query) use ($brand_id) {
                    if ($brand_id !== null) {
                        $query->whereHas('product', function ($query) use ($brand_id) {
                            $query->where('brand_id', $brand_id);
                        });
                    }
                })
                ->orderBy($col, $dir)
                ->paginate($per_page);
        }

        $allBrands = DB::table('api_brand_category')
            ->select('api_brands.id AS value', 'api_brand_category.category_id', 'api_brands.name AS text')
            ->leftJoin('api_brands', 'api_brands.id', '=', 'api_brand_category.brand_id')
            ->orderBy('api_brands.name', 'asc')
            //->groupBy('api_brands.id')
            ->get();
        $allCategories = Category::select('id AS value', 'name AS text')->whereNull('parent_id')->orderBy('name', 'asc')->get();
        $allSubcategories = Category::select('id AS value', 'name AS text', 'parent_id')->whereNotNull('parent_id')->get();


        return view($this->route . '.index',
            [
                'user' => Auth::user(),
                'allBrands' => $allBrands,
                'allCategories' => $allCategories,
                'allSubcategories' => $allSubcategories,
            ]);
    }

    /**
     * @param null $item
     * @return array
     */
    protected function loadMergeData($item = null): array
    {
        // Get all guaranties
        $allguaranties = Guaranty::Select('id', 'name')
            ->orderBy('name', 'asc')
            ->get();


        $product = null;
        if ($item) {
            $product = $item->product;
        }


        return [
            'product' => $product,
            'allguaranties' => $allguaranties,
            'user' => Auth::user(),
        ];
    }


    /**
     * @param $id
     * @return JsonResponse|void
     * @throws AuthorizationException
     */
    public function updateByBot($id)
    {
        $this->authorize('update-by-bot', $this->model);

        $price = Price::where('id', $id)->first();

        // check membership_service
        if ($price && $price->user && $price->user->activeMembershipService) {
            if ($price->user->bot && $price->user->bot->active === 1) {
                if ($price->user->bot->status === 'a') {
                    if ($price->bot_url && $price->bot_status === 'a') {

                        $price->processing = true;
                        $price->timestamps = false;
                        $price->save();
                        $sbbot = $price->user?->sbbot;
                        $crawlerPrice = new CrawlerSinglePrice([$price->id],$sbbot);
                        $ret = $crawlerPrice->run(null,true);

                        $price = Price::where('id', $id)->with(['logs' => function($query){
                            $query->select('error_code','error_message');
                        }])->first();
                        $result = [
                            'amount' => $price->amount,
                            'last_update' => $price->last_update,
                            'last_updated_by' => $price->last_updated_by,
                            'status' => $price->status,
                            'attempts' => $price->attempts,
                            'bot_status' => $price->bot_status,
                            'reject_bot_comment' => $price->reject_bot_comment,
                            'processing' => $price->processing,
                            'logs' => $price->logs
                        ];
                        if ($ret['errors']){
                            $string = "مشکلی در بروزرسانی وجود دارد!";
                            foreach ($ret['errors'] as $error ){
                                $string .= "\n".$error;
                            }
                            return response()->json(['price' => $result, 'message' => $string,'status' => false], 200);
                        }else if($ret['return']){
                            return response()->json(['price' => $result, 'message' => 'با موفقیت بروزرسانی شد.','status' => true], 200);
                        }
                    } else {
                        return response()->json(['message' => 'لینک ربات وجود ندارد و یا تایید نشده است!'], 500);
                    }
                } else {
                    return response()->json(['message' => 'ربات تایید نشده است!'], 500);
                }
            } else {
                return response()->json(['message' => 'ربات ندارد و یا در وضعیت عملیاتی نیست!'], 500);
            }
        } else {
            return response()->json(['message' => 'سرویس ندارد و یا اکسپایر شده است!'], 500);
        }


    }


    /**
     * @param $id
     * @return View
     * @throws AuthorizationException
     */
    public function edit($id): View
    {
        list($data, $mergeData) = parent::edit1($id);

        return view($this->route . '.edit', $data, $mergeData);
    }

    /**
     * @param PriceRequest $request
     * @param $id
     * @return RedirectResponse
     * @throws AuthorizationException
     */
    public function update(PriceRequest $request, $id): RedirectResponse
    {
        // Check authorization
        $this->authorize('update', $this->model);


        // Get object
        $price = Price::findOrFail($id);

        // Get request data
        $data = $request->only('guaranty_id', 'guaranty_duration', 'amount', 'description',
            'bot_url', 'status', 'bot_status');
        $user = Auth::user();
        if ($user->cant('status', $this->model)) {
            unset($data['status']);
        }
        if ($user->cant('status-bot', $this->model)) {
            unset($data['bot_status']);
        }

        $data['amount'] = str_replace(',', '', $data['amount']);

        $data['guaranty_duration'] = (integer)$data['guaranty_duration'];
        //$updated_at = $price->updated_at;


        if ($data['amount'] == 0 && $data['status'] == 'p') {
            $data['status'] = 'u';
        }


        // Update object
        $price->timestamps = false;
        $price->update($data);


        // Return view
        return $this->redirect($request, $price->id);
    }

    /**
     * @param $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function approveBot($id): JsonResponse
    {
        $price = Price::findOrFail($id);

        // Check authorization
        $this->authorize('status-bot', $this->model);

        if (in_array($price->bot_status, ['a', 'p', 'r'])) {
            $price->timestamps = false;
            $price->reject_bot_comment = null;
            switch ($price->bot_status) {
                case 'a':
                case 'r':
                    $price->bot_status = 'p';
                    break;
                case 'p':
                    $price->bot_status = 'a';
                    break;
            }

            $price->save();

            if ($price->bot_status === 'a') {
                event(new PriceEvent($price, 'bot-link-approved'));
            }

            return response()->json(['message' => 'با موفقیت بروز رسانی شد.'], 200);
        }

        return response()->json(['message' => 'بروزرسانی نشد!'], 500);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function bApproveBotLink(Request $request): JsonResponse
    {
        // Check authorization
        $this->authorize('status-bot', $this->model);

        // Get ids
        $ids = $request->input('ids', []);

        $prices = Price::whereIn('id', $ids)
            ->where('bot_status', '<>', 'a')
            ->get();

        foreach ($prices as $price) {
            $price->bot_status = 'a';
            $price->timestamps = false;
            $price->reject_bot_comment = null;
            $price->save();

            event(new PriceEvent($price, 'bot-link-approved'));
        }

        return response()->json(['message' => __('Successfully Approved.')], 201);
    }

    /**
     * @param $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function publish($id): JsonResponse
    {
        $this->authorize('status', $this->model);

        $price = Price::findOrFail($id);

        if ($price->status === 's') {
            if ($price->num_violations >= 3) {
                return response()->json(['message' => __('This price is suspended!')], 500);
            }

            $d = new Carbon($price->suspend_end_at);
            $r = $d->diffInDays(Carbon::now()) + 1;
            return response()->json(['message' => __('This price is suspended until :r days!', ['r' => $r])], 500);
        }

        $status = $price->status == 'p' ? 'u' : 'p';

        if ($price->amount == 0)
            $status = 'u';

        DB::table('api_prices')
            ->where('id', $price->id)
            ->update(['status' => $status]);

        return response()->json([], 200);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function bPublish(Request $request): JsonResponse
    {
        // Check authorization
        $this->authorize('status', $this->model);

        // Get ids
        $ids = $request->input('ids', []);

        Price::whereIn('id', $ids)
            ->where('status', 'u')
            ->update([
                'status' => 'p',
                'updated_at' => DB::raw('updated_at'),
            ]);

        return response()->json([], 201);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function bUnpublish(Request $request): JsonResponse
    {
        // Check authorization
        $this->authorize('status', $this->model);

        // Get ids
        $ids = $request->input('ids', []);

        Price::whereIn('id', $ids)
            ->where('status', 'p')
            ->update([
                'status' => 'u',
                'updated_at' => DB::raw('updated_at'),
            ]);

        return response()->json([], 201);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function bRejectBotLink(Request $request): JsonResponse
    {
        // Check authorization
        $this->authorize('status-bot', $this->model);

        // Get ids
        $ids = $request->input('ids', []);
        $reject_bot_comment = $request->input('reject_bot_comment', null);

        $prices = Price::whereIn('id', $ids)
            ->where('bot_status', '<>', 'r')
            ->get();

        foreach ($prices as $price) {
            $price->bot_status = 'r';
            $price->reject_bot_comment = $reject_bot_comment;
            $price->last_updated_by = 'MAN';
            $price->timestamps = false;
            $price->save();

            event(new PriceEvent($price, 'bot-link-rejected'));
        }

        return response()->json(['message' => __('Successfully Rejected')], 201);
    }

    /**
     * @param $id
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function suspendWithNotify($id, Request $request): JsonResponse
    {
        // check authorization
        $this->authorize('status', $this->model);
        $this->authorize('create', 'App\Models\Violation');


        $price = Price::findOrFail($id);
        $cause = $request->input('cause', null);

        if (!$cause) {
            return response()->json(['success' => '', 'error' => __('Please select cause from list!')], 500);
        }

        if ($price->num_violations > 3) {
            return response()->json(['success' => '', 'error' => __('Can not suspend price greather than 3 times!')], 500);
        }

        if ($price->status !== 'p') {
            return response()->json(['success' => '', 'error' => __('Can not suspend noview price!')], 500);
        }


        $num = $price->num_violations + 1;


        // update price
        $suspend_end_at = Carbon::now();

        $x = (int)Setting::get('prices.violation.x');
        $y = (int)Setting::get('prices.violation.y');
        $z = (int)Setting::get('prices.violation.z');
        switch ($num) {
            case 1:
                if ($x) {
                    $suspend_end_at->addDays($x);
                }

                break;
            case 2:
                if ($y) {
                    $suspend_end_at->addDays($y);
                }

                break;
            case 3:
                if ($z) {
                    $suspend_end_at->addDays($z);
                }

                break;
            default:
                $suspend_end_at = null;
        }

        $price->num_violations++;
        $price->status = 's';
        $price->suspend_end_at = $suspend_end_at;
        $price->timestamps = false;
        $price->save();


        $violation = new Violation([
            'notify' => 0,
            'amount' => $price->amount,
            'num' => $num,
            'suspend_end_at' => $suspend_end_at,
            'cause' => $cause,
        ]);


        // create violation
        $price->violations()->save($violation);


        // update seller negative_score
        $seller = Seller::where('user_id', $price->user_id)->first();

        $seller->negative_score = $seller->negative_score + $price->num_violations;
        $seller->save();


        // event
        event(new PriceEvent($price, 'suspend'));


        return response()->json(['success' => __('Successfully suspended!'), 'error' => ''], 200);
    }

    /**
     * @param Request $request
     * @param $id
     * @return LengthAwarePaginator
     * @throws AuthorizationException
     */
    public function violations(Request $request, $id): LengthAwarePaginator
    {
        // Check authorization
        $this->authorize('_list', 'App\Models\Violation');

        list($col, $dir) = explode('|', $request->input('sort', 'id|asc'));
        $per_page = Setting::get('back.perpage', 20);


        return Violation::with(['price'])
            ->where('price_id', $id)
            ->orderBy($col, $dir)
            ->paginate($per_page);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function bUpdate(Request $request): JsonResponse
    {
        // Check authorization
        $this->authorize('update', $this->model);

        $items = $request->input('items', null);


        if ($items) {
            $n = 0;
            foreach ($items as $i => $item) {
                $price = Price::find($item['id']);

                if ($price) {
                    $n++;
                    $price->amount = $item['amount'];
                    $price->timestamps = false;
                    $price->save();
                }
            }
        }

        return response()->json(['success' => $n . ' ' . __('items successfully updated!')], 200);
    }
}
