<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$guards): Response
    {
        // Check if admin is authenticated first
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.pendaftaran');
        }
        
        // Check if web user is authenticated
        if (Auth::guard('web')->check()) {
            return redirect()->route('pendaftaran');
        }

        return $next($request);
    }
}
