<?php


namespace App\Http\Controllers\API;


use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\DB;

use App\Notifications\UserNotification;

use App\Models\User;


class APIAuthController extends BaseController
{
    public function login (Request $request) {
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
            return $this->sendError('Unauthorised.', ['error'=>$validator->errors()]);
        }

        if(Auth::attempt(['email' => $request->email, 'password' => $request->password])){ 
            $user = Auth::user(); 
            $success['token'] =  $user->createToken('MyApp')->plainTextToken; 
            $success['name'] =  $user->name;
   
            return $this->sendResponse($success, 'Аутентификация прошла успешно.');
        } 
        else{ 
            return $this->sendError('Unauthorised.', ['error'=>"Аутентификация не выполнена."]);
        } 
    }

    public function register (Request $request) {
            $validator = Validator::make($request->all(), [
                'login'                     => 'required|email|unique:users,email',
                'password'                  => 'required|string|min:6|confirmed|regex:/^\S*$/',
                'password_confirmation'     => 'required|string|min:6|regex:/^\S*$/'
                                        
            ], [
                'login.required' => 'Поле Email обязательно для заполнения.',
                'login.email' => 'Введите корректный адрес электронной почты.',
                'login.unique' => 'Этот адрес электронной почты уже зарегистрирован.',
                'password.required' => 'Поле Пароль обязательно для заполнения.',
                'password.min' => 'Пароль должен содержать минимум 6 символов.',
                'password.confirmed' => 'Пароли не совпадают.',
                'password.regex' => 'Пароль не должен содержать пробелов.',
                'password_confirmation.required' => 'Поле Подтверждение пароля обязательно для заполнения.',
                'password_confirmation.min' => 'Подтверждение пароля должно содержать минимум 6 символов.',
                'password_confirmation.regex' => 'Подтверждение пароля не должно содержать пробелов.'
            ]);
            $validator->validate();
            if ($validator->fails()) {
                return redirect("register")
                    ->with(['name_page' => 'Авторизация'])
                    ->withErrors($validator)
                    ->withInput();
            }

            $login = $request->login;
            $role = $request->rate;
            $exist_user = DB::table('users')
                            ->where('login', $login)->get();

            if (count($exist_user) > 0) {
                // такой юзер уже есть
            }

            $user = User::create([
                'name'              => $login,
                'login'             => $login,
                'email'             => $login,
                'role_id'           => $role,
                'password'          => bcrypt($request['password']),
            ]);
            
            auth('web') -> login($user);

            event(new Registered($user));

            $user->notify(new UserNotification("Вам на почту было выслно сообщение, подтвердите вашу почту, по указанной в нем ссылке."));
            $user->notify(new UserNotification("Повторно выслать сообщение вы можете в разделе меню -> Настройки"));

    }

}
