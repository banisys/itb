<?php

namespace App\Http\Controllers\Api\V1\SellerPanel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Seller\PasswordRequest;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\Routing\ResponseFactory;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * @param Request $request
     * @return ResponseFactory|Response
     */
    public function logout(Request $request): Response|ResponseFactory
    {
        $request->user()->currentAccessToken()->delete();
        return response(['message' => 'done'], 200);
    }

    /**
     * @return Application|ResponseFactory|Response
     */
    public function getToken(): Response|Application|ResponseFactory
    {
        $user = auth()->user();
        $token = $user->createToken('authToken')->plainTextToken;
        return response($token, 200);
    }
    ////AUTH///

    /**
     * @param PasswordRequest $request
     * @return ResponseFactory|Response
     */
    public function updatePassword(PasswordRequest $request): Response|ResponseFactory
    {
        $user = Auth::user();
        if (Hash::check($request->input('old_password'), $user->password)) {
            // Update new password
            $user->update([
                'password' => bcrypt($request->input('new_password'))
            ]);
            return response('رمز شما با موفقیت ویرایش شد!', 200);
        }
        $data =
            [
                'message' => 'The given data was invalid.',
                'errors' =>
                    [
                        'old_password' => ['پسورد کنونی وارد شده نامعتبر است!']
                    ]
            ];

        return response($data, 422);
    }
}
