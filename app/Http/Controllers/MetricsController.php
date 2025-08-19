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
use Illuminate\Support\Carbon;

use Symfony\Component\Routing\Matcher\RedirectableUrlMatcherInterface;

use App\Jobs\ProcessVkMetrics;
use App\Jobs\ProcessVkDemographics;
use Illuminate\Support\Facades\Queue;


use App\Notifications\UserNotification;
use NotificationService;

use App\Models\User;
use App\Models\Job;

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
        $user = Auth::user();
        $user_id = $user->id;
                
        $groups = get_users_group($user_id);

        show_defects();
        $notifications = $user->unreadNotifications;
        showNotifications();

        foreach ($groups as $group) {
            if ($group->group_id == null) {
                unset($groups[0]);    
            }    
        }
        
        $user_shedule = get_user_shedule($user->id);
        $list_shedule = [];
        foreach ($user_shedule as $group) {
            $name_group = $group->name;
            $time_shedules = (json_decode($group->update_shedule));
            
            $list_shedule[$name_group]['allowed_refresh_rate'] = $group->allowed_refresh_rate;
            foreach ($time_shedules as $time) {
                $db_time = Carbon::createFromFormat('H:i', $time);
                $user_time = $db_time->copy()->setTimezone($user->timezone)->format('H:i');

                $list_shedule[$name_group]['times'][$time] = $user_time;
            }
        }
        
        return view('groups', [
            'groups'        => $groups,
            'notifications' => $notifications,
            "allowed_number_days" => $user->get_allowed_number_days(),
            
            'list_shedule' => $list_shedule,
            'selected_timezone' => $user->timezone
        ]);
    }

    // перейти на страницу аналитики
    public function analytics_index () {
        $user = Auth::user();
        $user_id = $user->id;
        $groups_metrics = DB::select("
            select 
                groups.name as name,
                DATE_SUB(CURDATE(), INTERVAL `users_roles`.`allowed_number_days` DAY) as allowed_date_start,
                `users_roles`.`allowed_number_days` as allowed_number_days,

                vk_groups_metrics.time_interval_days as time_interval_days,
				vk_groups_metrics.date_day_metrics as date_day_metrics,
                vk_groups_metrics.timestamp as timestamp,
                vk_groups_metrics.subscribers as subscribers,
                vk_groups_metrics.likes as likes,
                vk_groups_metrics.reposts as reposts,
                vk_groups_metrics.views as views,
                vk_groups_metrics.cnt_comments as cnt_comments,
                vk_groups_metrics.cnt_posts as cnt_posts,
                vk_groups_metrics.audience_engagement as audience_engagement,
                vk_groups_metrics.audience_response as audience_response

            FROM `users` as `user`
                LEFT JOIN `users_roles` ON `users_roles`.id = `user`.role_id
            	LEFT JOIN `users_groups` ON `users_groups`.`user_id` = `user`.id
                LEFT JOIN `vk_groups_metrics` ON `vk_groups_metrics`.group_id = `users_groups`.group_id
                LEFT JOIN `groups` ON `groups`.id = `users_groups`.group_id   
            WHERE 
                `user`.id = ?
            	and DATE_SUB(CURDATE(), INTERVAL `users_roles`.`allowed_number_days` DAY) <= vk_groups_metrics.date_day_metrics", [$user_id]);

        $groups_subscribers = DB::select("
            SELECT * 
            FROM users_groups 
                LEFT join `VK_subscribers_metrics` ON `users_groups`.`group_id` = `VK_subscribers_metrics`.`group_id`
                LEFT JOIN `groups` ON `users_groups`.`group_id` = `groups`.`id`
            WHERE users_groups.user_id = ?;", [$user_id]);

        $valid_groups = [];
        foreach ($groups_metrics as $group) {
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
                ksort($sorted_groups[$metrics['name']]);
            } else {
                $sorted_groups[$metrics['name']] = [$metrics['date_day_metrics'] => $metrics];
            }
        }

        $groups_most_posts = DB::select("
            select 
				`users_roles`.`allowed_number_days`,
                DATE_SUB(CURDATE(), INTERVAL `users_roles`.`allowed_number_days` DAY) as allowed_date_start,

                most_popular_posts.date_post,
				groups.name as name,
                most_popular_posts.vk_post,
                most_popular_posts.hash,
                most_popular_posts.name_metric
            FROM `users` as `user`                
                LEFT JOIN `users_roles` ON `users_roles`.id = `user`.role_id
            	LEFT JOIN `users_groups` ON `users_groups`.`user_id` = `user`.id
                LEFT JOIN `most_popular_posts` ON `most_popular_posts`.group_id = `users_groups`.group_id
                LEFT JOIN `groups` ON `groups`.id = `users_groups`.group_id   
            WHERE `user`.id = ?
                and DATE_SUB(CURDATE(), INTERVAL `users_roles`.`allowed_number_days` DAY) <= most_popular_posts.date_post", [$user_id]);
        
        $valid_groups_most_posts = [];
        
        foreach ($groups_most_posts as $group) {
            if (!in_array(null, (array)$group, true)) {
                $valid_groups_most_posts[] = (array) $group; 
            };
        }

        $sorted_valid_groups_most_posts = [];        

        foreach ($valid_groups_most_posts as $metrics) {

            $name = $metrics['name'];
            $date = $metrics['date_post'];
            $metric = $metrics['name_metric'];

            if (!isset($sorted_valid_groups_most_posts[$name])) {
                $sorted_valid_groups_most_posts[$name] = [];
            }

            if (!isset($sorted_valid_groups_most_posts[$name][$date])) {
                $sorted_valid_groups_most_posts[$name][$date] = [];
            }

            if (!isset($sorted_valid_groups_most_posts[$name][$date][$metric])) {
                $sorted_valid_groups_most_posts[$name][$date][$metric] = [];
            }
            $sorted_valid_groups_most_posts[$name][$date][$metric][] = $metrics;
            ksort($sorted_valid_groups_most_posts[$name]);
        }

        $groups_subscribers_data = DB::select("
            SELECT 
                `users_groups`.`group_id`,
                `VK_subscribers_metrics`.`percent_womens`,
                `VK_subscribers_metrics`.`percent_mens`,
                `VK_subscribers_metrics`.`percent_inspecified`,
                `VK_subscribers_metrics`.`demography`,
                `VK_subscribers_metrics`.`age_distribution`,
                `groups`.`screen_name`,
                `groups`.`name`

            FROM `users_groups`
                LEFT JOIN `VK_subscribers_metrics` ON `VK_subscribers_metrics`.`group_id` = `users_groups`.`group_id`
                LEFT JOIN `groups` ON `groups`.`id` = `users_groups`.`group_id`
            WHERE 
                `user_id` = ?", [$user_id]);
        
        $sorted_groups_subscribers_data = [];

        foreach ($groups_subscribers_data as $data) {
            $name = $data->name;
            if (!isset($sorted_groups_subscribers_data[$name])) {
                $sorted_groups_subscribers_data[$name] = $data;
            }
        }
        
        return view('analytics', [
            'groups'        => $sorted_groups,
            'valid_groups_most_posts' => $sorted_valid_groups_most_posts,
            'allowed_number_days' => $user->get_allowed_number_days(),
            'groups_subscribers' => $groups_subscribers,
            'groups_subscribers_data' => $sorted_groups_subscribers_data,
        ]);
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
                // 'time' => 'required',
            ], [
                'url_group.required'    => "Поле 'URL группы' обязательно для заполнения.",
                'url_group.url'         => "Поле 'URL группы' должно содержать корректную ссылку.",
                'url_group.max'         => "Поле 'URL группы' не должно превышать 2083 символов.",
                'date.required'         => "Поле 'Дни' обязательно для заполнения.",
                'date.integer'          => "Поле 'Дни' должно быть числом.",
                // 'time.required'         => "Поле 'Время' обязательно к заполнению.",
                // 'time.time'             => "Поле 'Время' должно быть в формате времени.",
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
            
            // Проверим существование переданной группы в самом вк
            // было бы не плохо вынести в ххелпер
            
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
                // оставить в тесте
                //                          $screen_name, $vk_access_token, $id_group, $user_id, $interval_days
                // ProcessVkMetrics::dispatch($screen_name, $vk_access_token, $id_group, $user_id, $interval_days);
                //$jobId = ProcessVkMetrics::dispatch($screen_name, $vk_access_token, $id_group, $user_id, $interval_days);
                
                // if ($group->demography == null)
                // {
                //     $job = new ProcessVkDemographics($screen_name, $vk_access_token, $id_group, $user_id);
                //     $now_job_id = Queue::connection(config('queue.connection'))->pushOn("demographics", $job);
                //     // dispatch_sync($job);
                    
                //     DB::table("jobs") 
                //         ->where("id", $now_job_id)
                //         ->update(["user_id" => $user_id]);
                    
                //     $user->notify(new UserNotification("Задача сбора демографии подписчиков поставлена."));
                // }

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
