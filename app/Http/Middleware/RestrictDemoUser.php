<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Notifications\UserNotification;
use NotificationService;

class RestrictDemoUser
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
         $user = auth()->user();

        if ($user && $user->role_id == 8) {
            $restrictedRoutes = [
                'user.upd_password',    //обновление пароля
                // 'user.processing_info', //обновление данных через вк апи
                // 'user.update_info',     //обновление данных через вк апи Ч2
                'user.delete',          //удаление пользователя

            ];

            // Проверка по имени маршрута
            if (in_array($request->route()->getName(), $restrictedRoutes)) {
                $success = NotificationService::notifyOnce($user, new UserNotification("Эта функция недоступна в демо-режиме."));
                return redirect()->back();
            }
        }

        return $next($request);
    }
}
