<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\SellerController;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;
use App\Models\Page;
use App\Models\State;
use App\Models\Setting;
use App\Models\Payment;
use App\Models\Category;
use App\Helpers\ModuleHelper;
use Illuminate\Http\Request;

class PaymentController extends SellerController
{

    /**
     * @param Request $request
     * @return LengthAwarePaginator|View
     */
    public function index(Request $request): LengthAwarePaginator|View
    {
        // Get route
        $route = Route::current();

        // get cache_key
        $cache_key = url()->full();

        // Load page component
        $component_data = Cache::remember($cache_key, 900, function () use ($route) {
            // Load page
            $page = Page::where('route_uri', '=', 'seller')->first();


            // Return
            return [
                'page' => $page,
            ];
        });

        if (!$component_data)
            abort(404);

        // Load aditional data with no cache
        list($col, $dir) = explode('|', $request->input('sort', 'id|asc'));
        $q = $request->input('q', null);
        $status = $request->input('status', null);
        $per_page = Setting::get('back.perpage', 20);

        $payments = Payment::where(function ($query) use($q) {
            if ($q !== null) {
                if (stripos($q, 'id:') === 0)
                {
                    $query->where('id', '=', (int) substr($q, 3));
                }
                else
                {
                    $query
                        ->orWhere('name', 'like', '%' . $q . '%')
                        ->orWhere('owner', 'like', '%' . $q . '%')
                        ->orWhere('account_no', 'like', '%' . $q . '%')
                        ->orWhere('card_no', 'like', '%' . $q . '%');
                }
            }
        })
            ->where(function ($query) use($status) {
                if ($status !== null) {
                    $query->where('status', '=', $status);
                }
            })
            ->where('status', 'p')
            ->orderBy($col, $dir)->paginate($per_page);


        if ($request->wantsJson()) {
            return $payments;
        }

        $component_data['payments'] = $payments;
        $component_data['categories'] = Category::get()->toTree();

        // Load page modules
        $modules_data = ModuleHelper::getAll($component_data['page'], $route);

        // component_data, modules_data
        return view('seller.payments.index', $component_data, $modules_data);
    }

    /**
     * @return LengthAwarePaginator|View
     */
    public function edit(): LengthAwarePaginator|View
    {
        // Get route
        $route = Route::current();

        // get cache_key
        $cache_key = url()->full();

        // Load page component
        $component_data = Cache::remember($cache_key, 900, function () use ($route) {
            // Load page
            $page = Page::where('route_uri', '=', 'seller')->first();

            // Return
            return [
                'page' => $page,
            ];
        });

        if (!$component_data)
            abort(404);

        // Load aditional data with no cache
        // todo
        $user = Auth::user();
        $profile = $user;
        $component_data['profile'] = $profile;

        $states = State::pluckGroupCities();
        $component_data['states'] = $states;

        // Load page modules
        $modules_data = ModuleHelper::getAll($component_data['page'], $route);

        // component_data, modules_data
        return view('seller.profile.edit', $component_data, $modules_data);
    }
}
