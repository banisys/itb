<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\SellerController;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use App\Models\State;

class StoreController extends SellerController
{
    /**
     * @return View
     */
    public function edit(): View
    {
        // Load page component and modules
        $data = $this->loadPage();

        // Set aditional data
        $user = Auth::user();
        $states = State::pluckGroupCities();

        $data['user'] = $user;
        $data['seller'] = $user->seller;
        $data['states'] = $states;

        // component_data, modules_data
        return view('seller.store.edit', $data);
    }


    /**
     * @return RedirectResponse
     */
    public function view(): RedirectResponse
    {
        $user = Auth::user();

        $seller = $user->seller;

        if (!$seller->alias)
            return redirect()->route('seller.index')
                ->with('danger', 'Your store profile will be published after manager review.');

        return redirect()->route('site.seller', ['seller_alias' => $seller->alias]);
    }

}
