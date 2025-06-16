<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Exceptions\ErrorException;

use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Log;

use Illuminate\Support\Facades\Validator;

use Illuminate\Support\Facades\DB;
// use Illuminate\Support\Facades\Passwords;
use Illuminate\Support\Facades\Password;


use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\QueryException;
use App\Notifications\UserNotification;


class ForgotPasswordController extends Controller
{

    public function index () {
        return view("auth.forgot-password");
    }


    public function email (Request $request) {
        $user = null;

        $validated = Validator::make($request->all(), [            
                'login' => 'required|login|exists:users,email',
            ], 
            [
                'login.required' => 'Поле Email обязательно для заполнения.',
                'login.email' => 'Введите корректный адрес электронной почты.',
                'login.exists' => 'Адрес электронной почты не зарегестрирован.',
            ]   
        );
        
        $status = Password::sendResetLink(
            $request->only('login')
        );

        return $status === Password::RESET_LINK_SENT
            ? back()->with(['message' => __("Сообщение сброса пароля отправлено")])
            : back()->withErrors(['email' => __($status)]);
    
    }

}
