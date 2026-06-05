<?php

namespace App\Http\Controllers\User;

use App\Events\UserLogEvent;
use App\Http\Controllers\UserController;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Lib\Traits\GetActiveSellersCountTrait;

/**
 * Class HomeController
 * @package App\Http\Controllers\User
 */
class HomeController extends UserController
{

    use GetActiveSellersCountTrait;

    /**
     * @return View|LengthAwarePaginator
     */
    public function index(): View|LengthAwarePaginator
    {
        // Load page component and modules
        $data = $this->loadPage();

        // Set aditional data
        $user = Auth::user();

        // Alerts
        $alerts = [];
        if (!$user->city)
        {
            $alerts[] = ['text' => __('Please complete your information!'), 'type' => 'danger'];
        }

        $data['alerts'] = $alerts;
        $data['user'] = $user;
        $data['active_sellers_count'] = $this->GetActiveSellersCount();

        // component_data, modules_data
        return view('user.index', $data);
    }


    /**
     * @return RedirectResponse
     */
    public function logout(): RedirectResponse
    {
        $user = Auth::user();

        // logout event
        event(new UserLogEvent('logout', $user));

        Auth::logout();

        return redirect()->route('site.index');
    }

    /**
     * @param Request $request
     * @return void
     */
    public function popupMessages(Request $request): void
    {
        print_r($request->all());
    }

}
