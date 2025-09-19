<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Exceptions\ErrorException;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\QueryException;
use App\Notifications\UserNotification;


class AuthController extends Controller
{
    public function ShowLending () {
        return view('guest.lending');
    }

    // remove to login controller 
    public function ShowLoginForm () {
        return view('auth.login');
    }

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
        $validator -> validate();

        if ($validator->fails()) {
            return redirect("register")
                ->with(['name_page' => 'Авторизация'])
                ->withErrors($validator)
                ->withInput();
        }
        
        $credentials = $request->only('login', 'password');
        if (auth('web')->attempt($credentials)) {
            return redirect()->route('groups.index');
        }
        return redirect("login")
            ->with(['message' => 'Неверный логин или пароль.', 'status' => 0])
            ->withInput();
    }

    public function logout () {
        auth('web') -> logout();

        return redirect("/");
    }

    public function ShowRegisterForm () {
        return view('auth.register');
    }

    public function ShowregisterFormWithCatalog () {
        return view('guest.register');
    }

    public function register (Request $request) {
        $user = null;

        try {
            $validation_response = Validator::make($request->all(), [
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
            $validation_response->validate();

            $login = $request->login;
            // $name  = $request->name;
            // $surname  = $request->surname;
            // $FI = "$surname $name";
            $role = $request->rate;
            $exist_user = DB::table('users')
                            ->where('login', $login)->get();

            if (count($exist_user) > 0) {
                throw new ErrorException("User_exist");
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

            // return redirect()->route('verification.notice');
            return redirect("/");

        } catch (ValidationException $ValidErrors) {
            
            return redirect("register")
                    ->with(['name_page' => 'Регистрация'])
                    ->withErrors($ValidErrors->errors())
                    ->withInput();

        } catch (QueryException $error) {

            Log::error('Ошибка при регистрации: ' . $error->getMessage()); // Логируем ошибку

            return redirect("register")
            ->with(['name_page' => 'Регистрация', 'message' => 'Ошибка при регистрации.'])
            ->withInput();

        } catch (ErrorException $error) {

            if ($error->getMessage() == 'VK_User_exist') {
                return redirect("register")
                        ->with(['name_page' => 'Регистрация', 'message' => 'Пользователь с таким логином уже существует!'])
                        ->withInput();
            }

            Log::error('Неизвестная ошибка: ' . $error->getMessage()); 

            return redirect("register")
                        ->with(['name_page' => 'Регистрация', 'message' => 'Неизвестная ошибка.'])
                        ->withInput();
        } 
    }
    
    


}
