<?php

namespace App\Http\Controllers\Api\V1\SellerPanel;

use App\Events\PriceEvent;
use App\Jobs\ProcessPricesCrawl;
use App\Lib\CrawlerSinglePrice;
use App\Models\Guaranty;
use App\Helpers\Helper;
use App\Http\Controllers\SellerController;
use App\Lib\Traits\SearchTrait;
use App\Models\Product;
use App\Rules\XSS;
use App\Models\SbProduct;
use App\Models\Violation;
use Carbon\Carbon;
use Elastic\Elasticsearch\Client;
use Elastic\Elasticsearch\Exception\ClientResponseException;
use Elastic\Elasticsearch\Exception\ServerResponseException;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\Routing\ResponseFactory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Setting;
use App\Models\Price;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;


/**
 * Class PriceController
 * @package App\Http\Controllers\Seller
 */
class PriceController extends SellerController
{

    use SearchTrait;

    protected $model = 'App\Models\Price';
    protected $route = 'seller.prices';

    private function create()
    {
        $user = Auth::user();
        if ($user->seller->status !== 'a') {
            return response(['message' => 'تا زمانی که پروفایل شما توسط مدیر سایت تایید نشده نمی توانید کالایی را قیمت گذاری و یا قیمت را بروزرسانی کنید.', 'type' => 'danger'], 200);
        }
        if (!$user->activeMembershipService) {
            return response(['message' => 'You can not pricing any more please upgrade your membership account!', 'type' => 'danger'], 200);
        }
        if ($user->prices()->count() >= $user->activeMembershipService->prices_count) {
            return response(['message' => ' نمی توانید قیمت گذاری بیشتر از :n', ['n' => $user->activeMembershipService->prices_count], 'type' => 'danger'], 200);
        }
        // Load page component and modules
        //$data = $this->loadPage();
        // Set aditional data
        $data['guaranties'] = Guaranty::pluck('name', 'id');
        $data['user'] = $user;
        // Alerts
        $data['alerts'] = $this->alerts();
        $data['canEditBotUrl'] = $user->bot && $user->bot->status === 'a';
        return response($data);
    }

    /**
     * @return array
     */
    protected function alerts(): array
    {

        $result = [];
        $user = Auth::user();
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
                $msg = 'تا زمانی که پروفایل شما توسط مدیر سایت تایید نشده نمی توانید کالایی را قیمت گذاری و یا قیمت را بروزرسانی کنید.';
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
            return response()->json(['message' => __('The price is fake please enter a real price. otherwise bot may suspend it!')], 500);
        }
        if ($data['amount'] < 100) {
            return response()->json(['message' => __('مقدار باید بیشتر از صفر باشد!')], 500);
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

    /**
     * @param $id
     * @return Application
     */
    public function edit($id): Application
    {
        $user = Auth::user();
        if ($user->seller->status !== 'a') {
            return response(['message' => 'تا زمانی که پروفایل شما توسط مدیر سایت تایید نشده نمی توانید کالایی را قیمت گذاری و یا قیمتی را بروزرسانی کنید.', 'type' => 'danger'], 200);
        }
        if (!$user->activeMembershipService) {
            return response(['message' => 'نمی توانید قیمت گذاری کنید، لطفا حساب عضویت خود را ارتقا دهید!', 'type' => 'danger'], 200);
        }
        $data = $this->loadPage();
        $price = Price::findOrFail($id);
        if ($price->user_id !== $user->id) {
            return response(['message' => 'درخواست نامعتبر!', 'type' => 'danger'], 200);
        }
        if ($price->status === 's') {
            $now = Carbon::now();
            $d = new Carbon(Helper::toGregorian($price->suspend_end_at));
            $r = $d->diffInDays($now) + 1;
            return response(['message' => 'این قیمت تا ' . $r . ' روز تعلیق است', 'type' => 'danger'], 200);
        }
        $guaranties = Guaranty::pluck('name', 'id');
        $data['price'] = $price;
        $data['guaranties'] = $guaranties;
        $data['product'] = $price->product;
        $data['user'] = $user;
        $data['alerts'] = $this->alerts();
        $data['canEditBotUrl'] = $user->bot && $user->bot->status === 'a';
        return response($data, 200);
    }

    /*********************new*********************/

    public function index()
    {
        $pricing_infos =
            [
                Lang::get('Minimum period between your prices list updating is :n minutes.', [
                    'n' => intval(Setting::get('prices.period', 180))
                ]),
                Lang::get('Unpublished or susspended prices does not updates.'),
                Lang::get('Prices less than 1000 rial does not save.')
            ];
        $data['pricing_infos'] = $pricing_infos;
        $data['alerts'] = $this->alerts();
        $user = Auth::user();
        $data['max_prices_count'] = $user->activeMembershipService ? $user->activeMembershipService->prices_count : 0;
        $pricesQuery = function () use ($user) {
            return $user->prices()->whereHas('product', function ($query) {
                $query->where('status', 'p');
            });
        };
        $data['published_prices_count'] = $pricesQuery()->where('status', 'p')->count();
        $data['unpublished_prices_count'] = $pricesQuery()->where('status', 'u')->count();
        $data['suspended_prices_count'] = $pricesQuery()->where('status', 's')->count();
        $data['prices_count'] = $data['published_prices_count'] + $data['unpublished_prices_count'] + $data['suspended_prices_count'];
        $data['analytics'] = $user->seller ? $user->seller->id . '-' . $user->seller->store_name : '';
        $status = 'approved';
        $user = Auth::user();
        if ($user->cant('update', $this->model)) {
            if (!$user->activeMembershipService) {
                $status = 'withoutService';
            }
            if ($user->seller->status !== 'a') {
                $status = 'notApproved';
            }
        }
        $data['status'] = $status;
        $data['guaranties'] = Guaranty::select('name AS text', 'id AS value')->get()->toArray();
        $data['canEditBotUrl'] = $user->bot && $user->bot->status === 'a';
        return response($data);
    }


    /**
     * @param Request $request
     * @return JsonResponse
     * @throws AuthorizationException
     */
    public function uSPrices(Request $request): JsonResponse
    {
        $this->authorize('update', $this->model);
        $now = Carbon::now();
        $date = Carbon::now();
        //$limitation = 1;
        $limitation = intval(Setting::get('prices.period', 180));
       //dd($limitation);
        $date->subMinutes($limitation);
        $items = $request->input('items');
        $user = Auth::user();
        $n = 0;
        $e = 0;
        $w = 0;
        unset($item);
        foreach ($items as $item) {
            $values = [
                'amount' => $item['amount'],
                'updated_at' => $now->format('Y-m-d H:i:s'),
                'last_updated_by' => 'MAN'
            ];
            $price = Price::find($item['id']);
            $product = $price->product;
            //$violation = $price->violations()->orderBy('num', 'desc')->first();
            if ($price->status === 's') {
                continue;
            }
            /***************************/
            $min_allowed_amount = 1000;
            $max_allowed_amount = 1000000000000;
            if ($product->category && $product->category->min_amount && $product->category->max_amount) {
                $min_allowed_amount = $product->category->min_amount;
                $max_allowed_amount = $product->category->max_amount;
            }
            if ($item['amount'] > $min_allowed_amount && $item['amount'] < $max_allowed_amount) {
                $updated_at = $price->updated_at;
                $strUpdated_at = $updated_at->format('Y-m-d H:i:s');
                $strDate = $date->format('Y-m-d H:i:s');
                if ($strDate > $strUpdated_at) {
                    $n++;
                    DB::table('api_prices')->where('id', $item['id'])->update($values);
                    if ($price->status === 'p') {
                        event(new PriceEvent($price));
                    }
                } else {
                    $e++;
                }
            } else {
                $w++;
            }
        }
        if ($n) {
            $seller = $user->seller;
            $seller->clicks_update++;
            $seller->timestamps = false;
            $seller->save();
        }
        /***********msg**********/
        if ($e) {
            $error = 'بروزرسانی ' . $e . ' آیتم به دلیل محدودیت زمانی ' . $limitation . ' دقیقه ای انجام نشد! ';
        } else {
            $error = null;
        }
        if ($n) {
            $success = 'اطلاعات ' . $n . ' ' . __('items successfully updated!');
        } else {
            $success = null;
        }
        if ($w) {
            $warning = 'مقدار قیمت ' . $w . ' آیتم به دلیل غیر واقعی بودن آپدیت نشد!';
        } else {
            $warning = null;
        }
        $messages =
            [
                'success' => $success,
                'error' => $error,
                'warning' => $warning,
            ];
        /***********msg**********/
        return response()->json($messages);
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
        $user = Auth::user();
        if ($price->user_id !== $user->id) {
            abort(404);
        }
        $now = Carbon::now();
        if ($price->status === 's') {
            if ($price->num_violations >= 3) {
                return response()->json(['message' => __('This price is suspended!')], 403);
            }
            $d = new Carbon(Helper::toGregorian($price->suspend_end_at));
            $r = $d->diffInDays($now) + 1;
            return response()->json(['message' => __('This price is suspended until :r days!', ['r' => $r])], 403);
        }
        $status = $price->status == 'p' ? 'u' : 'p';
        if ($price->amount == 0)
            $status = 'u';
        // check violation
        $violation = $price->violations()->orderBy('num', 'desc')->first();
        if ($status === 'p' && $violation && in_array($violation->cause, ['fake', 'fake_down', 'fake_up']) && $violation->amount === $price->amount) {
            return response()->json(['message' => __('این کالا به علت قیمت غیر واقعی تعلیق شده بود. لطفا قیمت واقعی را اعلام کنید در غیر اینصورت دوباره معلق خواهد شد!')], 403);
        }
        DB::table('api_prices')
            ->where('id', $price->id)
            ->update(['status' => $status]);
        return response()->json(['message' => 'با موفقیت بروزرسانی شد!'], 200);
    }


    /**
     * @param Request $request
     * @return Application|ResponseFactory|JsonResponse|Response
     */
    public function destroy(Request $request): Response|JsonResponse|Application|ResponseFactory
    {
        $price = Price::find($request->price_id);
        if (!$price) {
            return response(['message' => 'قیمت ثبت شده یافت نشد!', 'type' => 'error'], 403);
        }
        $user = Auth::user();
        if ($price->user_id !== $user->id) {
            return response(['message' => 'دسترسی غیر مجاز!', 'type' => 'error'], 403);
        }
        if ($price->status === 's' || $price->num_violations >= 2) {
            return response(['message' => 'نمی توانید قیمت های معلق را حذف کنید!', 'type' => 'error'], 403);
        }
        try {
            $sbProduct = SbProduct::where('user_id', $user->id)->where('product_id', $price->product_id)->first();
            if ($sbProduct) {
                $sbProduct->select = 'u';
                $sbProduct->save();
            }
            $price->delete();
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
        return response(['message' => 'قیمت شما برای این محصول با موفقیت حذف شد!', 'type' => 'success'], 200);
    }

    /**
     * @param Request $request
     * @return Application|ResponseFactory|Response
     * @throws ValidationException
     */
    public function store(Request $request): Response|Application|ResponseFactory
    {
        $user = Auth::user();
        if ($user->seller->status !== 'a') {
            return response(['message' => 'تا زمانی که پروفایل شما توسط مدیر سایت تایید نشده نمی توانید کالایی را قیمت گذاری و یا قیمتی را بروزرسانی کنید.', 'type' => 'danger'], 200);
        }
        if (!$user->activeMembershipService) {
            return response(['message' => 'نمی توانید قیمت گذاری کنید، لطفا حساب عضویت خود را ارتقا دهید!', 'type' => 'danger'], 403);
        }
        $product = Product::find($request->product_id);
        if (!$product) {
            return response(['message' => 'درخواست نامعتبر!', 'type' => 'danger'], 200);
        }
        $min_allowed_amount = 1000;
        $max_allowed_amount = 1000000000000;
        if ($product->category && $product->category->min_amount && $product->category->max_amount) {
            $min_allowed_amount = $product->category->min_amount;
            $max_allowed_amount = $product->category->max_amount;
        }
        $rules = [
            'product_id' => ['required', 'numeric', new XSS()],
            'guaranty_id' => ['nullable', 'numeric', new XSS()],
            'guaranty_duration' => ['numeric', 'min:0', 'max:120', new XSS()],
            'amount' => ['numeric', 'required', 'min:' . $min_allowed_amount, 'max:' . $max_allowed_amount, new XSS()],
            'bot_url' => ['nullable', 'url', new XSS()],
            'description' => ['max:100', new XSS()],
        ];
        $validator = Validator::make($request->all(), $rules, [
            'amount.required' => 'فیلد قیمت الزامی است!',
            'amount.min' => 'مقدار قیمت باید بیشتر از ' . number_format($min_allowed_amount) . ' تومان باشد!',
            'amount.max' => 'مقدار قیمت باید کمتر از ' . number_format($max_allowed_amount) . ' تومان باشد!',
        ]);
        $validator->sometimes('guaranty_id', 'required', function ($input) {
            return $input['guaranty_id'] == null && $input['guaranty_duration'] != 0;
        });
        $validator->sometimes('guaranty_duration', 'min:1', function ($input) {
            return $input['guaranty_id'] != null && $input['guaranty_duration'] == 0;
        });
        if (!$validator->passes()) {
            return response($validator->validate(), 422);
        }
        /******************************************validation***************************************/
        $user = Auth::user();
        $data = $request->only('guaranty_id', 'guaranty_duration', 'amount', 'description',
            'bot_url', 'status', 'product_id');
        $data['amount'] = (integer)str_replace(',', '', $data['amount']);
        $product = Product::findOrFail($data['product_id']);
        if ($product->lock_pricing) {
            return response(['message' => 'قیمت گذاری روی این کالا محدود شده است!', 'type' => 'danger', 'uniqueId' => $request->unique_id], 200);
        }
        if ($user->prices->count() >= $user->activeMembershipservice->prices_count) {
            return response(['message' => 'فروشنده گرامی سقت کالاهای مجاز شما برای قیمت گذاری به پایان رسیده، تعداد کالاهای قیمت گذاری شده شما: ' . $user->activeMembershipService->prices_count . ' مورد', 'type' => 'danger', 'uniqueId' => $request->unique_id], 200);
        }
        // User can set guaranty_duration only when set guaranty_id
        if ($data['guaranty_id'] == null && $data['guaranty_duration'] != '0') {
            return response(['message' => 'Please select guaranty!', 'type' => 'danger', 'uniqueId' => $request->unique_id], 200);
        } elseif ($data['guaranty_id'] != null && $data['guaranty_duration'] == '0') {
            return response(['message' => 'Please set guaranty duration!', 'type' => 'danger', 'uniqueId' => $request->unique_id], 200);
        }
        if ($data['amount'] < 100) {
            return response(['message' => 'مقدار باید بیشتر از صفر باشد!', 'type' => 'danger', 'uniqueId' => $request->unique_id], 200);
        }
        $data['guaranty_duration'] = (integer)$data['guaranty_duration'];
        // Check if user prices this product before
        $temp = Price::where('user_id', $user->id)
            ->where('product_id', $data['product_id'])
            ->first();
        if ($temp) {
            return response(['message' => 'این محصول از قبل قیمت گذاری شده!', 'type' => 'danger', 'uniqueId' => $request->unique_id], 200);
        }
        $description = Helper::clearNumbers($data['description']);
        $msg = $description === $data['description'] || !$data['description'] ? 'قیمت شما با موفقیت ثبت شد!' : 'قیمت شما با موفقیت ثبت شد.<br/>(عدد های وارد شده نادیده گرفته شدند)!';
        $data['description'] = $description;
        $user = Auth::user();
        $data['user_id'] = $user->id;
        $data['created_by'] = $user->id;
        //$this->clearRelatedSearchedCache();
        try {
            $price = Price::create($data);
            if ($price->status === 'p') {
                event(new PriceEvent($price));
            }
        }catch (\Exception $e){}
        //$this->clearRelatedSearchedCache();
        return response(['message' => $msg, 'type' => 'success', 'uniqueId' => $request->unique_id], 200);
    }

    public function update(Request $request): Response|Application|ResponseFactory
    {
        $user = Auth::user();
        if ($user->seller->status !== 'a') {
            return response(['message' => 'تا زمانی که پروفایل شما توسط مدیر سایت تایید نشده نمی توانید کالایی را قیمت گذاری و یا قیمت را بروزرسانی کنید.', 'type' => 'danger'], 200);
        }
        if (!$user->activeMembershipService) {
            return response(['message' => 'دیگر نمی توانید قیمت گذاری کنید لطفا حساب عضویت خود را ارتقا دهید!', 'type' => 'danger'], 200);
        }
        $product = Product::find($request->product_id);
        if (!$product) {
            return response(['message' => 'درخواست نامعتبر!', 'type' => 'danger'], 200);
        }
        $min_allowed_amount = 1000;
        $max_allowed_amount = 1000000000000;


        if ($product->category && $product->category->min_amount && $product->category->max_amount) {
            $min_allowed_amount = $product->category->min_amount;
            $max_allowed_amount = $product->category->max_amount;
        }
        $rules = [
            'product_id' => ['required', 'numeric', new XSS()],
            'guaranty_id' => ['nullable', 'numeric', new XSS()],
            'guaranty_duration' => ['numeric', 'min:0', 'max:120', new XSS()],
            'amount' => ['numeric', 'required', 'min:' . $min_allowed_amount, 'max:' . $max_allowed_amount, new XSS()],
            'bot_url' => ['nullable', 'url', new XSS()],
            'description' => ['max:100', new XSS()],
        ];
        $validator = Validator::make($request->all(), $rules, [
            'amount.required' => 'فیلد قیمت الزامی است!',
            'amount.min' => 'مقدار قیمت باید بیشتر از ' . number_format($min_allowed_amount) . ' تومان باشد!',
            'amount.max' => 'مقدار قیمت باید کمتر از ' . number_format($max_allowed_amount) . ' تومان باشد!',
            'guaranty_duration.max' => 'طول مدت گارانتی نمی تواند بیشتر از 120 ماه باشد!  ',
        ]);
        $validator->sometimes('guaranty_id', 'required', function ($input) {
            return $input['guaranty_id'] == null && $input['guaranty_duration'] != 0;
        });
        $validator->sometimes('guaranty_duration', 'min:1', function ($input) {
            return $input['guaranty_id'] != null && $input['guaranty_duration'] == 0;
        });
        if (!$validator->passes()) {
            return response($validator->validate(), 422);
        }
        /*****************************************validation*******************************************/
        $price = $user->prices()->where('product_id', $request->product_id)->first();
        if (!$price) {
            return response(['message' => 'اطلاعات قیمت ثبت شده توسط شما پیدا نشد!', 'type' => 'danger', 'uniqueId' => $request->unique_id], 200); //along price id for delay
        }
        $user = Auth::user();
        if ($price->user_id !== $user->id) {
            return response(['message' => 'درخواست نامعتبر!', 'type' => 'danger', 'uniqueId' => $request->unique_id], 200); //along price id for delay
        }
        if ($price->status === 's') {
            $now = Carbon::now();
            $d = new Carbon(Helper::toGregorian($price->suspend_end_at));
            $r = $d->diffInDays($now) + 1;
            return response(['message' => 'این قیمت تا ' . $r . ' روز تعلیق است', 'type' => 'danger', 'uniqueId' => $request->unique_id], 200); //along price id for delay
        }
        $date = Carbon::now();
        $date->subMinutes((integer)Setting::get('prices.period', 15));
        $data = $request->only('guaranty_id', 'guaranty_duration', 'amount', 'description',
            'bot_url', 'status');
        $updated_at = $price->updated_at;
        if (isset($data['bot_url'])) {
            if ($data['bot_url'] != $price->bot_url) {
                $data['bot_status'] = 'p';
            }
        } else {
            $data['bot_status'] = 'p';
        }
        $data['guaranty_duration'] = (integer)$data['guaranty_duration'];
        $description = Helper::clearNumbers($data['description']);
        $msg = $description === $data['description'] || !$data['description'] ? 'قیمت شما با موفقیت ویرایش شد!' : 'قیمت شما با موفقیت ویرایش شد.<br/>(عدد های وارد شده نادیده گرفته شدند)!';
        $data['description'] = $description;
        $data['last_updated_by'] = 'MAN';
        $data['created_by'] = $user->id;
        $violation = $price->violations()->orderBy('num', 'desc')->first();
        if ($violation && $violation->cause === 'fake' && $violation->amount === (integer)$data['amount']) {
            return response(['message' => 'قیمت تقلبی است لطفا قیمت واقعی را وارد کنید. در غیر این صورت ربات ممکن است آن را تعلیق کند!', 'type' => 'danger', 'uniqueId' => $request->unique_id], 200); //along price id for delay
        }
        $price->update($data);
        $updated_at = $updated_at->format('Y-m-d H:i:s');
        $date = $date->format('Y-m-d H:i:s');
        if ($date < $updated_at) {
            DB::table('api_prices')->where('id', $price->id)->update([
                'updated_at' => $updated_at,
            ]);
        } else {
            if ($price->status === 'p') {
                event(new PriceEvent($price));
            }
        }
        if($user->bot && $user->bot->status == 'a' && $price->bot_url && $price->bot_status == 'a'){
            // price set prices by queue
            ProcessPricesCrawl::dispatch([$price->id])
                ->onQueue('price-n')
                ->delay(now()->addSeconds(5));
        }

        return response(['message' => $msg, 'type' => 'success', 'uniqueId' => $request->unique_id], 200); //along price id for delay
    }


    /**
     * @param Request $request
     * @return JsonResponse
     * @throws ClientResponseException
     * @throws ServerResponseException
     */
    public function getSellerSearchedProducts(Request $request): JsonResponse
    {
//        $request->request->add(['sorting_side' => 'panel_base']);
        $request['sorting_side'] = 'panel_base';
        $results = $this->getProducts($request)['products'];
        $products = $results['data'];
        foreach ($products as $key => $product) {
            $details = EssentialMethods::relatedProductDetails($product, $request->user());
            $product['details'] = $details;
            $product['user_amount'] = $details['price_amount'];
            $products[$key] = $product;
        }
        $results['data'] = $products;
        return response()->json($results);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws ClientResponseException
     * @throws ServerResponseException
     */
    public function getSellerSearchedFilters(Request $request): JsonResponse
    {
        $request['type'] = 'csb';
        return response()->json($this->getFilters($request));
    }

    public function getSellerRelatedPricesProducts(Request $request): JsonResponse
    {
        $user = $request->user();
        list($col, $dir) = explode('|', $request->input('sort', 'api_prices.id|asc'));
        $q = $request->input('q', null);
        $per_page = $request->input('per_page', 20);
        $status = $request->input('status', null);
        $manual_prices = $request->input('manual_prices', null);
        $bot_status = $request->input('bot_status', null);
        $category_id = $request->input('category_id', null);
        $parent_category_id = $request->input('parent_category_id', null);
        $brand_id = $request->input('brand_id', null);
        $num_violations = $request->input('num_violations', null);
        $last_updated_by = $request->input('last_updated_by', null);

        $prices = Price::select('api_prices.*')
            ->where('api_prices.user_id', Auth::user()->id)
            ->leftJoin('api_products', 'api_products.id', '=', 'api_prices.product_id')
            ->with([
                'product.image' => function ($query) {
                    $query->select('id', 'fileable_id', 'fileable_type', 'path');
                }
            ])
            ->with(['product.brand', 'guaranty', 'product.sbProducts'])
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
            ->where(function ($query) use ($manual_prices, $user) {
                if ($manual_prices === 'manual') {
                    $query->whereDoesntHave('product.sbProducts');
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
        foreach ($prices as $key => $price) {
            $product = $price->product;
            $details = EssentialMethods::relatedProductDetails($product, $user);
            $product['details'] = $details;
            $prices[$key]['product'] = $product;

        }
        return response()->json($prices);
    }

    /*********************new*********************/

}
