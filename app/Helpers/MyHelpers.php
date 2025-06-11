<?php
//App/Helpers/helper.php

use Illuminate\Support\Str;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Notifications\UserNotification;



if (! function_exists("convertToDate")) {
    function convertToDate($dateString) {
        // Определяем возможные форматы даты
        $formats = [
            'd.m.Y'       // 28.4.1992
        ];

        foreach ($formats as $format) {
            $date = DateTime::createFromFormat($format, $dateString);
            if ($date !== false) {
                return $date;
            }
        }

        return null;
    }
}

if (! function_exists("get_users_jobs")) {
    function get_users_jobs($user_id, $databaseName, $queue = "metrics") {
        
        $users_jobs = DB::table("{$databaseName}.jobs")
        ->where('user_id', $user_id)
        ->where('queue', $queue)
        ->get();
        $users_jobs_request = $users_failed_jobs_request = [];

        foreach ($users_jobs as $job) { 
            $date_job = unserialize(json_decode($job->payload)->data->command); 
            $id_group = $date_job->get_id_group();

            $interval_days = $date_job->get_interval_days();            
            
            
            $name_group = DB::table("groups")->where("id", $id_group)->first()->name;

            $date_time  = new DateTime();
            $date_time->setTimestamp($job->created_at);           
            $date_time->setTimeZone(new DateTimeZone('Asia/Novosibirsk'));           
            
            array_push($users_jobs_request, [
                "id" => $job->id,
                "name_group" => $name_group,
                "interval_days" => $interval_days,
                "created_at"=> $date_time->format('Y-m-d H:i')]);
        }

        
        $users_failed_jobs = DB::table("{$databaseName}.failed_jobs")
        ->where('user_id', $user_id)->get();

        foreach ($users_failed_jobs as $job) { 
            $date_job = unserialize(json_decode($job->payload)->data->command); 
            $id_group = $date_job->get_id_group();
            $interval_days = $date_job->get_interval_days();    
            $name_group = DB::table("groups")->where("id", $id_group)->first()->name;

            $date_time  = new DateTime();
            $date_time->setTimestamp($job->created_at);           
            $date_time->setTimeZone(new DateTimeZone('Asia/Novosibirsk'));           
            
            array_push($users_failed_jobs_request, [
                "id" => $job->id,
                "name_group" => $name_group,
                "interval_days" => $interval_days,
                "created_at"=> $date_time->format('Y-m-d H:i')]);
        }

        return [$users_jobs_request, $users_failed_jobs_request]; 
    }
}



if (! function_exists("showNotifications")) {
    function showNotifications () {
        $notifications = auth()->user()->unreadNotifications;

        foreach ($notifications as $notification) {
            $notification->markAsRead();
        }
    }
}


// HTTPS


if (! function_exists("connect_to_vk_api")) {
    function connect_to_vk_api ($method, $parametres, $access_token = "vk1.a._1DZu_8vK1ThFL0gLv6amauOSVMM_d1Vljol_8lb65ysjqesl50Apb3pU16mQvk0RGcd0c8jPni16j6EPym-28ykp5orOj9h0vsRdEYboORLvbitOnejoqr3ZIRbt1nBsQCAH1-P6vJBRd9H9xP4L6FD48NUbuxcOcEuCwI9Wx6x59sLGcZpOCGh6E5qmDy8B_qP7gUW8DcB1Ndjr-IsaA&expires_in=0&user_id=257498137", 
                                $method_request = "CURLOPT_POST") {
        
        $now_url = "https://api.vk.com/method/$method?$parametres&access_token=" . $access_token;

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $now_url);
        if ($method_request == "CURLOPT_HTTPGET") {
            curl_setopt($ch, CURLOPT_HTTPGET, true);
        } else {
            curl_setopt($ch, CURLOPT_POST, true);
        };
        
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    
        $response = curl_exec($ch);

        if ($response === false) {
            $error = curl_error($ch);
            Log::info($now_url);
            Log::info('cURL Error: ' . $error);
        } else {
            $decoded_response = json_decode($response);
            if (isset($decoded_response->error) && ($decoded_response->error->error_code == 6 || $decoded_response->error->error_code == 9)) {
                
                Log::info("Ошикбка: " . $decoded_response->error->error_code . "; " . $decoded_response->error->error_msg . "; " . $now_url);
                dd($decoded_response);
            }
        }
        
        curl_close($ch); 
        return [$response, $now_url];
    }
}


// DATABASE


// Пользователь
if (! function_exists("del_vk_token")) {
    function del_vk_token ($user) {
        return DB::table('users')
            ->where('id', $user->id)
            ->update(['vk_access_token' => null]);
    }
}

if (! function_exists("show_defects")) {
    function show_defects () {
        $user = Auth::user();
        $vk_verif = $user->vk_access_token == null;
        $email_verif = $user->email_verified_at == null;

        if ($vk_verif) {
            $user->notify(new UserNotification("Найден недочет: привяжите свою учетную запись ВКонтакте в настройках!"));
        }

        if ($email_verif) {
            $user->notify(new UserNotification("Найден недочет: подтвердите почту в настройках!"));
        }
    }
}


if (! function_exists("get_users_group")) {
    function get_users_group($user_id) {
        
        $databaseName = env('DB_DATABASE');
        $users_groups = DB::select("
            SELECT 
                users_groups.group_id as group_id,
                users_groups.user_id as user_id,
                groups.name as name, 
                VK_subscribers_metrics.demography as demography, 
                MAX(vk_groups_metrics.time_interval_days) as time_interval_days,
                MAX(vk_groups_metrics.timestamp) as timestamp,
                MAX(vk_groups_metrics.subscribers) as subscribers,
                SUM(vk_groups_metrics.likes) as likes,
                SUM(vk_groups_metrics.reposts) as reposts,
                SUM(vk_groups_metrics.views) as views,
                SUM(vk_groups_metrics.cnt_comments) as cnt_comments,
                SUM(vk_groups_metrics.cnt_posts) as cnt_posts
                
            FROM $databaseName.`users_groups` as users_groups
                LEFT JOIN $databaseName.`vk_groups_metrics` ON $databaseName.`vk_groups_metrics`.group_id = $databaseName.`users_groups`.group_id
                LEFT JOIN $databaseName.`VK_subscribers_metrics` ON $databaseName.`VK_subscribers_metrics`.group_id = $databaseName.`users_groups`.group_id
                LEFT JOIN $databaseName.`groups` ON $databaseName.`groups`.id = $databaseName.`users_groups`.group_id    
                
                WHERE $databaseName.`users_groups`.user_id = ?

            GROUP BY 
                $databaseName.`users_groups`.group_id,
                $databaseName.`groups`.name,
                $databaseName.`users_groups`.user_id,
                $databaseName.`VK_subscribers_metrics`.demography", [$user_id]);
                
        return $users_groups; 
    }
}

// общая запись 
// Проверяет наличие записи в БД по переданным параметрам: 
// $table - имя таблицы
// $search_field[] имя поля и значение для проверки наличия записи 
// $data /*данные в запись*/
// Если есть значение в БД по $search_field, то оновляем эту запись 
// Если нет, создаем новую запись 
// Принудительно можно выполнить запись - просто передать в search_field пустой массив
// Всегда возвращает id записи 

if (! function_exists("write_to_db")) {
    function write_to_db ($table /*Имя таблицы*/, $search_field /*имя поля и значение для проверки наличия записи*/, $data /*данные в запись*/) {
        if (! empty($search_field)) {
            //$request = DB::table($table)->where($search_field)->first();
            
            $request = DB::table($table);
            foreach ($search_field as $key => $value) {
                $request->where($key, $value);
            }
            // Log::info('Generated SQL:', ['sql' => $request->toSql(), 'bindings' => $request->getBindings()]);

            $request = $request->first();

        } else {
            $request = null;
        }
        
        if ($request == null) {
            DB::table($table)->insert($data);
            $request = DB::table($table)->where($search_field)->first();    
            return $request->id;
        
        } else {
        
            DB::table($table)->where('id', $request->id)->update($data);
            return $request->id;
        }   
    }
}

//write the most_best_posts 
if (!function_exists("write_the_most_popular_posts")) {
    function write_the_most_popular_posts ($databaseName, $data, $metric, $date_day_metrics) {
        if (!array_key_exists("hash", $data)) {
            return;
        };

        $request = DB::table("most_popular_posts")
                        ->where("hash", $data['hash'])
                        ->where("vk_post", $data['vk_post'])
                        ->where("name_metric", $metric)
                        ->first();

        $data['name_metric'] = $metric;
        
        if ($request == null) {
            $request = DB::table('most_popular_posts')
                    ->where('date_post', $data['date_post'])
                    ->where('name_metric', $data['name_metric'])
                    ->orderBy($metric, 'asc')
                    ->get();

            if ($request->count() < 1) {
                DB::table("$databaseName.most_popular_posts")->insert($data);
            } else {
                $min_record = $request->first();
                if ($min_record) {
                    DB::table('most_popular_posts')
                            ->where('id', $request->first()->id)
                            ->delete();
                }
                DB::table("$databaseName.most_popular_posts")->insert($data);
            }
        } else {
            DB::table('most_popular_posts')
                        ->where('id', $request->id)
                        ->delete();
            
            DB::table("$databaseName.most_popular_posts")->insert($data);
            
        };
    }
}


//запись метрик
if (! function_exists("write_metrics")) {
    function write_metrics ($databaseName, $group_id, $date_day_metrics, $data /*данные в запись*/) {
        $date_today = new DateTime();
        $date_today->setTime(0, 0, 0);
        
        $request = DB::select(
            "SELECT * FROM vk_groups_metrics WHERE vk_groups_metrics.group_id = ? AND vk_groups_metrics.date_day_metrics = ?",
            [$group_id, $date_day_metrics]
        );
        // Log::info('Query params:', ['group_id' => $group_id]);    
        // Log::info('Query params:', ['date_day_metrics' => $date_day_metrics]);    

        // если записи нет, записываем
        if ($request == null) {
            DB::table("$databaseName.vk_groups_metrics")->insert($data);
            
            $request = DB::select(
                "SELECT * FROM vk_groups_metrics WHERE vk_groups_metrics.group_id = ? AND vk_groups_metrics.date_day_metrics = ?",
                [$group_id, $date_day_metrics]
            );
        // если запись, то обновляем 
        } else {
            unset($data["subscribers"]);
            DB::table("$databaseName.vk_groups_metrics")
            ->where('vk_groups_metrics.group_id', $group_id)
            ->where('vk_groups_metrics.date_day_metrics', $date_day_metrics)
            ->update($data);

            $request = DB::select(
                "SELECT * FROM vk_groups_metrics WHERE vk_groups_metrics.group_id = ? AND vk_groups_metrics.date_day_metrics = ?",
                [$group_id, $date_day_metrics]
            );
            Log::info('Запись обновлена');    
        }

    }
}


//запись зависимости юзера и группsы
if (! function_exists("write_users_group")) {
    function write_users_group ($databaseName, $data /*данные в запись*/) {
        
        $request = DB::select(
            "SELECT * FROM $databaseName.users_groups WHERE users_groups.group_id = ? AND users_groups.user_id = ?",
            [$data["group_id"], $data["user_id"]]
        );

        if ($request == null) {            
            DB::table("$databaseName.users_groups")->insert($data);
            
            $request = DB::select(
                "SELECT * FROM $databaseName.users_groups WHERE users_groups.group_id = ? AND users_groups.user_id = ?",
                [$data["group_id"], $data["user_id"]]
            );
            return False;
        } else {
            return True;
        }
        
    }
}


// Удаление пользователя админом 
if (! function_exists("delete_user")) {

    function delete_user ( $databaseName, $user_id ) {
        //удаляем зависимости переданного юзера и групп
        DB::table("$databaseName.users_groups")
            ->where("user_id", $user_id)
            ->delete();

        DB::table("{$databaseName}.users")
            ->where('id', $user_id)
            ->delete();
    }

}