<?php

namespace App\Http\Controllers;

use App\Exceptions\ErrorException;
use App\ViewModels\GroupsViewModel;
use DateTime;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\Contracts\Encryption\DecryptException;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;

use Symfony\Component\Routing\Matcher\RedirectableUrlMatcherInterface;

use App\Jobs\ProcessVkMetrics;
use App\Jobs\ProcessVkDemographics;
use Illuminate\Support\Facades\Queue;


use App\Notifications\UserNotification;
use NotificationService;

use App\Models\User;
use App\Models\Job;
use App\Models\ScheduledJobsLog;

use function Laravel\Prompts\error;

class MetricsController extends Controller
{
    private $databaseName; 

    public function __construct()
    {
        $this->databaseName = env('DB_DATABASE');
    }   

    // перейти на страницу управления группами 
    public function index()
    {        
        // $user = Auth::user();
        // $user_id = $user->id;
            
        // // 1 смысловая нагрузка
        // show_defects();
        // $notifications = $user->unreadNotifications;
        // showNotifications();

        // // 2 смысловая нагрузка
        // $groups = get_users_group($user_id);
        // foreach ($groups as $group) {
        //     if ($group->group_id == null) {
        //         unset($groups[0]);    
        //     }    
        // }

        // // 3 смысловая нагрузка
        // $user_shedule = get_user_shedule($user->id);
        // $list_shedule = [];
        // foreach ($user_shedule as $group) {
        //     $name_group = $group->name;
        //     $time_shedules = (json_decode($group->update_shedule));
            
        //     // $list_shedule[$name_group]['allowed_refresh_rate'] = $group->allowed_refresh_rate;
        //     $list_shedule[$name_group]['link'] = $group->link;
        //     foreach ($time_shedules as $time) {
        //         $db_time = Carbon::createFromFormat('H:i', $time);
        //         $user_time = $db_time->copy()->setTimezone($user->timezone)->format('H:i');

        //         $list_shedule[$name_group]['times'][$time] = $user_time;
        //     }
        // }

        // // 4 смысловая нагрузка
        // $ScheduledJobsLog = ScheduledJobsLog::query()
        //         ->leftJoin('groups', 'groups.id', '=', 'scheduled_jobs_log.group_id')
        //         ->where("user_id", $user_id)
        //         ->whereNotIn('status', ['pending', "new"])
        //         ->select('scheduled_jobs_log.*', 'groups.name', 'groups.link')
        //         ->orderByRaw('shedule_for DESC')
        //         ->get()
        //         ->toArray();
        // foreach ($ScheduledJobsLog as $key=>$once_shedule) {
        //     $ScheduledJobsLog[$key]['user_updated_at'] = Carbon::parse($once_shedule["updated_at"])->setTimezone($user->timezone);
        //     $ScheduledJobsLog[$key]['user_shedule_for'] = Carbon::parse($once_shedule["shedule_for"])->setTimezone($user->timezone);
        
        // }

        // // ВьюМодель
        // return view('groups', [
        //     'groups'        => $groups,
        //     'notifications' => $notifications,
        //     "allowed_number_days" => $user->get_allowed_number_days(),
            
        //     'list_shedule' => $list_shedule,
        //     'selected_timezone' => $user->timezone,
        //     'allowed_refresh_rate' => $user->get_allowed_refresh_rate(),
        //     "ScheduledJobsLog" => $ScheduledJobsLog,
        // ]);

        show_defects();

        $ViewModel =  new GroupsViewModel(auth()->user());

        return view('groups', $ViewModel->toArray());
    }

    // добавить новую группу 
    public function store(Request $request)
    {
            
        $id_group = 0;
        $user = Auth::user();
        $user_id = $user->id;
    
        $users_groups = get_users_group($user_id);

        if ($user->allowed_count_groups != 0 && $user->allowed_count_groups <= count($users_groups)) {
            $success = NotificationService::notifyOnce($user, new UserNotification("Допущен лимит по количеству групп"));
            return redirect('home');
        }
            
        try {
            $validation_response = Validator::make($request->all(), [
                'url_group' => 'required|url|max:2083',
                'date' => 'required|integer|min:1',
            ], [
                'url_group.required'    => "Поле 'URL группы' обязательно для заполнения.",
                'url_group.url'         => "Поле 'URL группы' должно содержать корректную ссылку.",
                'url_group.max'         => "Поле 'URL группы' не должно превышать 2083 символов.",
                'date.required'         => "Поле 'Дни' обязательно для заполнения.",
                'date.integer'          => "Поле 'Дни' должно быть числом.",
            ]);
            if ($request->take_demographics == "No" || !$request->has("take_demographics")) {
                $takeDemographics = false;
            } else {
                $takeDemographics = true;
            }

            $validation_response->validate();
            $url_group = $request->url_group;

            if (strpos($url_group, 'https://vk.com/') !== false || strpos($url_group, 'http://vk.com/') !== false) {
                $parsed_url = parse_url($url_group);
                $path = $parsed_url['path'];
                $vk_group_id = ltrim($path, '/');
            } else {
                $vk_group_id = $url_group;
            }
            
            $vk_access_token    = Crypt::decrypt($user->vk_access_token);
            $vk_access_token    = json_decode($vk_access_token, true);
            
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
                
                $id_group = write_to_db("{$this->databaseName}.groups", ['vk_group_id' => $vk_group_id], $group_data);

            } else {
                $error_code = $info_bygroup->error->error_code; 
                if ($error_code == 5) {
                    NotificationService::notifyOnce($user, new UserNotification("Ответ вк: токен не авторизирован. Попробуйте его сменить."));
                    return redirect('home');
                } elseif ($error_code == 100) {
                    NotificationService::notifyOnce($user, new UserNotification("Группы с таким ид не существует, проверьте корректность ссылки."));
                    return redirect('home');
                } else {
                    NotificationService::notifyOnce($user, new UserNotification("Произошла нефиксирванная ошибка обмена."));
                    return redirect('home');
                };
            }

            $allowed_number_days = $user->get_allowed_number_days();
            $days = (int)($request->date) >= $allowed_number_days ? $allowed_number_days: (int)$request->date;

            $date_end = date('Y-m-d');
            $date_start = date('Y-m-d', strtotime($date_end . " - $days days"));
            
            // присвоение пользователю группы
            $date_for_users_groups = [
                "group_id" => $id_group,
                "user_id" => $user_id,
                "date_start" => $date_start,
                "date_end" => $date_end,
                "given_number_days" => $days,
                "update_shedule" => json_encode(["22:00"]),
            ];
            write_users_group(env("DB_DATABASE"), $date_for_users_groups);

            // по  идее дальше стоит проверить обновлены ли данные по этим группам
            // демография
            if ($takeDemographics) {
                $job = new ProcessVkDemographics($screen_name, $vk_access_token, $id_group, $user_id);
                $now_job_id = Queue::connection(config('queue.connection'))->pushOn("demographics", $job);
                // dispatch_sync($job);
                // dd("after");

                DB::table("jobs") 
                    ->where("id", $now_job_id)
                    ->update(["user_id" => $user_id]);
                NotificationService::notifyOnce($user, new UserNotification("Задача сбора демографии подписчиков поставлена."));
            }
            // основные метрики 
            //проверяем поставлена ли задача
            $queueExist = Job::exists($user_id, $id_group, "metrics");            
            if (!$queueExist) {

                $job = new ProcessVkMetrics($screen_name, $vk_access_token, $id_group, $user_id, $days);
                $now_job_id = Queue::connection(config('queue.connection'))->pushOn("metrics", $job);
                // dispatch_sync($job);
                DB::table("jobs") 
                    ->where("id", $now_job_id)
                    ->update(["user_id" => $user_id]);
                NotificationService::notifyOnce($user, new UserNotification("Задача сбора метрик поставлена"));
            } else {
                NotificationService::notifyOnce($user, new UserNotification("Задача сбора метрик уже стоит"));
            } 
        } catch (ValidationException $error) {

            foreach ($error->errors() as $er) {
                NotificationService::notifyOnce($user, new UserNotification($er[0]));
            }
        } catch (DecryptException $error) {
            del_vk_token($user);
            Log::error('user_id: ' . $user_id . '; Ошиббка декодирования: ' . $error->getMessage());
            NotificationService::notifyOnce($user, new UserNotification("Ошибка расшифровки токена. Попробуйте обновить токен доступа."));

        } catch (ErrorException $error) {
            Log::error('user_id: ' . $user_id . '; ' . $error->getMessage() . '; url_group: ' . $request->url_group); // Логируем ошибку
            NotificationService::notifyOnce($user, new UserNotification("Ошибка при записи группы"));
        } finally {
            return redirect('home');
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
                NotificationService::notifyOnce($user, new UserNotification("У вас нет добавленных групп."));
                return redirect('home');
            }

            $vk_access_token    = Crypt::decrypt($user->vk_access_token);
            $vk_access_token    = json_decode($vk_access_token, true);

            foreach ($users_groups as $group) {
                $days = $user->get_allowed_number_days();

                $now_group = DB::table("{$this->databaseName}.groups")
                                ->where('id', $group->group_id)
                                ->first();

                $id_group    = $now_group->id; 
                $screen_name        = $now_group->screen_name;

                $queueExist = Job::exists($user_id, $id_group, "metrics");            
                if($queueExist) {
                    NotificationService::notifyOnce($user, new UserNotification("Задача сбора метрик группы $screen_name уже стоит"));
                    continue;
                } 

                $job = new ProcessVkMetrics($screen_name, $vk_access_token, $id_group, $user_id, $days);
                $now_job_id = Queue::connection(config('queue.default'))->pushOn("metrics",$job);
                // dispatch_sync($job);
                DB::table("jobs") 
                    ->where("id", $now_job_id)
                    ->update(["user_id" => $user_id]);
            }
            NotificationService::notifyOnce($user, new UserNotification("Задача обновления поставлена"));
        } catch (DecryptException $error) {
            // Ошибка декодирования:
            del_vk_token($user);
            Log::error('user_id: ' . $user_id . '; Ошиббка декодирования: ' . $error->getMessage());
            NotificationService::notifyOnce($user, new UserNotification("Ошибка расшифровки токена. Попробуйте обновить токен доступа."));
        } catch (ErrorException $error) {
            Log::error('user_id: ' . $user_id . '; Неизвестная ошибка: ' . $error->getMessage()); // Логируем ошибку
            NotificationService::notifyOnce($user, new UserNotification("Неизвестная ошибка."));
        } finally {
            return redirect('home');
        }
    }

    // удалить группу
    public function delete($id_group)
    {
        $user = Auth::user();
        DB::table("{$this->databaseName}.users_groups")
            ->where('group_id', $id_group)
            ->where('user_id', $user->id)
            ->delete();

        NotificationService::notifyOnce($user, new UserNotification("Метрики удалены"));
        return redirect('home');
    }
}
