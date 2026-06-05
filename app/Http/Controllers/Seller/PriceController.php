<?php

namespace App\Http\Controllers\Seller;


use App\Events\PriceEvent;
use App\Models\Guaranty;
use App\Helpers\Helper;
use App\Http\Controllers\SellerController;
use App\Http\Requests\Seller\PriceRequest;
use App\Models\Product;
use App\Models\Violation;
use Carbon\Carbon;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Setting;
use App\Models\Price;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\View\View;


/**
 * Class PriceController
 * @package App\Http\Controllers\Seller
 */
class PriceController extends SellerController
{

    protected $model = 'App\Models\Price';
    protected $route = 'seller.prices';



    public function index(Request $request)
    {
        return redirect(route('seller.index') . '/prices-list');

        // Load page component and modules
        $data = $this->loadPage();

        if ($request->wantsJson()) {
            // Set aditional data
            $user = Auth::user();
            list($col, $dir) = explode('|', $request->input('sort', 'api_prices.id|asc'));
            $q = $request->input('q', null);
            $per_page = $request->input('per_page', 20);
            $status = $request->input('status', null);
            $bot_status = $request->input('bot_status', null);
            $category_id = $request->input('category_id', null);
            $parent_category_id = $request->input('parent_category_id', null);
            $brand_id = $request->input('brand_id', null);
            $num_violations = $request->input('num_violations', null);
            $last_updated_by = $request->input('last_updated_by', null);

            $prices = Price::select('api_prices.*')
                ->where('api_prices.user_id', $user->id)
                ->leftJoin('api_products', 'api_products.id', '=', 'api_prices.product_id')
                ->with(['product.brand', 'guaranty'])
                ->where(function ($query) use ($q) {
                    if ($q !== null) {
                        if (stripos($q, 'id:') === 0) {
                            $query->where('api_prices.id', '=', (int)substr($q, 3));
                        } else {
                            $query
                                ->orWhere('api_products.name', 'like', '%' . $q . '%');
                        }
                    }
                })
                ->where(function ($query) use ($status) {
                    if ($status !== null) {
                        $query->where('api_prices.status', $status);
                    }
                })
                ->where(function ($query) use ($bot_status) {
                    if ($bot_status !== null) {
                        $query
                            ->where('api_prices.bot_status', $bot_status)
                            ->where('api_prices.bot_url', '<>', '');
                    }
                })
                ->where(function ($query) use ($parent_category_id, $category_id, $brand_id) {
                    if ($category_id !== null) {
                        $category_ids = array_map(function ($c) {
                            return $c['id'];
                        }, Category::select('id', 'parent_id', '_rgt', '_lft')->descendantsAndSelf($category_id)->toArray());

                        $query->whereIn('api_products.category_id', $category_ids);
                    } elseif ($parent_category_id !== null) {
                        $category_ids = array_map(function ($c) {
                            return $c['id'];
                        }, Category::select('id', 'parent_id', '_rgt', '_lft')->descendantsAndSelf($parent_category_id)->toArray());

                        $query->whereIn('api_products.category_id', $category_ids);
                    }
                })
                ->where(function ($query) use ($brand_id) {
                    if ($brand_id !== null) {
                        $query->where('api_products.brand_id', $brand_id);
                    }
                })
                ->where(function ($query) use ($num_violations) {
                    if ($num_violations !== null) {
                        $num_violations = (int)$num_violations;
                        if (in_array($num_violations, [0, 1, 2, 3, 4])) {
                            $query->where('num_violations', $num_violations);
                        }
                    }
                })
                ->where(function ($query) use ($last_updated_by) {
                    if ($last_updated_by !== null) {
                        $query->where('last_updated_by', $last_updated_by);
                    }
                })
                ->where('api_products.status', 'p')
                ->orderBy($col, $dir)
                ->paginate($per_page);

            return $prices;
        }

        $data['alerts'] = $this->alerts();
        $data['allbrands'] = DB::table('api_brand_category')
            ->select('api_brands.id AS value', 'api_brand_category.category_id', 'api_brands.name AS text')
            ->leftJoin('api_brands', 'api_brands.id', '=', 'api_brand_category.brand_id')
            ->orderBy('api_brands.name', 'asc')
            ->get();;
        $data['allcategories'] = Category::select('id AS value', 'name AS text')->whereNull('parent_id')->orderBy('name', 'asc')->get();
        $data['allsubcategories'] = Category::select('id AS value', 'name AS text', 'parent_id')->whereNotNull('parent_id')->get();

        $user = Auth::user();
        $data['max_prices_count'] = $user->activeMembershipService ? $user->activeMembershipService->prices_count : 0;

        $pricesQuery = function () use($user) {
            return $user->prices()->whereHas('product', function ($query) {
                $query->where('status', 'p');
            });
        };
        $data['published_prices_count'] = $pricesQuery()->where('status', 'p')->count();
        $data['unpublished_prices_count'] = $pricesQuery()->where('status', 'u')->count();
        $data['suspended_prices_count'] = $pricesQuery()->where('status', 's')->count();

        $data['prices_count'] = $data['published_prices_count'] + $data['unpublished_prices_count'] + $data['suspended_prices_count'];
        $data['analytics'] = $user->seller->id . '-' . $user->seller->store_name;

        // component_data, modules_data
        return view('seller.prices.index', $data);
    }

    /**
     * @param $id
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function publish($id): JsonResponse
    {
        $this->authorize('update', $this->model);

        $price = Price::findOrFail($id);

        // Check authorization
        $user = Auth::user();
        if ($price->user_id !== $user->id) {
            abort(404);
        }

        $now = Carbon::now();

        if ($price->status === 's') {
            if ($price->num_violations >= 3) {
                return response()->json(['message' => __('This price is suspended!')], 500);
            }

            $d = new Carbon($price->suspend_end_at);
            $r = $d->diffInDays($now) + 1;
            return response()->json(['message' => __('This price is suspended until :r days!', ['r' => $r])], 500);
        }

        $status = $price->status == 'p' ? 'u' : 'p';
        if ($price->amount == 0)
            $status = 'u';

        // check violation
        $violation = $price->violations()->orderBy('num', 'desc')->first();
        if ($status === 'p' && $violation && $violation->cause === 'fake' && $violation->amount === $price->amount) {
            return response()->json(['message' => __('The price is fake please enter a real price. otherwise bot may susspend it!')], 500);
        }

        DB::table('api_prices')
            ->where('id', $price->id)
            ->update(['status' => $status]);

        return response()->json([], 200);
    }


    /**
     * @param $id
     * @return JsonResponse
     */
    public function destroy($id): JsonResponse
    {
        $price = Price::findOrFail($id);

        // Check authorization
        $user = Auth::user();
        if ($price->user_id !== $user->id) {
            abort(404);
        }

        if ($price->status === 's' || $price->num_violations >= 2) {
            return response()->json(['message' => __('You could not delete the suspended price!')], 500);
        }

        try {
            $price::findOrFail($id)->delete();
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }

        return response()->json(['success' => __('Your price on this product successfully removed!')], 200);
    }


    /**
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function bUpdate(Request $request): JsonResponse
    {
        $this->authorize('update', $this->model);

        $now = Carbon::now();
        $date = Carbon::now();
        $date->subMinutes((integer)Setting::get('prices.period', 15));
        $items = $request->input('items');
        $user = Auth::user();
        $ids = [];

        foreach ($items as $i => &$item) {
            $item['amount'] = (int)str_replace(',', '', $item['amount']);

            if ($item['amount'] <= 0) {
                unset($items[$i]);
            } else
                $ids[] = $item['id'];
        }

        // Get all ids that could be updated
        $prices = DB::table('api_prices')
            ->select('id')
            ->whereIn('id', $ids)
            ->whereIn('status', ['p', 'u'])
            ->where('user_id', $user->id)
            ->where('updated_at', '<=', $date)
            ->get();

        $white_list = array_map(function ($p) {
            return $p->id;
        }, $prices->toArray());

        $n = 0;
        foreach ($items as $j => $item1) {
            if (in_array($item1['id'], $white_list)) {
                $values = [
                    'amount' => $item1['amount'],
                    'updated_at' => $now->format('Y-m-d H:i:s'),
                    'last_updated_by' => 'MAN'
                ];

                $price = Price::find($item1['id']);
                // check violation
                $violation = $price->violations()->orderBy('num', 'desc')->first();
                if ($violation && $violation->cause === 'fake' && $violation->amount === (integer)$values['amount']) {
                    continue;
                }

                if ($item1['amount'] >= 1000) {
                    DB::table('api_prices')->where('id', $item1['id'])->update($values);
                    event(new PriceEvent($price));
                    $n++;
                }
            }
        }
        // update seller clicks_update field
        if ($n) {
            $seller = $user->seller;
            $seller->clicks_update++;
            $seller->timestamps = false;
            $seller->save();
        }

        return response()->json(['success' => $n . ' ' . __('items successfully updated!'), 'error' => ''], 200);
    }


    /**
     * @return RedirectResponse|View
     */
    public function create(): View|RedirectResponse
    {
        //dd(Route::current()->getName());
        $user = Auth::user();

        if ($user->seller->status !== 'a') {
            return redirect()->route('seller.prices.index')->with('danger',
                'تاز مانی که پروفایل شما توسط مدیر سایت تایید نشده نمی توانید کالایی را قیمت گذاری و یا قیمت را بروزرسانی کنید.');
        }

        if (!$user->activeMembershipService) {
            return redirect()->route('seller.prices.index')->with('danger',
                __('You can not pricing any more please upgrade your membership account!'));
        }

        if ($user->prices()->count() >= $user->activeMembershipService->prices_count) {
            return redirect()->route('seller.prices.index')->with('danger',
                __('You can not pricing more than :n', ['n' => $user->activeMembershipService->prices_count]));
        }

        // Load page component and modules
        $data = $this->loadPage();


        // Set aditional data
        $data['guaranties'] = Guaranty::pluck('name', 'id');
        $data['allcategories'] = Category::select('id AS value', 'name AS text')->whereNull('parent_id')->orderBy('name', 'asc')->get();
        $data['allsubcategories'] = Category::select('id AS value', 'name AS text', 'parent_id')->whereNotNull('parent_id')->get();
        $data['allbrands'] = DB::table('api_brand_category')
            ->select('api_brands.id AS value', 'api_brand_category.category_id', 'api_brands.name AS text')
            ->leftJoin('api_brands', 'api_brands.id', '=', 'api_brand_category.brand_id')
            ->orderBy('api_brands.name', 'asc')
            ->get();
        $data['user'] = $user;

        // Alerts
        $data['alerts'] = $this->alerts();
        $data['canEditBotUrl'] = $user->bot && $user->bot->status === 'a';
        // component_data, modules_data
        return view('seller.prices.create', $data);
    }

    /**
     * @param PriceRequest $request
     * @return RedirectResponse
     * @throws AuthorizationException
     */
    public function store(PriceRequest $request): RedirectResponse
    {
        $this->authorize('create', $this->model);
        $user = Auth::user();

        // Get request data
        $data = $request->only('guaranty_id', 'guaranty_duration', 'amount', 'description',
            'bot_url', 'status', 'product_id');
        $data['amount'] = (integer)str_replace(',', '', $data['amount']);

        $product = Product::findOrFail($data['product_id']);
        if ($product->lock_pricing) {
            return redirect()->route('seller.prices.create')
                ->with('danger', 'قیمت گذاری روی این کالا محدود شده است!');
        }

        if ($user->prices->count() >= $user->activeMembershipservice->prices_count) {
            return redirect()->route('seller.prices.index')->with('danger',
                __('You can not pricing more than :n', ['n' => $user->activeMembershipservice->prices_count]));
        }

        // User can set guaranty_duration only when set guaranty_id
        if ($data['guaranty_id'] == null && $data['guaranty_duration'] != '0') {
            return redirect()->route('seller.prices.create')
                ->with('danger', __('Please select guaranty!'));
        } elseif ($data['guaranty_id'] != null && $data['guaranty_duration'] == '0') {
            return redirect()->route('seller.prices.create')
                ->with('danger', __('Please set guaranty duration!'));
        }

        if ($data['amount'] < 100) {
            return redirect()->route('seller.prices.create')
                ->with('danger', __('The amount must greather than zero!'));
        }

        $data['guaranty_duration'] = (integer)$data['guaranty_duration'];

        // Check if user prices this product before
        $temp = Price::where('user_id', $user->id)
            ->where('product_id', $data['product_id'])
            ->first();
        if ($temp) {
            return redirect()->route('seller.prices.create')->with('danger', __('This product pricing before!'));
        }

        $description = Helper::clearNumbers($data['description']);
        $msg = $description === $data['description'] ? '' : 'Numbers not saved!';
        $data['description'] = $description;

        // Create object
        $user = Auth::user();
        $data['user_id'] = $user->id;
        $data['created_by'] = $user->id;
        try {
            $price = Price::create($data);
        }catch (\Exception $e){
            return redirect()->route('seller.prices.create')->with('danger', __('This product pricing before!'));
        }

        // event
        if ($price->status === 'p') {
            event(new PriceEvent($price));
        }

        // Return view
        return $this->redirect($request, $price->id, true, $msg);
    }


    /**
     * @param $id
     * @return RedirectResponse|View
     */
    public function edit($id): RedirectResponse
    {
        $user = Auth::user();

        if ($user->seller->status !== 'a') {
            return redirect()->route('seller.prices.index')->with('danger',
                'تاز مانی که پروفایل شما توسط مدیر سایت تایید نشده نمی توانید کالایی را قیمت گذاری و یا قیمت را بروزرسانی کنید.');
        }

        if (!$user->activeMembershipService) {
            return redirect()->route('seller.prices.index')->with('danger',
                __('You can not pricing any more please upgrade your membership account!'));
        }

        // Load page component and modules
        $data = $this->loadPage();

        // Set aditional data
        // Get object
        $price = Price::findOrFail($id);


        // Check authorization
        if ($price->user_id !== $user->id) {
            abort(404);
        }


        // suspended price can not be updated
        if ($price->status === 's') {
            $now = Carbon::now();
            $d = new Carbon(Helper::toGregorian($price->suspend_end_at));
            $r = $d->diffInDays($now) + 1;
            return redirect()->route('seller.prices.index')
                ->with('danger', __('This price is suspended until :r days!', ['r' => $r]));
        }

        $guaranties = Guaranty::pluck('name', 'id');

        $data['price'] = $price;
        $data['guaranties'] = $guaranties;
        $data['product'] = $price->product;
        $data['user'] = $user;
        $data['alerts'] = $this->alerts();
        $data['canEditBotUrl'] = $user->bot && $user->bot->status === 'a';

        // component_data, modules_data
        return view('seller.prices.edit', $data);
    }


    /**
     * @param PriceRequest $request
     * @param $id
     * @return RedirectResponse
     * @throws AuthorizationException
     */
    public function update(PriceRequest $request, $id): RedirectResponse
    {
        $this->authorize('update', $this->model);

        // Get object
        $price = Price::findOrFail($id);

        // Check authorization
        $user = Auth::user();
        if ($price->user_id !== $user->id) {
            abort(404);
        }

        // suspended price can not be updated
        if ($price->status === 's') {
            $now = Carbon::now();
            $d = new Carbon(Helper::toGregorian($price->suspend_end_at));
            $r = $d->diffInDays($now) + 1;
            return redirect()->route('seller.prices.index')
                ->with('danger', __('This price is suspended until :r days!', ['r' => $r]));
        }

        $date = Carbon::now();
        $date->subMinutes((integer)Setting::get('prices.period', 15));

        // Get request data
        $data = $request->only('guaranty_id', 'guaranty_duration', 'amount', 'description',
            'bot_url', 'status');
        $data['amount'] = str_replace(',', '', $data['amount']);

        // User can set guaranty_duration only when set guaranty_id
        if ($data['guaranty_id'] == null && $data['guaranty_duration'] != '0') {
            return redirect()->route('seller.prices.edit', ['id' => $price->id])
                ->with('danger', __('Please select guaranty!'));
        } elseif ($data['guaranty_id'] != null && $data['guaranty_duration'] == '0') {
            return redirect()->route('seller.prices.edit', ['id' => $price->id])
                ->with('danger', __('Please set guaranty duration!'));
        }

        if ($data['amount'] < 100) {
            return redirect()->route('seller.prices.edit', ['price' => $price->id])
                ->with('danger', __('The amount must greather than zero!'));
        }


        // this needed later
        $updated_at = $price->updated_at;


        // Check changing with bot_url
        if (isset($data['bot_url'])) {
            if ($data['bot_url'] != $price->bot_url) {
                $data['bot_status'] = 'p';
            }
        } else {
            $data['bot_status'] = 'p';
        }

        $data['guaranty_duration'] = (integer)$data['guaranty_duration'];

        $description = Helper::clearNumbers($data['description']);
        $msg = $description == $data['description'] ? '' : 'Numbers not saved!';
        $data['description'] = $description;
        $data['last_updated_by'] = 'MAN';


        // check violation
        $violation = $price->violations()->orderBy('num', 'desc')->first();
        if ($violation && $violation->cause === 'fake' && $violation->amount === (integer)$data['amount']) {
            return redirect()->route('seller.prices.edit', ['price' => $price->id])
                ->with('danger', __('The price is fake please enter a real price. otherwise bot may susspend it!'));
        }

        // Update object
        $price->update($data);

        // For deny to conflict with "prices.period" setting.
        $updated_at = $updated_at->format('Y-m-d H:i:s');
        $date = $date->format('Y-m-d H:i:s');
        if ($date < $updated_at) {
            DB::table('api_prices')->where('id', $price->id)->update([
                'updated_at' => $updated_at,
            ]);
        } else {
            // event
            if ($price->status === 'p') {
                event(new PriceEvent($price));
            }
        }

        // Return view
        return $this->redirect($request, $price->id, false, $msg);
    }


    /**
     * @return array
     */
    protected function alerts(): array
    {
        $result = [];
        $user = Auth::user();
        $now = Carbon::now();
        if ($user->cant('update', $this->model)) {
            if (!$user->activeMembershipService) {
                $msg = __('You can not prices any products until buy a service!');
                $result[] = [
                    'text' => $msg,
                    'type' => 'danger',
                    'link' => route('seller.memberships.index'),
                    'link_title' => __('Membership services'),
                ];
            }

            if ($user->seller->status !== 'a') {
                $msg = 'تاز مانی که پروفایل شما توسط مدیر سایت تایید نشده نمی توانید کالایی را قیمت گذاری و یا قیمت را بروزرسانی کنید.';

                $result[] = [
                    'text' => $msg,
                    'type' => 'danger',
                ];
            }
        }
        return $result;
    }

    /**
     * @param Request $request
     * @param $id
     * @return JsonResponse
     */
    public function updateByAjax(Request $request, $id): JsonResponse
    {
        // Get object
        $price = Price::findOrFail($id);

        // Check authorization
        $user = Auth::user();
        if ($price->user_id !== $user->id) {
            abort(404);
        }

        if ($price->status === 's') {
            abort(404);
        }

        // Get request data
        $data = $request->only('amount', 'description', 'status');
        $data['amount'] = str_replace(',', '', $data['amount']);

        // check violation
        $violation = $price->violations()->orderBy('num', 'desc')->first();
        if ($violation && $violation->cause === 'fake' && $violation->amount === (integer)$data['amount']) {
            return response()->json(['message' => __('The price is fake please enter a real price. otherwise bot may susspend it!')], 500);
        }

        if ($data['amount'] < 100) {
            return response()->json(['message' => __('The amount must greather than zero!')], 500);
        }

        $price->update($data);

        // event
        event(new PriceEvent($price));
        $msg = __('Successfully Updated.');
        if ($price->status === 'u') {
            $msg = __('Price must published to view!');
        }
        return response()->json(['message' => $msg], 201);
    }


    /**
     * @param Request $request
     * @param $id
     * @return LengthAwarePaginator
     */
    public function violations(Request $request, $id): LengthAwarePaginator
    {
        $user_id = Auth::user()->id;

        return Violation::with(['price'])
            ->where('price_id', $id)
            ->whereHas('price', function ($query) use ($user_id) {
                $query->where('user_id', $user_id);
            })
            ->orderBy('id', 'desc')
            ->paginate(20);
    }

}
