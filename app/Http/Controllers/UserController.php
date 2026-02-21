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
use App\Notifications\UserNotification;
use App\Models\User;

use App\Repositories\UserRepository;

class UserController extends Controller
{   
    private $databaseName; 
    private $user; 
    private $notifications;

    public function __construct(        
        protected UserRepository $repository,
    )
    {
        $this->databaseName = env('DB_DATABASE');
        $this->user = Auth::user();
        $this->notifications = "";
    }
    
    public function index(){
        $user = Auth::user();
        $user_id = $user->id;
        
        $info_role = $this->repository->getAllUserInfo($user->role_id);

        

        dd($info_role);

        $notifications = $user->unreadNotifications;
        showNotifications();

        return view('user', [
            'user_info' => $info_role,
            'notifications' => $notifications,
            'selected_timezone' => $user->timezone,
        ]);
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

                $result_writing_posts = write_to_db("users", ["id" => $user_id], $data);
                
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

    public function processing_info () {
        return view('layouts.proc_info');
    }

    public function user_info_update (Request $request) {
        $user = auth()->user();
        $user_id = $user->id;

        try {

            // $access_token = session('access_token');
            $access_token = $request->access_token;

            $vk_user_id   = $request->user_id;
            
            Log::info('user_id: ' . $user_id . ' получены следующие параметры: ' . $access_token . "  " . $vk_user_id); 

            $parametrs = "fields=first_name,last_name,bdate,city,country&v=5.199";
            $response_account = connect_to_vk_api('users.get', $parametrs, $access_token, "CURLOPT_HTTPGET");

            //выполнить обработку ошибки 
            $response_account = json_decode($response_account[0]);            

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
            
            $result_writing_posts = write_to_db("users", ["id" => $user_id], $data);

            Log::info('Данные в БД записаны');

            $user->notify(new UserNotification("Аккаунт подключен!"));

            return redirect('home');
                
        } catch (ErrorException $error) {
            
            Log::error('user_id: ' . $user_id . '; Ошибка при записи токена ' . $error->getMessage()); // Логируем ошибку

            $user->notify(new UserNotification("Ошибка при записи токена."));

            return redirect('home')
                ->withInput();
        }
        

    }

    public function add_timezone(Request $request) {
        $user = Auth::user();
        if ($request->timezone != $user->timezone) {
            $user->timezone = $request->timezone;
            $user->save();
        }
        return redirect()->route('user.index'); 
    }
    public function delete_user (Request $request, $user_id) {
        $user = Auth::user();
        if ($user->id != $user_id && Auth::user()->role != '2') {
            $referer = $request->headers->get('referer');
            return redirect()->to($referer);
        }

        delete_user( $this->databaseName, $user_id );
        $user->notify(new UserNotification("юзер удален"));

        return redirect()->route('admin.index'); 
    }
}
