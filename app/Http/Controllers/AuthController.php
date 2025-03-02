<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Exceptions\ErrorException;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\QueryException;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Collection;


class AuthController extends Controller
{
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

    public function register (Request $request) {
        $user = null;

        try {
            $validation_response = Validator::make($request->all(), [
                'email'                     => 'required|email|unique:users,email',
                'password'                  => 'required|string|min:6|confirmed|regex:/^\S*$/',
                'password_confirmation'     => 'required|string|min:6|regex:/^\S*$/'
                                        
            ], [
                'email.required' => 'Поле Email обязательно для заполнения.',
                'email.email' => 'Введите корректный адрес электронной почты.',
                'email.unique' => 'Этот адрес электронной почты уже зарегистрирован.',
                'password.required' => 'Поле Пароль обязательно для заполнения.',
                'password.min' => 'Пароль должен содержать минимум 6 символов.',
                'password.confirmed' => 'Пароли не совпадают.',
                'password.regex' => 'Пароль не должен содержать пробелов.',
                'password_confirmation.required' => 'Поле Подтверждение пароля обязательно для заполнения.',
                'password_confirmation.min' => 'Подтверждение пароля должно содержать минимум 6 символов.',
                'password_confirmation.regex' => 'Подтверждение пароля не должно содержать пробелов.'
            ]);
            $validation_response->validate();

            $email = $request->email;
            $name  = $request->name;
            $surname  = $request->surname;
            $FI = "$surname $name";
            // $access_token = str_replace('https://oauth.vk.com/blank.html#access_token=', '', $request->vk_access_token);
            // if ($access_token == $request->vk_access_token) {
            //     throw new ErrorException("Invalid_vk_token");
            // }
            // $parametrs = "fields=first_name,last_name,bdate,city,country&v=5.131";
                        
            // $response_account = connect_to_vk_api('users.get', $parametrs, $access_token);
                
            // $vk_api_request = json_decode($response_account[0]); 
            
            // if (isset($vk_api_request->error)) {
            //     dd($vk_api_request->error);
            //     //            throw new ErrorException("");
            // } elseif (!isset($vk_api_request->response)) {
            //     dd("Something went wrong.");
            //     //            throw new ErrorException("");
            // }
            
            // $vk_user_id = strval($vk_api_request->response[0]->id);
            // $FI = $vk_api_request->response[0]->first_name . " " . $vk_api_request->response[0]->last_name;
            // $bdate = $vk_api_request->response[0]->bdate;
            // $bdate = date('Y-m-d', strtotime($bdate));

            $exist_user = DB::table('users')
                            ->where('login', $email)->get();

            if (count($exist_user) > 0) {
                throw new ErrorException("User_exist");
            }


            $user = User::create([
                'name'              => $FI,
                'login'             => $email,
                'email'             => $email,
                'password'          => bcrypt($request['password']),
                'allowed_count_groups' => 1, // разрешенное количество групп
            ]);
            
            auth('web') -> login($user);

            event(new Registered($user));
            return redirect()->route('verification.notice');
            // return redirect()->route('home'); 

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
