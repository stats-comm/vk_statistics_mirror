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

class UserController extends Controller
{
    
    private $databaseName; 
    
    public function __construct()
    {
        $this->databaseName = env('DB_DATABASE');
    }
    
    public function index(){
        return view('user');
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
        // dd($user_id);
        $next_val = !(DB::table('users')
                        ->where('id', $user_id)
                        ->first()->is_active);

        DB::table('users')
            ->where('id', $user_id)
            ->update(['is_active' => $next_val]);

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

                return redirect("user")
                    ->with(['message' => 'Пароль обновлен!', "status" => 1]);
        
            }

        } catch (ValidationException $ValidErrors) {
            
            return redirect("user")
                    ->with(['name_page' => 'user'])
                    ->withErrors($ValidErrors->errors())
                    ->withInput();

        } catch (ErrorException $error) {             
            Log::error('user_id: ' . $user_id . '; Ошибка при записи пароля ' . $error->getMessage()); // Логируем ошибку

            return redirect('group.index')
                    ->with(['message' => "Ошибка при записи пароля", 'status' => 0]);
        }
    }

    public function user_info_update  (Request $request) {
        $user = auth()->user();
        $user_id = $user->id;

        try {
    
            $access_token = str_replace('https://oauth.vk.com/blank.html#access_token=', '', $request->vk_access_token);
            $parametrs = "fields=first_name,last_name,bdate,city,country&v=5.131";
            // dd($access_token);     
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
            
            // dd($data);

            $result_writing_posts = write_to_db("{$this->databaseName}.users", ["id", $user_id], $data);
            
            // dd($result_writing_posts);
            
            return redirect('group.index')
                    ->with(['message' => 'данные пользователя обновлены!', 'status' => 1]);

        } catch (ErrorException $error) {

            // dd($result_posts->error->error_msg);
             
            Log::error('user_id: ' . $user_id . '; Ошибка при записи токена ' . $error->getMessage()); // Логируем ошибку

            return redirect('group.index')
                    ->with(['message' => "Ошибка при записи токена", 'status' => 0]);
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
