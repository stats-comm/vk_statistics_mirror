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
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'login' => 'required|email',
            'password' => 'required|string|min:6|regex:/^\S*$/',
        ], [
            'login.required' => 'Логин обязателен для заполнения.',
            'login.email' => 'Логин должен быть в формате электронной почты.',
            'password.required' => 'Пароль обязателен для заполнения.',
            'password.string' => 'Пароль должен быть строкой.',
            'password.min' => 'Пароль должен содержать не менее 6 символов.',
            'password.regex' => 'Пароль не должен содержать пробелов.',
        ]);
        if ($validator->fails()) {
            return $this->sendError('Error validation.', ['error' => $validator->errors()], 422);
        }

        $user = User::where('email', $request->login)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return $this->sendError('Аутентификация не выполнена.', ['error' => "Неверно указан логин или пароль."], 401);
        }

        $success[0]['token'] = $user->createToken('MyApp')->plainTextToken;
        $success[0]['name'] = $user->name;
        return $this->sendResponse($success, 'Аутентификация прошла успешно.');
    }

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|unique:users,email',
            'gender' => 'required|in:male,female',
            'password' => 'required|string|min:6|confirmed|regex:/^\S*$/'
        ], [
            'email.required' => 'Поле Email обязательно для заполнения.',
            'email.email' => 'Введите корректный адрес электронной почты.',
            'email.unique' => 'Этот адрес электронной почты уже зарегистрирован.',
            
            'gender.required' => 'Поле gender обязательно для передачи.',
            'gender.in' => 'Возможные варианты: male или female',

            'password.required' => 'Поле Пароль обязательно для заполнения.',
            'password.min' => 'Пароль должен содержать минимум 6 символов.',
            'password.confirmed' => 'Пароли не совпадают.',
            'password.regex' => 'Пароль не должен содержать пробелов.',
        ]);
        if ($validator->fails()) {
            return $this->sendError('Unauthorised.', ['error' => $validator->errors()], 422);
        }

        $user = User::create([
            'name' => $request->email,
            'login' => $request->email,
            'email' => $request->email,
            'gender' => $request->gender,
            'role_id' => 3,
            'password' => Hash::make($request->password)
        ]);

        event(new Registered($user));

        $user->notify(new UserNotification("Вам на почту было выслно сообщение, подтвердите вашу почту, по указанной в нем ссылке."));
        $user->notify(new UserNotification("Повторно выслать сообщение вы можете в разделе меню -> Настройки"));

        $success[0]['token'] = $user->createToken('MyApp')->plainTextToken;
        $success[0]['name'] = $user->name;

        return $this->sendResponse($success, 'Аутентификация прошла успешно.');
    }


    public function logout(Request $request)
    {
        auth('sanctum')->user()->currentAccessToken()->delete();

        return $this->sendResponse([], 'Вы успешно вышли из системы.');
    }

}
