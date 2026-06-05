<?php

namespace App\Http\Controllers\Api\V1\SellerPanel;

use App\Lib\PassargadPay;
use App\Models\Bank;
use App\Helpers\Helper;
use App\Http\Controllers\SellerController;
use App\Models\DiscountCode;
use App\Models\DiscountCodeLog;
use App\Models\Invoice;
use App\Models\Message;
use App\Models\Payment;
use App\Models\SbBot;
use App\Models\SbProduct;
use App\Models\SellerBankService;
use App\Models\SellerPersonality;
use App\Models\SellerPayment;
use App\Models\SellerService;
use App\Models\Setting;
use App\Models\Ticket;
use App\Models\Violation_cause;
use Carbon\Carbon;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\Routing\ResponseFactory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use function Laravel\Prompts\select;

class GeneralController extends SellerController
{
    /**
     * @return Application|ResponseFactory|Response
     */
    public function count()
    {
        $user = Auth::user();
        return response([
            'general_messages_count' => Message::where('sender_group', '<>', 'admin')->where('user_receiver_id', $user->id)->where('receiver_status', 'u')->where('receiver_hide_status', 0)->count(),
            'system_messages_count' => Message::where('sender_group', 'admin')->where('user_receiver_id', $user->id)->where('receiver_status', 'u')->where('receiver_hide_status', 0)->count(),
            'unread_tickets_count' => Ticket::whereNotIn('status', ['wa', 'c'])->where('user_id', $user->id)->where('seen', 0)->count(),
        ]);
    }

    /**
     * @return Application|ResponseFactory|Response
     */
    public function getBasicInfos(): Response|Application|ResponseFactory
    {
        $user = Auth::user();

        $hasSbBot = SbBot::where('user_id', $user->id)
                ->where('state', 's')
                ->count() > 0;

        $hasSbProduct = SbProduct::where('user_id', $user->id)
                ->whereNotNull('python_bot_product_id')
                ->count() > 0;

        $data['canViewSbProducts'] = $hasSbBot || $hasSbProduct;

        return response($data, 200);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws ValidationException
     */
    public function saveStorePersonality(Request $request): JsonResponse
    {
        $data = $request->only(['code_melli','address', 'postal_code', 'call_number','type']);
        $validateArray = [
            'address' => ['required','min:5'],
            'postal_code' => ['required', 'numeric','digits:10'],
            'code_melli' => ['required','numeric'],
            'call_number' => ['required','numeric'],
        ];
        if($data['type'] === 'legal'){
            $validateArray['call_number'][] = 'min:8';
            $validateArray['call_number'][] = 'regex:/^[0]/';
        }else{
            $validateArray['code_melli'][] = 'digits:10';
            $validateArray['call_number'][] = 'digits:11';
            $validateArray['call_number'][] = 'regex:/^[0][9]/';
        }
        Validator::make($data, $validateArray)->validate();

        $user = Auth::user();

        if($sellerPersonality = SellerPersonality::where('user_id',$user?->id)
            ->where('type',$data['type'])
            ->where('code_melli', $data['code_melli'])
            ->first()
        ) {
            $sellerPersonality->update($data);
        }else{
            $sellerPersonality = SellerPersonality::create([
                ...$data,
                'user_id' => $user?->id,
                'status' => 'a'
            ]);
        }

        return response()->json([
            'seller_personality_id' => $sellerPersonality->id,
            'message' => 'create seller detail successfully!'
        ], 200);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function checkDiscountCode(Request $request): JsonResponse
    {
        if (!isset($request->code) && trim($request->code) === '') {
            return response()->json(['message' => 'لطفا کد تخفیف مورد نظر را وارد کنید'], 422);
        }
        $code = DiscountCode::whereCode(trim($request->code))->whereStatus('a')->first();
        $user = auth('sanctum')->user();
        if (!$code) {
            return response()->json(['message' => "کد تخفیف مورد نظر اشتباه است!"], 404);
        }
        if ($code->user_id && $code->user_id !== $user->id) {
            return response()->json(['message' => "کد تخفیف مورد نظر متعلق به حساب کاربری دیگری است!"], 404);
        }
        $code->getStartDateTimeFa();
        $now = Carbon::now();
        if (isset($code->start_date_time) && $code->start_date_time > $now) {
            return response()->json(['message' => "کد مورد نظر از تاریخ $code->start_date_time_fa قابل استفاده می باشد "], 422);
        } elseif (isset($code->end_date_time) && $code->end_date_time < $now) {
            return response()->json(['message' => 'کد مورد نظر منقضی شده است!'], 422);
        }

        if (DiscountCodeLog::where('discount_code_id', $code->id)
            ->where('user_id', $user->id)
            ->exists()
        ) {
            return response()->json(['message' => "کد تخفیف مورد نظر قبلا توسط شما استفاده شده است!"], 403);
        }

        return response()->json([
            'id' => $code->id,
            'amount' => $code->amount,
            'type' => $code->type === 'a' ? 'amount' : 'percent'
        ], 200);
    }

    /**
     * @param $user
     * @param $invoice
     * @param $data
     * @return void
     */
    private function createPayment($user, $invoice, $data): void
    {
        DB::transaction(function () use ($user, $invoice, $data) {
            SellerPayment::updateOrCreate(['reference_number' => $data->referenceNumber], [
                'user_id' => $user->id,
                'invoice_id' => $invoice->id,
                'reference_number' => $data->referenceNumber,
                'amount' => $data->amount,
                'pay_number' => $data->maskedCardNumber ?? $data->cardNumber,
                'pay_date' => $data->requestDate,
                'terminal' => Config::get('payment.terminal'),
            ]);
            $invoice->status = 'a';
            $invoice->save();
        });
    }

    public function checkInvoiceCode(Request $request): JsonResponse
    {
        if (!isset($request->code)) {
            return response()->json(['message' => 'لطفا کد سفارش ارسال شود!'], 422);
        }

        $code = trim($request->code);
        $user = auth('sanctum')->user();
        $invoice = Invoice::where('code', $code)
            ->where('user_id', $user->id)
            ->first();

        if (!$invoice) {
            return response()->json(['message' => 'کد سفارش اشتباه است!'], 404);
        }

        if (!$invoice->payment || $invoice->payment->status !== 'a') {
            $paymentRequest = new PassargadPay();
            $res = $paymentRequest->checkPaymentConfirm([
                'invoice' => $invoice->code,
                'urlId' => $invoice->payment_url_id
            ]);

            if ($res->resultCode === 0) {
                $this->createPayment($user, $invoice, $res->data);
                $invoice->load('payment');
            } else if ($res->resultCode === 13046) {
                $res1 = $paymentRequest->checkPaymentInquiry([
                    'invoice' => $invoice->code,
                ]);
                if ($res1->data && $res1->data->status === 13029) {
                    $this->createPayment($user, $invoice, $res1->data);
                    $invoice->load('payment');
                }
            } else {
                $invoice->status = 'p';
            }
        }

        if ($request->status === 'cancel') $invoice->status = 'r';
        $invoice->save();

        if ($invoice->status !== 'a') {
            if ($invoice->status === 'r') {
                $messageStatus = 'رد شده';
            } else {
                $messageStatus = 'در حال بررسی';
            }
            return response()->json(['message' => "کد سفارش $messageStatus است!"], 403);
        }

        return response()->json(['invoice' => $invoice], 200);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function getSellerPayments(Request $request): JsonResponse
    {
        list($col, $dir) = explode('|', $request->input('sort', 'api_prices.id|asc'));
        $q = $request->input('q', null);
        $per_page = $request->input('per_page', 20);
        $status = $request->input('status', null);
        $user = $request->user();
        $invoices = SellerPayment::where('user_id', $user->id)
            ->where(function ($query) use ($q) {
                if ($q) {
                    $query->whereHas('user', function ($query) use ($q) {
                        $query->where('name', 'like', '%' . $q . '%')
                            ->orWhereHas('seller', function ($query) use ($q) {
                                $query->where('store_name', 'like', '%' . $q . '%');
                            });
                    });
                }
            })
            ->where(function ($query) use ($status) {
                if ($status) {
                    $query->whereStatus($status);
                }
            })
            ->select(
                'id',
//                'status',
                'pay_date',
                'batchnum',
                'invoice_id',
                'created_at',
                'payer_name',
                'terminal',
                'reference_number',
                'pay_number',
                'amount'
            )
            ->with([
                'user' => function ($query) {
                    $query->select('id', 'name');
                },
                'invoice' => function ($query) {
                    $query->select(
                        'id',
                        'status',
                        'tax_amount',
                        'final_amount',
                        'discount_amount',
                        'items',
                        'discount_code_id',
                        'factor_url',
                        'payment_url_id'
                    );
                }
            ])
            ->orderBy($col, $dir)
            ->paginate($per_page);
        return response()->json($invoices, 200);
    }

    public function downloadInvoiceFactor(Request $request, string $code)
    {
        $user = Auth::user();

        if (!in_array($user->role_id, [1, 2, 16, 7, 6, 26, 22, 17, 15, 14])) {
            return abort(403);
        }

        $invoice = Invoice::where('user_id', $user->id)
            ->where('status', 'a')
            ->where('code', $code)
            ->first();

        if (!$invoice) {
            return abort(404);
        }
        header('Content-type: application/octet-stream');
        header("Content-Type: " . mime_content_type(asset($invoice->factor_url)));
        header("Content-Disposition: attachment; filename=" . asset($invoice->factor_url));
        while (ob_get_level()) {
            ob_end_clean();
        }
        readfile(asset($invoice->factor_url));
    }

    /**
     * @param Request $request
     * @param string $code
     * @return View|RedirectResponse
     */
    public function getInvoiceFactor(Request $request, string $code): View|RedirectResponse
    {
        $user = Auth::user();

        if (!in_array($user->role_id, [1, 2, 16, 7, 6, 26, 22, 17, 15, 14])) {
            return abort(403);
        }

        $invoice = Invoice::where('user_id', $user->id)
            ->where('status', 'a')
            ->where('code', $code)
            ->first();

        if (!$invoice) {
            return abort(404);
        }
        return view('seller.financial.invoice-print', compact('invoice'));
    }

    public function setSellerInvoice(Request $request): JsonResponse
    {
        $user = Auth::user();
        $createOrderData = $request->only([
            'final_amount',
            'amount',
            'seller_personality_id',
            'discount_code_id',
            'discount_amount',
            'tax_amount',
            'items',
            'status'
        ]);

        $createOrderData['code'] = Helper::generateRandomString(10);

        if ($request->bank === 'pasargad') {
            $getPaymentUrlData = [
                "amount" => $createOrderData['final_amount'],
                "callbackApi" => '/seller/invoices/' . $createOrderData['code'],
                "description" => "",
                "invoice" => $createOrderData['code'],
                "invoiceDate" => now()->toDateTimeString(),
                "mobileNumber" => $user->mobile,
                "payerMail" => "",
                "payerName" => $user->name,
                "nationalCode" => "",
                "pans" => ""
            ];

            $paymentRequest = new PassargadPay();

            $res = $paymentRequest->getPaymentUrl($getPaymentUrlData);

            if ($res->resultCode === 0) {
                $invoice = Invoice::create([...$createOrderData, 'user_id' => $user->id]);
                $invoice->payment_url_id = $res->data->urlId;
                $invoice->save();
                return response()->json([
                    'url' => $res->data->url
                ], 200);
            } else {
                return response()->json([
                    'message' => "مشکلی در ارتباط با درگاه پرداخت وجود دارد. لطفا با پشتیباتی سایت تماس بگیرید."
                ], 422);
            }
        }

        return response()->json(['message' => 'درگاه بانکی موردنظر فعال نیست!'], 404);
    }

    /**
     * @return JsonResponse
     */
    public function getBankAccounts(): JsonResponse
    {
        return response()->json([
            'banks_accounts' => SellerBankService::where('status', 'a')
                ->select('title', 'number', 'bank', 'name')
                ->get()
        ], 200);
    }


    /**
     * @return JsonResponse
     */
    public function getSellerMembershipServices(): JsonResponse
    {
        $data['services'] = SellerService::whereIn('status', ['s', 'a'])
            ->select([
                'id',
                'title',
                'status',
                'options',
                'ordering',
                'card_background',
                'card_border_color',
                'card_button_color'
            ])
            ->with([
                'items' => function ($query) {
                    $query->select(
                        'id',
                        'title',
                        'seller_service_id',
                        'days_count',
                        'prices_count',
                        'price',
                        'status',
                        'show_amount',
                        'type',
                        'gift',
                        'card_background',
                        'card_border_color',
                        'card_button_color'
                    )->orderBy('ordering', 'asc');
                },
                'items.service' => function ($query) {
                    $query->select('id', 'title', 'type');
                }
            ])
            ->orderBy('ordering')
            ->get();

        return response()->json($data, 200);
    }


    /**
     * @return Application|ResponseFactory|Response
     */
    public function getHomeInfos(): Response|Application|ResponseFactory
    {
        $user = Auth::user();
        $prices_count = $user->prices()->count();
        $active_prices_count = $user->activePrices()->count();
        $seller = $user->seller;
        function getDateStatistics($start_at, $end_at): array
        {
            $start = new Carbon(Helper::toGregorian($start_at));
            $end = new Carbon(Helper::toGregorian($end_at));
            $now = Carbon::now();
            $totalDays = $start->diffInDays($end);
            $remainingDays = 0;
            if ($now <= $end) {
                $remainingDays = $now->diffInDays($end);
                if (!$remainingDays) {
                    $remainingDays = 1;
                }
            }
            return [
                'endAt' => explode(' ', $end_at)[0] ?? '',
                'remainingDays' => $remainingDays,
                'totalDays' => $totalDays,
            ];
        }

        $max_prices_count = 0;
        if ($user->activeMembershipServices->count()) {
            $services = $user->activeMembershipServices;
            $date_statistics = [];
            foreach ($services as $service) {
                $max_prices_count += $service->prices_count;
                $date_statistic = getDateStatistics($service->start_at, $service->end_at);
                $date_statistics[] = $date_statistic;
            }
            $m_service =
                [
                    'dateStatistics' => $date_statistics
                ];
        } else {
            $active_prices_count = 0;
            $prices_count = 0;
        }
        if ($user->activeBannerServices->count()) {
            $services = $user->activeBannerServices;
            $date_statistics = [];
            foreach ($services as $service) {
                $date_statistic = getDateStatistics($service->start_at, $service->end_at);
                $date_statistics[] = $date_statistic;
            }
            $b_service =
                [
                    'dateStatistics' => $date_statistics
                ];
        }
        if ($user->itTakhfifServices->count()) {
            $services = $user->activeBannerServices;
            $date_statistics = [];
            foreach ($services as $service) {
                $date_statistic = getDateStatistics($service->start_at, $service->end_at);
                $date_statistics[] = $date_statistic;
            }
            $t_service =
                [
                    'dateStatistics' => $date_statistics
                ];
        }
        //        if ($user->activeBannerServices) {
        //            $services = $user->activeBannerServices;
        //            $date_statistics = [];
        //            foreach ($services as $service) {
        //                $date_statistic = getDateStatistics($service->start_at, $service->end_at);
        //                $date_statistics[] = $date_statistic;
        //            }
        //            $b_service =
        //                [
        //                    'dateStatistics' => $date_statistics
        //                ];
        //        }
        $alerts = [];
        $msg = null;
        if ($user->cant('update', 'App\Models\Price')) {
            if (!$user->activeMembershipService) {
                $msg = 'تا زمانی که خدماتی را خریداری نکنید، نمی توانید هیچ محصولی را قیمت گذاری کنید!';
            }
            if ($msg) {
                $alerts[] = [
                    'text' => $msg,
                    'type' => 'error',
                ];
            }
        }
        if (!$user->city) {
            $alerts[] = ['text' => 'لطفا اطلاعات فروشگاه را تکمیل کنید!', 'type' => 'error'];
        }
        if ($seller && $seller->status != 'a') {
            $active_prices_count = 0;
            $prices_count = 0;
            $max_prices_count = 0;
            $alerts[] = ['text' => 'نمایه فروشگاه شما پس از بررسی مدیر منتشر خواهد شد.', 'type' => 'info'];
        }
        $data['alerts'] = $alerts;
        $seller_details = [
            'userId' => $user->id,
            'userName' => $user->name,
            'storeName' => $seller ? $seller->store_name : '',
        ];
        $data['details'] = $seller_details;

        $statistics =
            [
                'mService' => isset($m_service) && count($m_service['dateStatistics']) ? $m_service : null,
                'bService' => isset($b_service) && count($b_service['dateStatistics']) ? $b_service : null,
                'tService' => isset($t_service) && count($t_service['dateStatistics']) ? $t_service : null,
                'prices' => ['relatedCount' => $prices_count, 'activeCount' => $active_prices_count, 'maxCount' => $max_prices_count],
                'profileClicks' => $seller->clicks,
                'collaboration' => $seller->user->collaboration ? Helper::daysToHuman($seller->user->collaboration->total_service) : '',
                //                'pricesClicks' => number_format($seller->user->prices()->sum('clicks'))
            ];
        $data['statistics'] = $statistics;
        return response($data, 200);
    }


    /**
     * @param Request $request
     * @return Application|ResponseFactory|Response
     */
    public function getViolations(Request $request): Response|Application|ResponseFactory
    {
        $type = $request->type;
        $user = Auth::user();
        if ($type === 'prices') {
            list($col, $dir) = explode('|', $request->input('sort', 'id|desc')); //ok
            $q = $request->input('q', false); //ok
            $per_page = $request->input('per_page', 20);  //ok
            $price_status = $request->input('price_status', false);  //ok
            $violation_count = $request->input('violation_count', false);  //ok
            $only_editable = $request->input('only_editable') === 'true';  //ok
            $violation_cause = $request->input('violation_cause', false);  //ok
            $violations = $user->violations()
                ->with(['price.product'])
                ->with([
                    'price.product.image' => function ($query) {
                        $query->select('id', 'fileable_id', 'fileable_type', 'path');
                    }
                ])
                ->where(function ($query) use ($violation_cause) {
                    if ($violation_cause) {
                        $query->where('cause', $violation_cause);
                    }
                })
                ->where(function ($query) use ($q) {
                    if ($q) {
                        if (stripos($q, 'id:') === 0) {
                            $id = (int)substr($q, 3);
                            $query->whereHas('price.product', function ($query) use ($id) {
                                $query->where('id', '=', $id);
                            });
                        } else {
                            $query->whereHas('price.product', function ($query) use ($q) {
                                $query->where('name', 'like', '%' . $q . '%');
                                // $query->whereHas('price.product.id', '=', $id);
                            });
                        }
                    }
                })
                ->where(function ($query) use ($only_editable) {
                    if ($only_editable) {
                        $query->whereHas('price', function ($query) use ($only_editable) {
                            $query->where('status', 'p');
                        });
                    }
                })
                ->where(function ($query) use ($violation_count) {
                    if ($violation_count) {
                        $violation_count = (int)$violation_count;
                        if (in_array($violation_count, [0, 1, 2, 3, 4])) {
                            $query
                                ->where('num', $violation_count)
                                ->whereHas('price.product', function ($query) use ($violation_count) {
                                    $query->where('num_violations', $violation_count);
                                });
                        }
                    }
                })
                ->where(function ($query) use ($price_status) {
                    if ($price_status) {
                        $query->where('api_prices.status', $price_status);
                    }
                })
                ->orderBy($col, $dir)
                ->paginate($per_page);

            foreach ($violations as $key => $violation) {
                $details = EssentialMethods::relatedProductDetails($violation->price->product, $user);
                $violation['price']['product']['details'] = $details;
                $violations[$key] = $violation;
            }


            return response($violations, 200);
        } else {
            $violations_causes = Violation_cause::select('name', 'value')->get();
            $data = [
                'settings' => [
                    'y' => Setting::get('prices.violation.y', 7),
                    'z' => Setting::get('prices.violation.z', 30),
                ],
                'violations_causes' => $violations_causes
            ];
            return response($data, 200);
        }
    }

}