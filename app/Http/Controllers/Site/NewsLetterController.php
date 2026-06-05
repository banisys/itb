<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Http\Requests\Guest\NewsLetterRequest;
use App\Models\Subscriber;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\JsonResponse;

class NewsLetterController extends Controller
{

    /**
     * @param NewsLetterRequest $request
     * @return JsonResponse
     */
    public function store(NewsLetterRequest $request): JsonResponse
    {
        // Get request data
        $data = $request->only('email');

        if (Auth::check()) {
            $data['email'] = Auth::user()->email;
        }

        // Store
        if (Subscriber::where('email',  $data['email'])->count()) {
            return response()->json(['message' => 'شما قبلا در خبرنامه ثبت نام کرده اید!'], 200);
        } else {
            Subscriber::create($data);
        }

        return response()->json(['message' => 'ایمیل شما در خبرنامه ثبت گردید!'], 200);
    }

}
