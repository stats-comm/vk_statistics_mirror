<?php

use App\Http\Controllers\MetricsController; 
use App\Http\Controllers\AuthController; 
use App\Http\Controllers\UserController; 

use App\Http\Middleware\DefineRoleMiddleware;

use Illuminate\Support\Facades\Route;
use PHPUnit\Framework\Attributes\Group;

Route::middleware('auth')->group(function () {
    Route::redirect('/', '/home', 301);

    Route::middleware(DefineRoleMiddleware::class)->group(function () {

        Route::get('admin', [UserController::class, 'admin']) -> name('admin.index');
        Route::post('admin/{id_user}/is_active', [UserController::class, 'is_active']) -> name('admin.is_active');
    
    }); 
    
    Route::get('home', [MetricsController::class, 'index']) -> name('groups.index');    
    
    Route::get('user', [UserController::class, 'index']) -> name('user.index');

    // Route::post('user/upd_info', [UserController::class, 'user_info_update']) -> name('user.update_info');
    // Route::get('user/upd_info', [UserController::class, 'user_info_update']) -> name('user.update_info');
    Route::get('user/upd_info', [UserController::class, 'user_info_update']) -> name('user.update_info');
    
    Route::post('user/upd_psw', [UserController::class, 'user_update_password']) -> name('user.upd_password');


    Route::delete('user/{id_user}/delete', [UserController::class, 'delete_user']) -> name('user.delete');

    Route::post('groups', [MetricsController::class, 'store']) -> name('groups.store');
    Route::put('groups', [MetricsController::class, 'update']) -> name('groups.update');

    Route::delete('groups/{id_group}/delete', [MetricsController::class, 'delete']) -> name('group.delete');

    Route::get('logout', [AuthController::class, 'logout']) -> name('logout');

});

Route::middleware('guest')->group(function () {
    Route::redirect('/', '/login', 301);
    // Route::redirect('/groups', '/login', 301);


    Route::get('/login', [AuthController::class, 'ShowLoginForm']) -> name('login');
    Route::post('/login', [AuthController::class, 'login']) -> name('login.store');


    Route::get('/register', [AuthController::class, 'ShowRegisterForm']) -> name('register');
    Route::post('/register', [AuthController::class, 'register']) -> name('register.store');    
});
