<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\SellerController;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;

class MyServiceController extends SellerController
{

    /**
     * @return LengthAwarePaginator|View
     */
    public function index(): LengthAwarePaginator|View
    {
        // Load page component and modules
        $data = $this->loadPage();


        // Set aditional data
        $user = Auth::user();


        $data['seller'] = $user->seller;


        // component_data, modules_data
        return view('seller.my-services.index', $data);
    }


}
