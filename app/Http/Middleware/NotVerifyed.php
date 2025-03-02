<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Notifications\UserNotification;

class NotVerifyed
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {   
        if ($request->user() && ! $request->user()->hasVerifiedEmail()) {
            return $next($request);
        }
        $request->user()->notify(new UserNotification("Ваш аккаунт уже подтвержден."));
        return redirect('/home');
    }
}
