<?php

namespace App\Http\Middleware;

use Closure;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class Authenticate 
// extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     */
    
    public function handle(Request $request, Closure $next, $guard = null) {
        
        if (Auth::guard($guard)->guest()) {
            return $request->expectsJson() ? null : redirect()->route('login');
        }

        if (Auth::user() && !Auth::user()->is_active) {
            Auth::logout(); // Выход пользователя
            return redirect()->route('login')->with('message', 'Доступ запрещен!');
        }
        return $next($request);
    }


    protected function redirectTo(Request $request): ?string
    {
        return $request->expectsJson() ? null : route('login');
    }

}
