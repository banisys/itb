<?php

namespace App\Http\Controllers\Seller;

use App\Models\Bank;
use App\Http\Controllers\SellerController;
use App\Models\Membership;
use App\Models\Setting;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class MembershipController extends SellerController
{

    /**
     * @param Request $request
     * @return LengthAwarePaginator|View
     */
    public function index(Request $request): LengthAwarePaginator|View
    {
        // Load page component and modules
        $data = $this->loadPage();

        // Set aditional data
        list($col, $dir) = explode('|', $request->input('sort', 'id|asc'));
        $per_page = Setting::get('back.perpage', 20);

        $memberships = Membership::where('status', 'p')
            ->orderBy($col, $dir)
            ->paginate($per_page);

        $data['memberships'] = $memberships;
        $data['banks'] = Bank::where('status', 'p')->get();


        // component_data, modules_data
        return view('seller.memberships.index', $data);
    }


}
