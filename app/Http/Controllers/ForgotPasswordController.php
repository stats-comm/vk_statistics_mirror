<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Exceptions\ErrorException;

use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
// use Illuminate\Support\Facades\Passwords;
use App\Notifications\CustomResetPasswordNotification;

use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\QueryException;
use App\Notifications\UserNotification;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Facades\Hash;

class ForgotPasswordController extends Controller
{

    public function index () {
        return view("auth.forgot-password");
    }


    public function email (Request $request) {
        $user = null;

        $validated = Validator::make($request->all(), [            
                'login' => 'required|email|exists:users,email',
            ], 
            [
                'login.required' => 'Поле Email обязательно для заполнения.',
                'login.email' => 'Введите корректный адрес электронной почты.',
                'login.exists' => 'Адрес электронной почты не зарегестрирован.',
            ]   
        );

        if ($validated->fails()) {
            return redirect()->back()->withErrors($validated)->withInput();            
        }
        
        $user = User::where('email', $request->login)->first();

        if ($user) {
            $token = Password::createToken($user);
            $user->notify(new CustomResetPasswordNotification($token));
            return back()->with(['message' => __("Сообщение сброса пароля отправлено")]);
        }

        return back()->withErrors(['email' => __("Не удалось отправить сообщение сброса пароля")]);

    }

    public function update (Request $request)  {
        $validated = Validator::make($request->all(), [
                'login'                     => 'required|email|exists:users,email',
                'token' => 'required',
                'password'                  => 'required|string|min:6|confirmed|regex:/^\S*$/',
                'password_confirmation'     => 'required|string|min:6|regex:/^\S*$/'
                                        
            ], [
                'login.required' => 'Поле Email обязательно для заполнения.',
                'login.email' => 'Введите корректный адрес электронной почты.',
                'login.exists' => 'Адрес электронной почты не зарегестрирован.',
                'token.required' => 'Не верный токен доступа.',
                'password.required' => 'Поле Пароль обязательно для заполнения.',
                'password.min' => 'Пароль должен содержать минимум 6 символов.',
                'password.confirmed' => 'Пароли не совпадают.',
                'password.regex' => 'Пароль не должен содержать пробелов.',
                'password_confirmation.required' => 'Поле Подтверждение пароля обязательно для заполнения.',
                'password_confirmation.min' => 'Подтверждение пароля должно содержать минимум 6 символов.',
                'password_confirmation.regex' => 'Подтверждение пароля не должно содержать пробелов.'
        ]);
        
        if ($validated->fails()) {
            return redirect()->back()->withErrors($validated)->withInput();            
        }

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill([
                    'password' => Hash::make($password)
                ])->setRememberToken(Str::random(60));

                $user->save();

                event(new PasswordReset($user));
            }
        );

        return $status === Password::PASSWORD_RESET
                ? redirect()->route('login')->with('message', __("пароль успешно обновлен"))
                : back()->withErrors(['email' => [__($status)]]);
    }



}
