<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ReadController extends AdminController
{
    protected $route = 'admin.read';

    /**
     * @param Request $request
     * @return View|LengthAwarePaginator
     * @throws AuthorizationException
     */
    public function index(Request $request): View|LengthAwarePaginator
    {
        // Check authorization
        $this->authorize('view', ['App\Models\Digikala']);

        $categoryRemaining = DB::table('api_jobs')->where('queue', 'digikala-categories')->count();
        $productRemaining = DB::table('api_jobs')->where('queue', 'digikala-products')->count();
        $user = Auth::user();
        return view($this->route . '.index', compact('categoryRemaining', 'productRemaining','user'));
    }
}
