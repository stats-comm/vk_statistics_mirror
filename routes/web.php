<?php

use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\MetricsController; 
use App\Http\Controllers\AuthController; 
use App\Http\Controllers\ForgotPasswordController;
 
use App\Http\Controllers\UserController;
use App\Http\Controllers\EmailController;
use App\Http\Controllers\Admin\AdminController; 
use App\Http\Controllers\JobController;
use App\Http\Controllers\TasksSheduleController; 

use App\Http\Middleware\DefineRoleMiddleware;
use App\Http\Middleware\NotVerifyed;

use Illuminate\Support\Facades\Route;
use PHPUnit\Framework\Attributes\Group;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

Route::get('/lending', [AuthController::class, 'ShowLending']) -> name('lending');
Route::get('/wellcome', [AuthController::class, 'ShowregisterFormWithCatalog']) -> name('wellcome');


Route::middleware(['auth'])->group(function () {
    Route::redirect('/', '/home', 301);
    Route::get('home', [MetricsController::class, 'index']) -> name('groups.index');    
    
    // Route::get('analytics', [MetricsController::class, 'analytics_index']) -> name('analytics_index');    
    Route::get('analytics', [AnalyticsController::class, 'index']) -> name('analytics_index');    
    
    Route::get('user/processing_info', [UserController::class, 'processing_info']) -> name('user.processing_info');    
    Route::get('user', [UserController::class, 'index']) -> name('user.index');

    Route::get('jobs', [jobController::class, 'index']) -> name('jobs.index');
    Route::delete('job/{id_job}/delete', [jobController::class, 'delete']) -> name('job.delete');

    // Route::get('tasks', [TasksSheduleController::class, 'index']) -> name('tasks.index');
    Route::post('tasks', [TasksSheduleController::class, 'tasks_update']) -> name('tasks.update');


    Route::post('user/add_timezone', [UserController::class, 'add_timezone']) -> name('user.add_timezone');
    Route::post('user/upd_info', [UserController::class, 'user_info_update']) -> name('user.update_info');    
    Route::post('user/upd_psw', [UserController::class, 'user_update_password']) -> name('user.upd_password');
    Route::delete('user/{id_user}/delete', [UserController::class, 'delete_user']) -> name('user.delete');

    Route::get('logout', [AuthController::class, 'logout']) -> name('logout');

    Route::middleware(['verified'])->group(function () {        
        Route::middleware(DefineRoleMiddleware::class)->group(function () {
            Route::get('admin', [AdminController::class, 'index']) -> name('admin.index');
            Route::post('admin/{id_user}/is_active', [AdminController::class, 'is_active']) -> name('admin.is_active');
            
            // позволяем удалять группы только пользователям с 
            Route::delete('groups/{id_group}/delete', [MetricsController::class, 'delete']) -> name('group.delete');
        }); 
        
        Route::post('groups', [MetricsController::class, 'store']) -> name('groups.store');
        Route::put('groups', [MetricsController::class, 'update']) -> name('groups.update');

    });

    Route::middleware(NotVerifyed::class)->group(function () {
        Route::get('/email/verify', [EmailController::class, 'index']) -> name('verification.notice');
        Route::post('/email/verification-notification', [EmailController::class, 'send_verif_message'])->middleware(['throttle:6,1'])->name('verification.send');
        Route::get('/email/verify/{id}/{hash}', [EmailController::class, 'verify_user'])->middleware(['signed'])->name('verification.verify');
    });
});

Route::middleware('guest')->group(function () {
    // Route::redirect('/', '/lending', 301);

    Route::redirect('/', '/login', 301);
    
    Route::get('/login', [AuthController::class, 'ShowLoginForm']) -> name('login');
    Route::post('/login', [AuthController::class, 'login']) -> name('login.store');

    Route::get('/register', [AuthController::class, 'ShowRegisterForm']) -> name('register');
    Route::post('/register', [AuthController::class, 'register']) -> name('register.store');    

    //сброс пароля
    Route::get('/forgot-password', [ForgotPasswordController::class, 'index']) -> name ('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'email']) -> name('password.email');    

    Route::get('/reset-password/{token}', function (string $token, Request $request) {
        $email = $request->query('email');
        return view('auth.reset-password', ['token' => $token, 'email' => $email]);
    })->name('password.reset');

    Route::post('/reset-password', [ForgotPasswordController::class, 'update']) -> name('password.update');    

    
});
