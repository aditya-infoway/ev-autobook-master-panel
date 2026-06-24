<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class AdminAuth
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        if (! Session::has('adminId')) {
            return redirect()->route('login.form')->withErrors(['Please login to access the dashboard.']);
        }

        return $next($request);
    }
}
