<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\SellerController;
use App\Http\Requests\Seller\PasswordRequest;
use App\Http\Requests\Seller\UserRequest;
use App\Lib\Traits\MakeBreadcrumbTrait;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use App\Models\State;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\View\View;

/**
 * Class ProfileController
 * @package App\Http\Controllers\Seller
 */
class ProfileController extends SellerController
{

    use MakeBreadcrumbTrait;

    /**
     * how profile edit form
     * url:     seller/profile
     *
     * @return View
     */
    public function edit(): View
    {
        abort(403);

        // Load page component and modules
        $data = $this->loadPage();


        // Set aditional data
        $states = State::pluckGroupCities();

        $data['states'] = $states;
        $data['user'] = Auth::user();


        // component_data, modules_data
        return view('seller.profile.edit', $data);
    }

    /**
     * @param UserRequest $request
     * @return RedirectResponse
     */
    public function update(UserRequest $request): RedirectResponse
    {
        abort(403);

        // Get request data
        $data = $request->only('name', 'gender', 'birth_date');


        $user = Auth::user();


        // Update user info
        $user->update($data);


        return redirect()->route('seller.profile.edit')->with('success', 'Successfully Updated.');
    }


    /**
     * @return View
     */
    public function password(): View
    {
        // Load page component and modules
        $data = $this->loadPage();

        $data['route'] = Route::current();
        $data['breadcrumb'] = $this->makeBreadcrumbFromArray([
            ['icon' => 'home', 'link' => route('site.index'), 'title' => 'آی تی بازار'],
            ['name' => 'داشبورد', 'link' => route('seller.index'), 'title' => 'کنترل پنل فروشنده'],
            ['name' => 'تغییر رمز', 'link' => route('seller.password.edit')],
        ]);

        // component_data, modules_data
        return view('seller.profile.password', $data);
    }

    /**
     * @param PasswordRequest $request
     * @return RedirectResponse
     */
    public function updatePassword(PasswordRequest $request): RedirectResponse
    {
        $user = Auth::user();

        if (Hash::check($request->input('old_password'), $user->password))
        {
            // Update new password
            $user->update([
                'password' => bcrypt($request->input('new_password'))
            ]);

            return redirect()->route('seller.index')->with('success', 'Password Successfully Changed.');
        }

        return redirect()->route('seller.password.edit')->with('danger', 'Invalid Old Password!');
    }

}
