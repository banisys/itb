<?php

namespace App\Http\Controllers\Seller;


use App\Events\UserLogEvent;
use App\Http\Controllers\SellerController;
use App\Lib\Traits\GetBannersTrait;
use App\Lib\Traits\GetModulesTrait;
use App\Models\SbBot;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use Illuminate\View\View;

/**
 * Class HomeController
 * @package App\Http\Controllers\Seller
 */
class HomeController extends SellerController
{
    use GetBannersTrait;
    use GetModulesTrait;


    /**
     * @param Request $request
     * @return View|JsonResponse
     */
    public function index(Request $request): JsonResponse|View
    {
        /***************************/
        $data = $this->loadPage();
        $user = Auth::user();
        $data['user'] = $user;
        $data['seller'] = $user->seller;
        $data['canViewSbProducts'] = SbBot::where('user_id', $user->id)
                ->where('state', 's')
                ->count() > 0;

        $route_name = Route::current()->getName();
        $data['route_name'] = $route_name;
        if ($request->ctrl && $request->ctrl === 'ajax.banners') {
            return response()->json([
                'modules' => $this->getBanners($data['cache_key'], $data['page']),
            ]);
        }
        return view('seller.index', $data);
    }

    /**
     * @return RedirectResponse
     */
    public function logout(): RedirectResponse
    {
        $current_user = Auth::user();

        // logout event
        event(new UserLogEvent('logout', $current_user));

        Auth::logout();

        return redirect()->route('site.index');
    }

    /**
     * url: seller/how-to
     *
     * @param Request $request
     * @return View
     */
    public
    function howTo(Request $request): View
    {
        // Load page component and modules
        $data = $this->loadPage($request, 'how-to');


        // component_data, modules_data
        return view('page', $data);
    }

    /**
     * url: seller/how-to-update-price
     *
     * @param Request $request
     * @return View
     */
    public
    function howToUpdatePrice(Request $request): View
    {
        // Load page component and modules
        $data = $this->loadPage($request, 'how-to-update-price');


        // component_data, modules_data
        return view('page', $data);
    }

    /**
     * url: seller/how-to-request-bot
     *
     * @param Request $request
     * @return View
     */
    public
    function howToRequestBot(Request $request): View
    {
        // Load page component and modules
        $data = $this->loadPage($request, 'how-to-request-bot');
        //dd($data['route']->getName());

        // component_data, modules_data
        return view('page', $data);
    }

    /**
     * url: seller/how-to-add-product
     *
     * @param Request $request
     * @return View
     */
    public
    function howToAddProduct(Request $request): View
    {
        // Load page component and modules
        $data = $this->loadPage($request, 'how-to-add-product');


        // component_data, modules_data
        return view('page', $data);
    }

    /**
     * @param Request $request
     * @return void
     */
    public
    function popupMessages(Request $request): void
    {
        $user = Auth::user();

        switch ($request->input('show')) {
            case 0:
                $request->session()->forget('show_popup_messages');
                break;
            case 1:
                if ($user->unreadAdminMessagesCount()) {
                    $request->session()->put('show_popup_messages', true);
                }
                break;
        }
    }


    /**
     * @param Request $request
     * @return View
     */
    public
    function pay(Request $request):View
    {
        // Load page component and modules
        $data = $this->loadPage();


        // component_data, modules_data
        return view('seller.pay.index', $data);
    }

}
