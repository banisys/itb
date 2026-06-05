<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\UserController;
use App\Http\Requests\User\PasswordRequest;
use App\Http\Requests\User\UserRequest;
use App\Lib\Traits\MakeBreadcrumbTrait;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use App\Models\State;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\View\View;

/**
 * Class ProfileController
 * @package App\Http\Controllers\User
 */
class ProfileController extends UserController
{

    use MakeBreadcrumbTrait;

    /**
     * Show profile edit form
     * url:     user/profile
     *
     * @return View
     */
    public function edit(): View
    {
        $user = Auth::user();


        // Load page component and modules
        $data = $this->loadPage();


        // Set aditional data
        $states = State::pluckGroupCities();


        $data['states'] = $states;
        $data['user'] = $user;


        // component_data, modules_data
        return view('user.profile.edit', $data);
    }

    /**
     * @param UserRequest $request
     * @return RedirectResponse
     */
    public function update(UserRequest $request): RedirectResponse
    {
        // Get request data
        $data = $request->only('name', 'gender', 'birth_date', 'mobile', 'city_id');

        $user = Auth::user();

        // Update user info
        $user->update($data);

        return redirect()->route('user.index')->with('success', 'Successfully Updated.');
    }


    /**
     * @return  View|LengthAwarePaginator
     */
    public function password(): View|LengthAwarePaginator
    {
        // Load page component and modules
        $data = $this->loadPage();

        $data['route'] = Route::current();
        $data['breadcrumb'] = $this->makeBreadcrumbFromArray([
            ['icon' => 'home', 'link' => route('site.index'), 'title' => 'آی تی بازار'],
            ['name' => 'داشبورد', 'link' => route('seller.index'), 'title' => 'کنترل پنل کاربر'],
            ['name' => 'تغییر رمز', 'link' => route('seller.password.edit')],
        ]);

        // component_data, modules_data
        return view('user.profile.password', $data);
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

            return redirect()->route('user.index')->with('success', 'Password Successfully Changed.');
        }

        return redirect()->route('user.password.edit')->with('danger', 'Invalid Old Password!');
    }

}
