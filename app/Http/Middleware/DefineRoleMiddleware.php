<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class DefineRoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        
        if (Auth::user()->role === ('admin')) {
            return $next($request);  
        } else {
            return redirect('home');     
        }    

        // if (Auth::user()->role === ('user')) {
        //     if ($request->is('groups') || $request->routeIs('groups.index')) {
        //         return $next($request);  
        //     }
        //     return redirect('groups'); 
        // } elseif (Auth::user()->role === ('admin')) {
        //     // dd('Middleware admin');
        //     return redirect()->route("admin.index");    
        // }
    }
}
