<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\SellerController;
use App\Models\Module;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;
use App\Models\Page;
use App\Models\State;
use App\Models\Setting;
use App\Models\BannerService;
use App\Helpers\ModuleHelper;
use Illuminate\Http\Request;

class BannerController extends SellerController
{

    /**
     * @param Request $request
     * @return LengthAwarePaginator|View
     */
    public function index(Request $request): View|LengthAwarePaginator
    {
        // Load page component and modules
        $data = $this->loadPage();


        // Set aditional data
        list($col, $dir) = explode('|', $request->input('sort', 'id|asc'));
        $q = $request->input('q', null);
        $status = $request->input('status', null);
        $per_page = Setting::get('back.perpage', 20);
        $user = Auth::user();

        $bannerservices = BannerService::with(['module.images'])
            ->where('user_id', $user->id)
            ->where(function ($query) use ($q) {
                if ($q !== null) {
                    if (stripos($q, 'id:') === 0) {
                        $query->where('id', '=', (int)substr($q, 3));
                    } else {
                        $query
                            ->orWhere('title', 'like', '%' . $q . '%');
                    }
                }
            })
            ->where(function ($query) use ($status) {
                if ($status !== null) {
                    $module_ids = array_map(function ($m) {
                        return $m['id'];
                    }, Module::where('status', $status)->get()->toArray());

                    $query->whereIn('module_id', $module_ids);
                }
            })
            ->orderBy($col, $dir)
            ->paginate($per_page);


        if ($request->wantsJson()) {
            return $bannerservices;
        }


        $data['bannerservices'] = $bannerservices;


        // component_data, modules_data
        return view('seller.banners.index', $data);
    }

    /**
     * @return Application|Factory|View
     */
    public function edit(): View|Factory|Application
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

        /* TEST *
        dd($user);
        /* TEST */


        // Load page modules
        $modules_data = ModuleHelper::getAll($component_data['page'], $route);


        // component_data, modules_data
        return view('seller.profile.edit', $component_data, $modules_data);
    }

    /**
     * @param Request $request
     * @return void
     */
    public function update(Request $request)
    {
        /* TEST */
        dd($request->all());
        /* TEST */
    }

}
