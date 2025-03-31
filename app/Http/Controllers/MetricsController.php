<?php

namespace App\Http\Controllers;

use App\Exceptions\ErrorException;
use DateTime;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\Contracts\Encryption\DecryptException;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Auth;

use Symfony\Component\Routing\Matcher\RedirectableUrlMatcherInterface;

use App\Jobs\ProcessVkMetrics;
use App\Notifications\UserNotification;
use App\Models\User;

use function Laravel\Prompts\error;

class MetricsController extends Controller
{
    private $databaseName; 

    public function __construct()
    {
        $this->databaseName = env('DB_DATABASE');
    }

    public function index()
    {        
        $user = Auth::user();

        $user_id = $user->id;
        DB::connection();

        $groups = get_users_group($user_id);
        // $groups = DB::select("select 
	    //                         *
        //                     from {$this->databaseName}.vk_groups_metrics 
        //                     left join {$this->databaseName}.groups ON ({$this->databaseName}.vk_groups_metrics.group_id = {$this->databaseName}.groups.id) 
        //                     where user_id = ?;", [$user_id]);

        $message = session('message');
        $valid_groups = [];

        foreach ($groups as $group) {
            if (!in_array(null, (array)$group, true)) {
                $valid_groups[] = $group; 
            } else {
                $message = $message . ' Есть некорректные записи. Обновите группы!';
            };
        }  
        show_defects();
        $notifications = $user->unreadNotifications;
        showNotifications();
        
        return view('groups', [
            'groups'        => $valid_groups,
            'notifications' => $notifications,
        ]);
    }

    public function analytics_index () {
        $user = Auth::user();
        $user_id = $user->id;
        
        $groups = DB::select("select 
	                            *
                            from {$this->databaseName}.vk_groups_metrics 
                            left join {$this->databaseName}.groups ON ({$this->databaseName}.vk_groups_metrics.group_id = {$this->databaseName}.groups.id) 
                            where user_id = ?;", [$user_id]);

        $valid_groups = [];
        foreach ($groups as $group) {
            if (!in_array(null, (array)$group, true)) {
                $valid_groups[] = (array) $group; 
            };
        }  

        $sorted_groups = [];        
        foreach ($valid_groups as $metrics) {
            if (array_key_exists($metrics['name'], $sorted_groups)) {
                if (!array_key_exists($metrics['date_day_metrics'], $sorted_groups[$metrics['name']])) {
                    $sorted_groups[$metrics['name']][$metrics['date_day_metrics']] = $metrics;
                }
            } else {
                $sorted_groups[$metrics['name']] = [$metrics['date_day_metrics'] => $metrics];
            }
        }
        show_defects();
        $notifications = $user->unreadNotifications;
        showNotifications();
        
        return view('analytics', [
            'groups'        => $sorted_groups,
            'notifications' => $notifications,
        ]);
    }

    // добавить новую группу 
    public function store(Request $request)
    {
        $id_record_group = 0;
        $user = Auth::user();
        $user_id = $user->id;

        $users_groups = get_users_group($user_id);

        if ($user->allowed_count_groups != 0 && $user->allowed_count_groups <= count($users_groups)) {

            $user->notify(new UserNotification("Допущен лимит по количеству групп"));

            return redirect('home');
                // ->with(['message' => 'Допущен лимит по количеству групп', 'status' => 0]);          
        
        }
            
        try {
            $validation_response = Validator::make($request->all(), [
                // 'name_group' => 'required|string|min:1|max:255|regex:/^[\p{L}\d\s\-]+$/u',
                'url_group' => 'required|url|max:2083',
                'date' => 'required|integer|min:1',

            ], [
                // 'name_group.required'   => "Поле 'Имя группы' обязательно для заполнения.",
                // 'name_group.string'     => "Поле 'Имя группы' должно содержать строку.",
                // 'name_group.min'        => "Поле 'Имя группы' должно содержать как минимум 1 символ.",
                // 'name_group.max'        => "Поле 'Имя группы' не должно превышать 255 символов.",
                // 'name_group.regex'      => "Поле 'Имя группы' может содержать только буквы, цифры, пробелы, дефисы и подчеркивания.",
                'url_group.required'    => "Поле 'URL группы' обязательно для заполнения.",
                'url_group.url'         => "Поле 'URL группы' должно содержать корректный URL.",
                'url_group.max'         => "Поле 'URL группы' не должно превышать 2083 символов.",
                'date.required'         => "Поле 'Дни' обязательно для заполнения.",
                'date.integer'          => "Поле 'Дни' должно быть числом.",
            ]);


            $validation_response->validate();
            $url_group = '1' . $request->url_group;

            if (strpos($url_group, 'https') ==  false) {
                $vk_group_id = $request->url_group;
            } else {
                $vk_group_id = str_replace("1https://vk.com/", "", $url_group);
            }
            
            // DecryptException ++
            $vk_access_token    = Crypt::decrypt($user->vk_access_token);
            $vk_access_token    = json_decode($vk_access_token, true);
            // DecryptException --

            // Проверим существование переданной группы
            
            $parametrs          = "group_id=$vk_group_id&v=5.199";
            $info_bygroup       = connect_to_vk_api("groups.getById", $parametrs, $vk_access_token);
            $info_bygroup       = json_decode($info_bygroup[0]);
            
            if (isset($info_bygroup->response) && isset($info_bygroup->response->groups)) {
                $info_bygroup = $info_bygroup->response->groups[0]; 

                $vk_group_name  = $info_bygroup->name;
                $link           = $request->url_group;
                $vk_group_id    = $info_bygroup->id;
                $screen_name    = $info_bygroup->screen_name;
                $is_closed      = $info_bygroup->is_closed;

                $group_data = [
                    'name'          => $vk_group_name, 
                    'link'          => $link, 
                    'vk_group_id'   => $vk_group_id, 
                    'screen_name'   => $screen_name, 
                    'is_closed'     => $is_closed
                ];
                
                $id_record_group = write_to_db("{$this->databaseName}.groups", ['vk_group_id' => $vk_group_id], $group_data);

            } else {
                $error_code = $info_bygroup->error->error_code; 
                if ($error_code == 5) {
                    $user->notify(new UserNotification("Ответ вк: токен не авторизирован. Попробуйте его сменить."));
                    return redirect('home');
                } elseif ($error_code == 100) {
                    $user->notify(new UserNotification("Группы с таким ид не существует, проверьте корректность ссылки."));
                    return redirect('home');
                } else {
                    $user->notify(new UserNotification("Произошла нефиксирванная ошибка обмена. Разработчки уведомлен."));
                    return redirect('home');
                };
            }
            //                         $vk_group_id, $vk_access_token, $id_group,        $user_id, $interval_days
            ProcessVkMetrics::dispatch($screen_name, $vk_access_token, $id_record_group, $user_id, $request->date); 
            $user->notify(new UserNotification("Задача поставлена"));
            
            return redirect('home');

        } catch (ValidationException $error) {

            foreach ($error->errors() as $er) {
                $user->notify(new UserNotification($er[0]));
            }

            return redirect('home');
        
        } catch (DecryptException $error) {
            // Ошибка декодирования:
            
            Log::error('user_id: ' . $user_id . '; Ошиббка декодирования: ' . $error->getMessage());

            $user->notify(new UserNotification("Ошибка расшифровки токена. Попробуйте обновить токен доступа."));
            
            return redirect('home');
        
        } catch (ErrorException $error) {

            // foreach ($error->errors() as $er) {
            //     $user->notify(new UserNotification($er[0]));
            // }

            Log::error('user_id: ' . $user_id . '; ' . $error->getMessage() . '; url_group: ' . $request->url_group); // Логируем ошибку
 
            $user->notify(new UserNotification("Ошибка при записи группы"));

            return redirect('home')
                ->withInput();
        }
    }

    
    // обновить все группы
    public function update()
    {
        $user = Auth::user();
        
        try {
            $user_id = $user->id;
        
            $users_groups = get_users_group($user_id);

            if (count($users_groups) == 0) {

                $user->notify(new UserNotification("У вас нет добавленных групп."));

                return redirect('home');
            }

            // DecryptException ++ 
            $vk_access_token    = DB::table("{$this->databaseName}.users")
                ->where('id', $user_id)->first()->vk_access_token;

            $vk_access_token    = Crypt::decrypt($vk_access_token);
            $vk_access_token    = json_decode($vk_access_token, true);
            // DecryptException --

            foreach ($users_groups as $group) {
                $now_group = DB::table("{$this->databaseName}.groups")
                                ->where('id', $group->group_id)
                                ->first();

                $id_record_group    = $now_group->id; 
                $screen_name        = $now_group->screen_name;
                $interval_days      = $group->time_interval_days;
                
                //                          $screen_name, $vk_access_token, $id_group, $user_id, $interval_days
                ProcessVkMetrics::dispatch($screen_name, $vk_access_token, $id_record_group, $user_id, $interval_days); 

            }

            $user->notify(new UserNotification("Задача обновления поставлена"));

            return redirect('home');

        } catch (DecryptException $error) {
            // Ошибка декодирования:
            
            Log::error('user_id: ' . $user_id . '; Ошиббка декодирования: ' . $error->getMessage());

            $user->notify(new UserNotification("Ошибка расшифровки токена. Попробуйте обновить токен доступа."));
            return redirect('home');
        
        } catch (ErrorException $error) {

            Log::error('user_id: ' . $user_id . '; Неизвестная ошибка: ' . $error->getMessage()); // Логируем ошибку

            $user->notify(new UserNotification("Неизвестная ошибка."));

            return redirect('home')
                ->withInput();
        
        }
    }

    // удалить группу
    public function delete($id_group)
    {
        DB::table("{$this->databaseName}.vk_groups_metrics")->where('group_id', $id_group)->delete();

        $user = Auth::user();
        $user->notify(new UserNotification("Метрики удалены"));
        return redirect('home');
    }
}
