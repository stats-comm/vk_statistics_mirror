<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EmailController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\MetricsController;
use App\Http\Controllers\PublicDocumentsController;
use App\Http\Controllers\TasksSheduleController;
use App\Http\Controllers\UserController;

use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\PaymentController;

use App\Http\Middleware\DefineRoleMiddleware;
use App\Http\Middleware\NotVerifyed;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->to('/home', 301); // 302, чтобы сбросить кэш 301
    }

    return redirect()->to('/landing', 301);
});

Route::get('/landing', [AuthController::class, 'ShowLanding'])->name('landing');

// документация
Route::get('/PublicOfferta', [PublicDocumentsController::class, 'PublicOfferta'])->name('PublicOfferta');
Route::get('/UsersAgreement', [PublicDocumentsController::class, 'UsersAgreement'])->name('UsersAgreement');
Route::get('/FAQs', [PublicDocumentsController::class, 'FAQs'])->name('FAQs');

Route::middleware(['auth', 'restrict.demo'])->group(function () {

    Route::get('home', [MetricsController::class, 'index'])->name('groups.index');

    Route::get('analytics', [AnalyticsController::class, 'index'])->name('analytics_index');

    Route::get('user', [UserController::class, 'index'])->name('user.index');
    Route::get('user/processing_info', [UserController::class, 'processing_info'])->name('user.processing_info');     // Обновление данных учетки через ВК апи
    Route::post('user/upd_info', [UserController::class, 'user_info_update'])->name('user.update_info');              // Обновление данных учетки через ВК апи. Запись токена уже из вк
    Route::post('user/add_timezone', [UserController::class, 'add_timezone'])->name('user.add_timezone');             // Обновление временной зоны аккаунта
    Route::post('user/upd_psw', [UserController::class, 'user_update_password'])->name('user.upd_password');          // Обновление пароля юзера
    Route::delete('user/{id_user}/delete', [UserController::class, 'delete_user'])->name('user.delete');              // Удаление аккаунта

    // Route::post('tasks', [TasksSheduleController::class, 'tasks_update']) -> name('tasks.update');                      // Обновление расписания задач

    Route::get('logout', [AuthController::class, 'logout'])->name('logout');

    Route::middleware(['verified'])->group(function () {
        Route::middleware(DefineRoleMiddleware::class)->group(function () {   // доступ к админке только админам
            Route::get('admin', [AdminController::class, 'index'])->name('admin.index');
            Route::post('admin/{id_user}/is_active', [AdminController::class, 'is_active'])->name('admin.is_active');
            Route::get('admin/get_token', [AdminController::class, 'get_token'])->name('admin.get_token');            // Получить токен (для ручных тестов новых апи запросов) For admin

        });

        Route::post('/groups/search', [MetricsController::class, 'search'])->name('groups.search');
        Route::post('groups', [MetricsController::class, 'store'])->name('groups.store');
        Route::delete('groups/{id_group}/delete', [MetricsController::class, 'delete'])->name('group.delete');

        
        // user payments & subscriotions
        Route::get('/subscriptions', [SubscriptionController::class, 'index'])->name('subscriptions.index');
        Route::post('/subscriptions/order', [SubscriptionController::class, 'index'])->name('subscriptions.index');
        
        Route::post('/payments/robokassa/result', [PaymentController::class, 'store'])->name('payment.store');
        Route::get('/payments/robokassa/success', [PaymentController::class, 'success'])->name('payment.success');
        Route::get('/payments/robokassa/fail', [PaymentController::class, 'fail'])->name('payment.fail');

    });

    Route::middleware(NotVerifyed::class)->group(function () {
        Route::get('/email/verify', [EmailController::class, 'index'])->name('verification.notice');
        Route::post('/email/verification-notification', [EmailController::class, 'send_verif_message'])->middleware(['throttle:6,1'])->name('verification.send');
        Route::get('/email/verify/{id}/{hash}', [EmailController::class, 'verify_user'])->middleware(['signed'])->name('verification.verify');
    });
});

Route::middleware('guest')->group(function () {

    Route::get('/wellcome', [AuthController::class, 'ShowRegisterForm'])->name('wellcome');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');    // регистрация

    Route::get('/login', [AuthController::class, 'ShowLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store'); // авторизация

    // сброс пароля
    Route::get('/forgot-password', [ForgotPasswordController::class, 'index'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'email'])->name('password.email');

    Route::get('/reset-password/{token}', function (string $token, Request $request) {
        $email = $request->query('email');

        return view('auth.reset-password', ['token' => $token, 'email' => $email]);
    })->name('password.reset');

    Route::post('/reset-password', [ForgotPasswordController::class, 'update'])->name('password.update');
});
