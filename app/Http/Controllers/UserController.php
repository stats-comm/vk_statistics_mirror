<?php

namespace App\Http\Controllers;


use App\Exceptions\ErrorException;

use Illuminate\Support\Facades\Crypt;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

use Illuminate\Http\Request;
use Mockery\Matcher\Not;

use App\Notifications\UserNotification;
use App\Models\User;

class UserController extends Controller
{   
    private $databaseName; 
    private $user; 
    private $notifications;

    public function __construct()
    {
        $this->databaseName = env('DB_DATABASE');
        $this->user = Auth::user();
        $this->notifications = "";
    }
    
    public function index(){
        $user = Auth::user();
        $user_id = $user->id;

        $notifications = $user->unreadNotifications;
        showNotifications();

        return view('user', [
            'notifications' => $notifications,
        ]);
    }


    public function admin(){
        $users = DB::table('users')
            ->whereNot('id', Auth::user()->id)
            ->get();
        
        return view('admin')
            ->with("users", $users);
        ;
    }

    public function is_active (Request $request, $user_id) {
        $next_val = !(DB::table('users')
                        ->where('id', $user_id)
                        ->first()->is_active);

        DB::table('users')
            ->where('id', $user_id)
            ->update(['is_active' => $next_val]);

        
        $this->user->notify(new UserNotification("Активность сменена"));

        $referer = $request->headers->get('referer');
        return redirect()->to($referer); 
    }


    public function user_update_password  (Request $request) {
        $user = auth()->user();
        $user_id = $user->id;


        try {
            $validation_response = Validator::make($request->all(), [
                'password'                  => 'required|string|min:6|confirmed|regex:/^\S*$/',
                'password_confirmation'     => 'required|string|min:6|regex:/^\S*$/'
                                        
            ], [
                'password.required' => 'Поле Пароль обязательно для заполнения.',
                'password.min' => 'Пароль должен содержать минимум 6 символов.',
                'password.confirmed' => 'Пароли не совпадают.',
                'password.regex' => 'Пароль не должен содержать пробелов.',
                'password_confirmation.required' => 'Поле Подтверждение пароля обязательно для заполнения.',
                'password_confirmation.min' => 'Подтверждение пароля должно содержать минимум 6 символов.',
                'password_confirmation.regex' => 'Подтверждение пароля не должно содержать пробелов.'
            ]);
            $validation_response->validate();
            
            if (Hash::check($request->password, $user->password)) {
                return redirect("user")
                    ->with(['message' => 'Новый пароль должен отличаться от старого!', "status" => 0]);
            } else {

                $data = [  
                    'password'          => bcrypt($request->password)
                ];

                $result_writing_posts = write_to_db("{$this->databaseName}.users", ["id", $user_id], $data);
                
                $user->notify(new UserNotification("Пароль обновлен."));

                return redirect('user');        
            }

        } catch (ValidationException $ValidErrors) { 
            
            return redirect("user")
                    ->with(['name_page' => 'user'])
                    ->withErrors($ValidErrors->errors())
                    ->withInput();

        } catch (ErrorException $error) {             
            Log::error('user_id: ' . $user_id . '; Ошибка при записи пароля ' . $error->getMessage()); // Логируем ошибку
            
            $user->notify(new UserNotification("Ошибка при записи пароля."));
            return redirect('user');   
        }
    }

    public function user_info_update  (Request $request) {
        $user = auth()->user();
        
        $url = $_SERVER['REQUEST_URI'];
        $hashPos = strpos($url, '#');
        if ($hashPos !== false) {
            $hash = substr($url, $hashPos + 1);
            parse_str($hash, $params);
    
            $accessToken = isset($params['access_token']) ? $params['access_token'] : null;
            $userId = isset($params['user_id']) ? $params['user_id'] : null;
    
            if ($accessToken && $userId) {
                // Логируем полученные данные
                Log::info("Access Token: {$accessToken}, User ID: {$userId}");
    
                $user->notify(new UserNotification("Данные извлечены и запсаны в лог!"));

            }
        } else {
            
            Log::info("url: {$url}");

            $user->notify(new UserNotification("Какая-то ошибка извлечения данных."));

        }

        return redirect('home');

        dd($request);

        try {
            $validation_response = Validator::make($request->all(), [
                'token' => 'required|string|regex:/^[a-f0-9]{32,100}$/|unique:tokens,token',
            
            ], [
                'token.required'    => 'Поле Токен обязательно для заполнения.',
                'token.string'      => 'Токен должен быть строкой.',
                'token.regex'       => 'Токен должен содержать не менее 32 символа, состоящих из цифр и букв a-f.',
                'token.unique'      => 'Токен должен быть уникальным. Этот токен уже существует.',
                'token.min'         => 'Токен должен содержать минимум 32 символа.',
                'token.max'         => 'Токен не должен превышать 100 символа.'
            ]);
            $validation_response->validate();
            
            $access_token = str_replace('https://oauth.vk.com/blank.html#access_token=', '', $request->vk_access_token);
            $parametrs = "fields=first_name,last_name,bdate,city,country&v=5.131";
            $response_account = connect_to_vk_api('users.get', $parametrs, $access_token);
            $response_account = json_decode($response_account[0]);

            // dd($response_account->response[0]);
            

            $vk_user_id = strval($response_account->response[0]->id);
            $bdate = $response_account->response[0]->bdate;
            $bdate = date('Y-m-d', strtotime($bdate));
            $FIO = $response_account->response[0]->first_name . " " . $response_account->response[0]->last_name;

            $data = [  
                'name'              => $FIO,
                'vk_access_token'   => Crypt::encrypt(json_encode($access_token)),
                'bdate'             => $bdate,
                'vk_user_id'        => $vk_user_id
            ];
            
            $result_writing_posts = write_to_db("{$this->databaseName}.users", ["id", $user_id], $data);
            
            $user->notify(new UserNotification("Данные обновлены!"));

            return redirect('home');
                
        } catch (ValidationException $ValidErrors) { 
            
            return redirect("user")
                ->with(['name_page' => 'user'])
                ->withErrors($ValidErrors->errors())
                ->withInput();
    
        } catch (ErrorException $error) {
            
            Log::error('user_id: ' . $user_id . '; Ошибка при записи токена ' . $error->getMessage()); // Логируем ошибку

            $user->notify(new UserNotification("Ошибка при записи токена."));

            return redirect('home')
                ->withInput();
        }
        

    }

    public function delete_user (Request $request, $user_id) {



        if (Auth::user()->id != $user_id && Auth::user()->role != 'admin') {
            $referer = $request->headers->get('referer');
            return redirect()->to($referer);
        }

        DB::table("{$this->databaseName}.groups")
            ->where('user_id', $user_id)
            ->orderBy('id')
            ->chunk(100, function (Collection $groups){
                
                foreach ($groups as $group) {
        
                    DB::table("{$this->databaseName}.posts")
                        ->where('group_id', $group->id)
                        ->delete();
                    
                    DB::table("{$this->databaseName}.groups")
                        ->where('id', $group->id)
                        ->delete(); 

                    }
        });

        Auth::logout();

        DB::table("{$this->databaseName}.users")
            ->where('id', $user_id)
            ->delete();

        return view('auth.login');
    }
}
