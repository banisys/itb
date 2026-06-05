<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\SellerController;
use App\Models\Setting;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BannerServiceController extends SellerController
{

    /**
     * @param Request $request
     * @return LengthAwarePaginator
     */
    public function index(Request $request): LengthAwarePaginator
    {
        list($col, $dir) = explode('|', $request->input('sort', 'end_at|desc'));
        $per_page = Setting::get('back.perpage', 20);


        $user = Auth::user();

        return $user->bannerServices()
            ->with([
                'module.images',
                'module.moduleposition',
                'module.categories' => function ($query) {
                    $query->select('id', 'name');
                },
                'module.pages' => function ($query) {
                    $query->select('id', 'name');
                },
            ])
            ->orderBy($col, $dir)
            ->paginate($per_page);
    }


}
