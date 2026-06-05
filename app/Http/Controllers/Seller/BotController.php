<?php

namespace App\Http\Controllers\Seller;

use App\Models\Bot;
use App\Http\Controllers\SellerController;
use App\Http\Requests\Seller\BotRequest;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BotController extends SellerController
{


    /**
     * @param Request $request
     * @return View|RedirectResponse
     */
    public function index(Request $request): View|RedirectResponse
    {
        // Load page component and modules
        $data = $this->loadPage();


        // Set aditional data
        $user = Auth::user();


        if (!$user->bot)
            return redirect()->route('seller.bot.create')->with('success', '');


        $data['bot'] = $user->bot;
        $data['user'] = $user;
        $data['alerts'] = $this->alerts();


        // component_data, modules_data
        return view('seller.bot.index', $data);
    }


    /**
     * @return View|RedirectResponse
     */
    public function edit(): View|RedirectResponse
    {
        // Load page component and modules
        $data = $this->loadPage();


        // Set aditional data
        $user = Auth::user();

        if (!$user->bot)
            return redirect()->route('seller.bot.create')->with('success', '');


        $data['user'] = $user;
        $data['bot'] = $user->bot;
        $data['alerts'] = $this->alerts();


        // component_data, modules_data
        return view('seller.bot.edit', $data);
    }


    /**
     * @param BotRequest $request
     * @return RedirectResponse
     */
    public function store(BotRequest $request): RedirectResponse
    {
        // Get request data
        $data = $request->only('currency', 'period');

        if ((integer) $data['period'] < (integer) Setting::get('bot.period', 60))
            $data['period'] = (integer) Setting::get('bot.period', 60);


        // Create object
        $user = Auth::user();
        $data['user_id'] = $user->id;
        Bot::create($data);


        return redirect()->route('seller.index')->with('success', 'Your request successfully submited. Please wait untill response.');
    }

    /**
     * @return View|RedirectResponse
     */
    public function create(): View|RedirectResponse
    {
        // Load page component and modules
        $data = $this->loadPage();


        // Set aditional data
        $user = Auth::user();


        if ($user->bot)
            return redirect()->route('seller.bot.index')->with('success', '');


        $data['user'] = $user;
        $data['alerts'] = $this->alerts();

        // component_data, modules_data
        return view('seller.bot.create', $data);
    }


    /**
     * @param BotRequest $request
     * @return RedirectResponse
     */
    public function update(BotRequest $request): RedirectResponse
    {
        // Get request data
        $data = $request->only('period');


        if ((integer) $data['period'] < (integer) Setting::get('bot.period', 60))
            $data['period'] = (integer) Setting::get('bot.period', 60);


        // Update object
        $user = Auth::user();
        $user->bot->update($data);


        return redirect()->route('seller.bot.edit')->with('success', 'Successfully Updated.');
    }

    /**
     * @return array
     */
    protected function alerts(): array
    {
        $result = [];
        $user = Auth::user();
        $now = Carbon::now();

        if ($user->cant('update', 'App\Models\Price')) {
            if (!$user->membershipService) {
                $msg = __('You can not prices any products until buy a service!');
            }
            elseif ($user->membershipService->end_at <= $now) {
                $msg = __('Your membership service expires at :end_at', ['end_at' => $user->membershipService->end_at]);
            }

            $result[] = [
                'text' => $msg,
                'type' => 'danger',
                'link' => route('seller.memberships.index'),
                'link_title' => __('Membership services'),
            ];
        }

        return $result;
    }

}
