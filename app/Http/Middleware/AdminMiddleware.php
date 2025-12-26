<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, $role)
{
    if (!auth()->check()) {
        return redirect('/login');
    }

    $userRole = auth()->user()->role;

   
    if ($userRole !== $role) {

       
        if ($userRole === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        
        return redirect()->route('dashboard');
    }

    return $next($request);    
}

}
