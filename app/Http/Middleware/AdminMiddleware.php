<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Please log in to access the administration portal.');
        }

        if (!auth()->user()->isAdmin() && !auth()->user()->isStaff()) {
            return redirect()->route('home')->with('error', 'Access denied. Administrator privileges required.');
        }

        return $next($request);
    }
}
