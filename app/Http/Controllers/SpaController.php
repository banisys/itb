<?php

namespace App\Http\Controllers;

use App\Http\Middleware\CheckAdmin;
use App\Lib\Traits\ControllerAdminCrmTrait;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;


class SpaController extends Controller
{

    use ControllerAdminCrmTrait;

    protected $model;
    protected $route;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware(['auth', CheckAdmin::class]);
    }

    /**
     * @param Request $request
     * @return View
     */
    public function home(Request $request): View
    {
        $now = now();
        $now->subSeconds(12 * 60 * 60);
        $apiToken = Session::get('api_token', null);
        $apiTokenAT = $request->user()->api_token_at;

        if (!$apiToken || !$apiTokenAT || ($apiToken && $apiTokenAT && $apiTokenAT->format('Y-m-d H:i:s') < $now) ||
            hash('sha256', $apiToken) !== $request->user()->api_token) {
            $apiToken = Str::random(80);
            Session::put('api_token', $apiToken);

            $request->user()->forceFill([
                'api_token' => hash('sha256', $apiToken),
                'api_token_at' => Carbon::now(),
            ])->save();
        }

        return view('admin.spa', ['apiToken' => $apiToken]);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function init(Request $request): JsonResponse
    {
        $user = Auth::user();
        if (!$user) {
            abort(403);
        }

        return $this->AdminSpaInit($request);
    }

}
