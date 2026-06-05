<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\SellerController;
use App\Models\Setting;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MembershipServiceController extends SellerController
{

    /**
     * @param Request $request
     * @return LengthAwarePaginator|View
     */
    public function index(Request $request): LengthAwarePaginator|View
    {
        list($col, $dir) = explode('|', $request->input('sort', 'end_at|desc'));
        $per_page = Setting::get('back.perpage', 20);


        $user = Auth::user();

        return $user->memberShipServices()
            ->orderBy($col, $dir)
            ->paginate($per_page);
    }


}
