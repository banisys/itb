<?php

namespace App\Http\Controllers\Site;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Session;


class TransactionController extends Controller
{

    /**
     * @return RedirectResponse
     */
    public function index(): RedirectResponse
    {
        if(auth()->check()) {
            return redirect()->route(auth()->user()->group.'.transactions.index');
        }

        Session::put('redirectAfterLogin', route('site.transactions.index'));

        return redirect()->route('login');
    }
}
