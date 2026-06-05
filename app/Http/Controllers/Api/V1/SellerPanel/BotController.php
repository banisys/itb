<?php

namespace App\Http\Controllers\Api\V1\SellerPanel;

use App\Models\Bot;
use App\Http\Controllers\SellerController;
use App\Http\Requests\Seller\BotRequest;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\Routing\ResponseFactory;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;

class BotController extends SellerController
{
    /**
     * @param Request $request
     * @return Application|ResponseFactory|Response
     */
    public function index(Request $request): Response|Application|ResponseFactory
    {
        $user = Auth::user();
        $website = $user->seller ? $user->seller->website : null;
        $data['botDetails'] = $user->bot;
        if ($data['botDetails']) {
            $data['botDetails']['period'] = $data['botDetails']['period'] / 60;
        }
        $data['website'] = $website;
        $data['alerts'] = $this->alerts();
        $data['canCreatePrice'] = $user->can('create', 'App\Models\Price');
        $data['ip'] = $_SERVER['SERVER_ADDR'] ?? '127.0.0.1';
        return response($data, 200);
    }

    /**
     * @return Application|Factory|View|RedirectResponse
     */
    public function edit(): View|Factory|RedirectResponse|Application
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

    public function store(BotRequest $request): Response|Application|ResponseFactory
    {
        $data = $request->only('currency', 'period');
        $data['period'] = $data['period'] * 60;
        if ((integer)$data['period'] < (integer)Setting::get('bot.period', 60))
            $data['period'] = (integer)Setting::get('bot.period', 60);
        $user = Auth::user();
        $data['user_id'] = $user->id;
        if (!$user->bot) {
            Bot::create($data);
            return response(['message' => 'درخواست شما با موفقیت ارسال شد. لطفا منتظر بمانید تا توسط کارشناس بررسی و تایید شود.'], 200);
        } else {
            return response(['message' => 'ربات برای شما ثبت شده!'], 403);
        }
    }


    /**
     * @param BotRequest $request
     * @return Application|ResponseFactory|Response
     */
    public function update(BotRequest $request): Response|Application|ResponseFactory
    {
        $data = $request->only('currency', 'period');
        $data['period'] = $data['period'] * 60;
        if ((integer)$data['period'] < (integer)Setting::get('bot.period', 60))
            $data['period'] = (integer)Setting::get('bot.period', 60);
        $user = Auth::user();
        if ($user->bot) {
            $user->bot->update($data);
            return response(['message' => ' با موفقیت بروزرسانی شد.'], 200);
        } else {
            return response(['message' => 'اطلاعات ربات شما یافت نشد!'], 403);
        }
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
            } elseif ($user->membershipService->end_at <= $now) {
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
