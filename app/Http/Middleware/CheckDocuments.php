<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

class CheckDocuments
{
    /**
     * Handle an incoming request.
     *
     * @param Request $request
     * @param Closure $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next): mixed
    {
        $user = $request->user();

        if (!$user) {
            return redirect('/');
        }

        if($user->seller && $user->id > 1) {
            $documents = $user->documents()
                ->select('type')
                ->whereIn('status', ['p', 'a'])
                ->where(function ($query) {
                    $query->where('type', 'national_card')
                        ->orWhere('type', 'address_document');
                })
                ->take(2)
                ->groupBy('type')
                ->get();

            if(count($documents) != 2) {
                if (!in_array(Route::current()->getName(), [
                    $user->group . '.verify.index',
                    $user->group . '.verify',
                    $user->group . '.logout',
                    $user->group . '.documents.store',
                    $user->group . '.documents.image',
                ])) {
                    return redirect('/' . $user->group . '/verify');
                }
            }
        }

        return $next($request);
    }

}
