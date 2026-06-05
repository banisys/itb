<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Redirector;

/**
 * Class CheckSeller
 * @package App\Http\Middleware
 */
class CheckSeller
{

    protected array $except = [
        'seller/logout',
    ];

    /**
     * @param $request
     * @param Closure $next
     * @return mixed
     */
    public function handle($request, Closure $next): mixed
    {
        $user = $request->user();

        if (!$this->inExceptArray($request)) {
            if (!$user) {
                return redirect('/');
            } elseif (!$user->agreement) {
                return redirect('/terms-of-service');
            }
        }

        $group = $user->group;
        switch ($user->role_id) {
            case 2:
                break;
            case 3:
            default:
                return redirect('/' . $group);
        }

        return $next($request);
    }

    /**
     * @param $request
     * @return bool
     */
    protected function inExceptArray($request): bool
    {
        foreach ($this->except as $except) {
            if ($except !== '/') {
                $except = trim($except, '/');
            }

            if ($request->fullUrlIs($except) || $request->is($except)) {
                return true;
            }
        }

        return false;
    }

}
