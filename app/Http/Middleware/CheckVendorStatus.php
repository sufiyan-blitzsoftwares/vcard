<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckVendorStatus
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
   public function handle($request, Closure $next)
{
    $user = auth()->user();

    // Only check for vendors
    if ($user->role_id == 3) {

        $status = optional($user->vendorProfile)->status ?? 0;

        // If NOT active → allow only dashboard
        if ($status == 0 && !$request->is('vendor/dashboard')) {
            return redirect('/vendor/dashboard')->with('error', 'Your account is not activated yet.');
        }
    }

    return $next($request);
}
}
