<?php

use App\Http\Controllers\MetricsController; 
use App\Http\Controllers\AuthController; 
use App\Http\Controllers\UserController; 

use App\Http\Middleware\DefineRoleMiddleware;
use App\Http\Middleware\NotVerifyed;

use Illuminate\Support\Facades\Route;
use PHPUnit\Framework\Attributes\Group;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use App\Notifications\UserNotification;
use Illuminate\Support\Facades\Auth;


Route::middleware(['auth'])->group(function () {
    Route::middleware(['verified'])->group(function () {

        Route::redirect('/', '/home', 301);

        Route::middleware(DefineRoleMiddleware::class)->group(function () {

            Route::get('admin', [UserController::class, 'admin']) -> name('admin.index');
            Route::post('admin/{id_user}/is_active', [UserController::class, 'is_active']) -> name('admin.is_active');

            Route::delete('user/{id_user}/delete', [UserController::class, 'delete_user']) -> name('user.delete');
        }); 
    
        Route::get('home', [MetricsController::class, 'index']) -> name('groups.index');    
        
        Route::post('groups', [MetricsController::class, 'store']) -> name('groups.store');
        Route::put('groups', [MetricsController::class, 'update']) -> name('groups.update');
        Route::delete('groups/{id_group}/delete', [MetricsController::class, 'delete']) -> name('group.delete');

        Route::get('user/processing_info', [UserController::class, 'processing_info']) -> name('user.processing_info');    
        Route::get('user', [UserController::class, 'index']) -> name('user.index');
        Route::post('user/upd_info', [UserController::class, 'user_info_update']) -> name('user.update_info');    
        Route::post('user/upd_psw', [UserController::class, 'user_update_password']) -> name('user.upd_password');
    });

    Route::middleware(NotVerifyed::class)->group(function () {
        Route::get('/email/verify', function () {
            $user = Auth::user();
            $notifications = $user->unreadNotifications;
            showNotifications();
            
            return view('auth.verify-email', [            
                'notifications' => $notifications,
            ]);
        })->name('verification.notice');
    
        Route::post('/email/verification-notification', function (Request $request) {
            $request->user()->sendEmailVerificationNotification();
            $request->user()->notify(new UserNotification("Ссылка для подтверждения отправлена!"));
    
            return back()->with('message', 'Ссылка для подтверждения отправлена на указанную почту!');
        })->middleware(['throttle:6,1'])->name('verification.send');
    
        Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
            $request->fulfill();
        
            return redirect('/home');
        })->middleware(['signed'])->name('verification.verify');
    });
    
    Route::get('logout', [AuthController::class, 'logout']) -> name('logout');
});




Route::middleware('guest')->group(function () {
    Route::redirect('/', '/login', 301);

    Route::get('/login', [AuthController::class, 'ShowLoginForm']) -> name('login');
    Route::post('/login', [AuthController::class, 'login']) -> name('login.store');

    Route::get('/register', [AuthController::class, 'ShowRegisterForm']) -> name('register');
    Route::post('/register', [AuthController::class, 'register']) -> name('register.store');    
});
