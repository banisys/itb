<?php

namespace App\Http\Controllers\Site;


use App\Helpers\Helper;
use App\Helpers\ModuleHelper;
use App\Http\Controllers\SiteController;
use App\Lib\PaymentPasargad\Parser;
use Illuminate\Contracts\Foundation\Application;
use App\Lib\PaymentPasargad\RSAKeyType;
use App\Lib\PaymentPasargad\RSAProcessor;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Contracts\View\Factory;
use Illuminate\View\View;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;
use App\Models\User;
use App\Models\Order;
use App\Models\Page;
use App\Models\Setting;
use App\Models\MembershipService;

/**
 * Class PayController
 * @package App\Http\Controllers\Site
 */
class PayController extends SiteController
{

    protected $processor;
    protected $merchantCode;
    protected $terminalCode;
    protected $verifyRoute;
    protected $timeStamp;
    protected $action;
    protected $alreadyPaidRoute;

    public function __construct()
    {
        parent::__construct();
//        $this->processor = new RSAProcessor(storage_path('app/certificate.xml'), RSAKeyType::XMLFile);
        $this->merchantCode = Setting::get('payment.pasargad.merchantcode');
        $this->terminalCode = Setting::get('payment.pasargad.terminalcode');
        $this->timeStamp = Carbon::now()->format('Y/m/d H:i:s');
        $this->action = '1003';
        $this->alreadyPaidRoute = 'site.home';
    }

    /**
     * url: GET: /thank-you
     *
     * @param Request $request
     * @return RedirectResponse|View
     */
    public function thankYou(Request $request): View|RedirectResponse
    {
        // Get route
        $route = Route::current();

        // get cache_key
        $params = [];
        $cache_key = URL::signedRoute('site.pay.thank-you', $params);


        // Load page component
        $data = Cache::remember($cache_key, 900, function () use ($cache_key, $route) {
            // Load page
            $page = Page::where('route_uri', $route->uri)->first();
            if (!$page)
                return null;

            $modules = ModuleHelper::categoizeModulesByPosition($page, $route);

            // Return
            return [
                'page' => $page,
                'modules' => $modules,
            ];
        });


        if (!$data)
            abort(404);

        // This needed for filtering only modules for current user and by random
        $data['modules'] = ModuleHelper::filterModules($data['modules']);

        // Canonical
        $data['canonical'] = Str::lower(route('site.pay.thank-you', $params));


        $now = Carbon::now();
        $order_id = Session::get('order_id');
        Session::forget('order_id');
        $order = Order::find($order_id);

        if (!$order) {
            return redirect()->route('site.index', []);
        }

        $order->description .= ' ';
        $order->save();

        if (Setting::get('onlinepay')) {

            $processor = new RSAProcessor(storage_path('app/certificate.xml'), RSAKeyType::XMLFile);

            $merchantCode = Setting::get('payment.pasargad.merchantcode', null);
            $terminalCode = Setting::get('payment.pasargad.terminalcode', null);
            $amount = $order->amount * 10; // tooman -> rial
            $redirectAddress = route('site.pay.verify', []);


            $invoiceNumber = $order->order_num;
            $timeStamp = $now->format('Y/m/d H:i:s');
            $invoiceDate = Carbon::createFromFormat('Y/m/d H:i:s', $order->updated_at)->format('Y/m/d H:i:s');
            $action = '1003';


            $sign = base64_encode($processor->sign(sha1('#' . $merchantCode . '#' . $terminalCode . '#' .
                $invoiceNumber . '#' . $invoiceDate . '#' . $amount . '#' . $redirectAddress . '#' . $action . '#' .
                $timeStamp . '#', true)));


            $data['order'] = $order;
            $data['formData'] = [
                'invoiceNumber' => $invoiceNumber,
                'invoiceDate' => $invoiceDate,
                'amount' => $amount,
                'terminalCode' => $terminalCode,
                'merchantCode' => $merchantCode,
                'redirectAddress' => $redirectAddress,
                'timeStamp' => $timeStamp,
                'action' => $action,
                'sign' => $sign,
            ];


            return view('pay.thank-you', $data);
        }

        return view('pay.inactive', $data);
    }

    /**
     * @param Request $request
     * @return RedirectResponse
     */
    public function verify(Request $request): RedirectResponse
    {
        $data = $request->only('tref', 'iN', 'iD');
        $invoiceUID = $data['tref'];
        $invoiceNumber = $data['iN'];
        $now = Carbon::now();

        $order = Order::where('order_num', $invoiceNumber)->first();

        if ($order && $invoiceUID && $data['iD']) {
            if ($order->order_status == 'paid') {
                return redirect()->route('seller.index')->with('info', 'Your order approved before!');
            } else {
                //dd('ok');
                $invoiceNumber = $order->order_num;
                $invoiceDate = Carbon::createFromFormat('Y/m/d H:i:s', $order->updated_at)->format('Y/m/d H:i:s');
                $merchantCode = Setting::get('payment.pasargad.merchantcode', null);
                $terminalCode = Setting::get('payment.pasargad.terminalcode', null);
                $fields = ['invoiceUID' => $invoiceUID];
                $result = Parser::post2https($fields, 'https://pep.shaparak.ir/CheckTransactionResult.aspx');
                $result = Parser::makeXMLTree($result);


                if ($result['resultObj']['action'] == '1003' && $result['resultObj']['invoiceNumber'] == $invoiceNumber &&
                    $result['resultObj']['invoiceDate'] == $invoiceDate && $result['resultObj']['merchantCode'] == $merchantCode &&
                    $result['resultObj']['terminalCode'] == $terminalCode && $result['resultObj']['result'] == 'True'
                )
                {
                    // Verify payment
                    $fields = [
                        'MerchantCode' => $merchantCode,
                        'TerminalCode' => $terminalCode,
                        'InvoiceNumber' => $invoiceNumber,
                        'InvoiceDate' => $invoiceDate,
                        'amount' => $order->amount * 10, // tooman -> rial
                        'TimeStamp' => $now->format("Y/m/d H:i:s"),
                        'sign' => ''
                    ];

                    $processor = new RSAProcessor(storage_path('app/certificate.xml'),RSAKeyType::XMLFile);


                    $fields['sign'] = base64_encode($processor->sign(sha1('#' . $fields['MerchantCode'] . '#' . $fields['TerminalCode'] . '#' .
                        $fields['InvoiceNumber'] . '#' . $fields['InvoiceDate'] . '#' . $fields['amount'] . '#' . $fields['TimeStamp'] . '#',true)));


                    for ($i = 0; $i < 5; $i++) {
                        $result = Parser::post2https($fields, 'https://pep.shaparak.ir/VerifyPayment.aspx');
                        $result = Parser::makeXMLTree($result);

                        if ($result && $result['actionResult'] && $result['actionResult']['result'] == 'True') {
                            $user = User::findOrFail($order->user_id);
                            $product = $order->productOrderable;
                                if ($product) {
                                    // MembershipService pay
                                    $last_service = $user->membershipServices()->orderBy('end_at', 'desc')->first();
                                    $s = Carbon::now();
                                    $e = Carbon::now();

                                    $type = 'new';
                                    if ($last_service) {
                                        $type = 'renew';
                                    }

                                    if ($last_service && $last_service->active === 1) {
                                        $s =  Helper::toGregorian($last_service->end_at);
                                        $s = new Carbon($s);
                                        $e = new Carbon($s);
                                    }

                                    $e->addDays($product->days_count);
                                    $membershipService = MembershipService::create([
                                        'user_id' => $user->id,
                                        'start_at' => $s,
                                        'end_at' => $e,
                                        'active' => Helper::isDateActive($s, $e),
                                        'prices_count' => $product->prices_count,
                                        'type' => $type,
                                        'amount' => $order->amount
                                    ]);

                                    $order->service_orderable_id = $membershipService->id;
                                }

                                // Update order
                                $order->order_status = 'paid';
                                $order->save();

                            return redirect()->route('site.pay.success', ['order' => $invoiceNumber])
                                ->with('success', 'Your order successfully approved!');
                        }

                        sleep(2);
                    }

                    $error_msg = $result ? $result['actionResult']['resultMessage'] : 'Some error occurred!';
                    return redirect()->route('site.pay.fail', ['order' => $invoiceNumber])->with('danger', $error_msg);
                } else {
                    return redirect()->route('site.pay.fail', ['order' => $invoiceNumber])->with('danger', 'User canceled pay!');
                }
            }
        } else {
            return redirect()->route('site.index');
        }
    }


    /**
     * @param $order
     * @param Request $request
     * @return View
     */
    public function fail($order, Request $request): View
    {
        // Get route
        $route = Route::current();

        // get cache_key
        $params = [
            'order' => $order
        ];
        $cache_key = URL::signedRoute('site.pay.fail', $params);


        // Load page component
        $data = Cache::remember($cache_key, 900, function () use ($cache_key, $route) {
            // Load page
            $page = Page::where('route_uri', $route->uri)->first();
            if (!$page)
                return null;

            $modules = ModuleHelper::categoizeModulesByPosition($page, $route);

            // Return
            return [
                'page' => $page,
                'modules' => $modules,
            ];
        });


        if (!$data)
            abort(404);

        // This needed for filtering only modules for current user and by random
        $data['modules'] = ModuleHelper::filterModules($data['modules']);

        // Canonical
        $data['canonical'] = Str::lower(route('site.pay.fail', $params));


        $order = Order::where('order_num', $order)->first();
        $error_msg = '';
        if (!$order) {
            $error_msg = 'Error!';
        }


        return view('pay.fail', $data)->with('danger', $error_msg);
    }


    /**
     * @param Request $request
     * @param $order
     * @return Application|Factory|View|RedirectResponse
     */
    public function success(Request $request, $order): Factory|View|RedirectResponse|Application
    {
        // Get route
        $route = Route::current();

        // get cache_key
        $params = [
            'order' => $order
        ];
        $cache_key = URL::signedRoute('site.pay.success', $params);


        // Load page component
        $data = Cache::remember($cache_key, 900, function () use ($cache_key, $route) {
            // Load page
            $page = Page::where('route_uri', $route->uri)->first();
            if (!$page)
                return null;

            $modules = ModuleHelper::categoizeModulesByPosition($page, $route);

            // Return
            return [
                'page' => $page,
                'modules' => $modules,
            ];
        });

        if (!$data)
            abort(404);

        // This needed for filtering only modules for current user and by random
        $data['modules'] = ModuleHelper::filterModules($data['modules']);

        // Canonical
        $data['canonical'] = Str::lower(route('site.pay.success', $params));

        $order = Order::where('order_num', $order)->first();
        if (!$order) {
            $msg = 'Error!';
            return redirect()->route('site.pay.fail', ['order' => $order->order_num])->with('danger', $msg);
        }

        if ($order->order_status == 'paid') {
            $msg = 'Your order successfully approved!';
            $data['order'] = $order;
            return view('pay.success', $data)->with('success', $msg);
        }

        $msg = 'Your order not approved!';
        return redirect()->route('site.pay.fail', ['order' => $order->order_num])->with('danger', $msg);
    }
}

