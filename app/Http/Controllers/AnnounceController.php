<?php

namespace App\Http\Controllers;

use App\Models\Announce;
use App\Http\Middleware\CheckActive;
use App\Http\Middleware\CheckForceLogout;
use App\Http\Middleware\CheckLockDashboard;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Class AnnounceController
 * @package App\Http\Controllers
 */
class AnnounceController extends Controller
{

    /**
     * FavoriteController constructor.
     */
    public function __construct()
    {
        $this->middleware(['auth', CheckForceLogout::class, CheckActive::class, CheckLockDashboard::class]);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        $product_id = (int)$request->input('product_id', null);
        $user = Auth::user();

        if (Announce::where('user_id', $user->id)->count() > 100) {
            return response()->json(['message' => 'لطفا سعی کنید تعدادی از کالاها را از لیست اطلاع رسانی ها حذف کنید!'], 500);
        }

        if (!Announce::where('user_id', $user->id)->where('product_id', $product_id)->count()) {
            Announce::create([
                'user_id' => $user->id,
                'product_id' => $product_id,
            ]);
        }

        return response()->json([], 200);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function destroy(Request $request): JsonResponse
    {
        $user = Auth::user();
        Announce::where('user_id', $user->id)
            ->where('product_id', $request->announce)
            ->delete();

        return response()->json([], 200);
    }

}
