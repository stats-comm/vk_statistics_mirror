<?php


namespace App\Http\Controllers\API;


use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

use App\Notifications\UserNotification;

use App\Models\User;


class APIAuthController extends BaseController
{
    public function profile (Request $request) {

        $validator = Validator::make($request->all(), [
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed|regex:/^\S*$/'
        ], [
            'email.required' => 'Поле Email обязательно для заполнения.',
            'email.email' => 'Введите корректный адрес электронной почты.',
            'email.unique' => 'Этот адрес электронной почты уже зарегистрирован.',
            'password.required' => 'Поле Пароль обязательно для заполнения.',
            'password.min' => 'Пароль должен содержать минимум 6 символов.',
            'password.confirmed' => 'Пароли не совпадают.',
            'password.regex' => 'Пароль не должен содержать пробелов.',
        ]);
        if ($validator->fails()) {
            return $this->sendError('Unauthorised.', ['error' => $validator->errors()], 422);
        }

        $user = auth('sanctum')->user();

        return $this->sendResponse($user, 'успех');
    }
}
