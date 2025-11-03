<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
use App\Notifications\UserNotification;

class DefineRoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::user()->role_id === (2)) {
            return $next($request);  
        } else {
            return redirect('home');     
        };

        // elseif (Auth::user()->role_id === (3) && $request->route()->getActionName() === ("App\Http\Controllers\MetricsController@delete")) {
        //     $user->notify(new UserNotification("Статус аккаунта: DEMO, удалять записи запрещено!"));
        //     return redirect('home');
        // } 
        // elseif (Auth::user()->role === ('user') && $request->route()->getActionName() === ("App\Http\Controllers\MetricsController@delete")) {
        //     return $next($request);  
        // } else {
        //     return redirect('home');     
        // }    
    }
}
