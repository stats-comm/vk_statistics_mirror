<?php
//App/Helpers/helper.php

use Illuminate\Support\Str;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Notifications\UserNotification;


// плоучение токена https://oauth.vk.com/authorize?client_id=51444563&display=page&redirect_uri=https://oauth.vk.com/blank.html&scope=wall, offline, group&response_type=token&v=5.131

// запрос получения стены группы 
// https://api.vk.com/method/wall.get?domain=cardsandcare&count=40&filter=all&v=5.131&access_token=vk1.a._1DZu_8vK1ThFL0gLv6amauOSVMM_d1Vljol_8lb65ysjqesl50Apb3pU16mQvk0RGcd0c8jPni16j6EPym-28ykp5orOj9h0vsRdEYboORLvbitOnejoqr3ZIRbt1nBsQCAH1-P6vJBRd9H9xP4L6FD48NUbuxcOcEuCwI9Wx6x59sLGcZpOCGh6E5qmDy8B_qP7gUW8DcB1Ndjr-IsaA&expires_in=0&user_id=257498137
// https://api.vk.com/method/wall.get?domain=cardsandcare&count=40&filter=all&v=5.131&access_token=vk1.a._1DZu_8vK1ThFL0gLv6amauOSVMM_d1Vljol_8lb65ysjqesl50Apb3pU16mQvk0RGcd0c8jPni16j6EPym-28ykp5orOj9h0vsRdEYboORLvbitOnejoqr3ZIRbt1nBsQCAH1-P6vJBRd9H9xP4L6FD48NUbuxcOcEuCwI9Wx6x59sLGcZpOCGh6E5qmDy8B_qP7gUW8DcB1Ndjr-IsaA&expires_in=0&user_id=257498137

// запрос получения подписчиков группы 
// https://api.vk.com/method/groups.getMembers?group_id=incident22&count=0&v=5.131&access_token=vk1.a._1DZu_8vK1ThFL0gLv6amauOSVMM_d1Vljol_8lb65ysjqesl50Apb3pU16mQvk0RGcd0c8jPni16j6EPym-28ykp5orOj9h0vsRdEYboORLvbitOnejoqr3ZIRbt1nBsQCAH1-P6vJBRd9H9xP4L6FD48NUbuxcOcEuCwI9Wx6x59sLGcZpOCGh6E5qmDy8B_qP7gUW8DcB1Ndjr-IsaA&expires_in=0&user_id=257498137  

// запрос получения инфо о пользователе 
// https://api.vk.com/method/user.get?user_id=danil_shadrin_02&fields=bdate,city&v=5.131&access_token=vk1.a._1DZu_8vK1ThFL0gLv6amauOSVMM_d1Vljol_8lb65ysjqesl50Apb3pU16mQvk0RGcd0c8jPni16j6EPym-28ykp5orOj9h0vsRdEYboORLvbitOnejoqr3ZIRbt1nBsQCAH1-P6vJBRd9H9xP4L6FD48NUbuxcOcEuCwI9Wx6x59sLGcZpOCGh6E5qmDy8B_qP7gUW8DcB1Ndjr-IsaA&expires_in=0&user_id=257498137  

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
                vk_groups_metrics.group_id as group_id,
                groups.name as name,
                vk_groups_metrics.user_id as user_id,                    
                MAX(vk_groups_metrics.time_interval_days) as time_interval_days,
                MAX(vk_groups_metrics.timestamp) as timestamp,
                MAX(vk_groups_metrics.subscribers) as subscribers,
                SUM(vk_groups_metrics.likes) as likes,
                SUM(vk_groups_metrics.reposts) as reposts,
                SUM(vk_groups_metrics.views) as views,
                SUM(vk_groups_metrics.cnt_comments) as cnt_comments,
                SUM(vk_groups_metrics.cnt_posts) as cnt_posts
            FROM $databaseName.vk_groups_metrics as vk_groups_metrics
                LEFT JOIN $databaseName.groups ON $databaseName.vk_groups_metrics.group_id = $databaseName.groups.id

            WHERE $databaseName.vk_groups_metrics.user_id = ?

            GROUP BY 
                $databaseName.vk_groups_metrics.group_id,
                $databaseName.groups.name,
                $databaseName.vk_groups_metrics.user_id", [$user_id]);

        // $users_groups = DB::select("
        //     SELECT *  
        //     FROM $databaseName.vk_groups_metrics
        //     JOIN (
        //         SELECT 
        //             m.group_id,
        //             MAX(m.timestamp) As max_timestamp
        //         FROM $databaseName.vk_groups_metrics m
        //         WHERE m.user_id = ? 
        //         GROUP BY m.group_id
        //     ) AS latest_group
        //     ON $databaseName.vk_groups_metrics.group_id = latest_group.group_id
        //     AND $databaseName.vk_groups_metrics.timestamp = latest_group.max_timestamp
        //     WHERE $databaseName.vk_groups_metrics.user_id = ?;", [$user_id, $user_id]);

        return $users_groups; 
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
        
        //curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        //url_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        
        Log::info($now_url);

        $response = curl_exec($ch); 
        
        if ($response === false) {
            $error = curl_error($ch);
            Log::error('cURL Error: ' . $error);
        } 
        
        curl_close($ch); 
        return [$response, $now_url];
    }
}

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
            Log::info('Generated SQL:', ['sql' => $request->toSql(), 'bindings' => $request->getBindings()]);

            $request = $request->first();

        } else {
            $request = null;
        }
        
        if ($request == null) {
            DB::table($table)->insert($data);
            $request = DB::table($table)->where($search_field)->first();    


            dd($search_field);
            return $request->id;
        
        } else {
        
            DB::table($table)->where('id', $request->id)->update($data);
            return $request->id;
        }   
    }
}

if (! function_exists("write_metrics")) {
    function write_metrics ($databaseName, $group_id, $date_day_metrics, $data /*данные в запись*/) {
        $date_today = new DateTime();
        $date_today->setTime(0, 0, 0);
        
        $request = DB::select(
            "SELECT * FROM vk_groups_metrics WHERE vk_groups_metrics.group_id = ? AND vk_groups_metrics.date_day_metrics = ?",
            [$group_id, $date_day_metrics]
        );
        Log::info('Query params:', ['group_id' => $group_id]);    
        Log::info('Query params:', ['date_day_metrics' => $date_day_metrics]);    

        // если записи нет, записываем
        if ($request == null) {
            DB::table("$databaseName.vk_groups_metrics")->insert($data);
            
            $request = DB::select(
                "SELECT * FROM vk_groups_metrics WHERE vk_groups_metrics.group_id = ? AND vk_groups_metrics.date_day_metrics = ?",
                [$group_id, $date_day_metrics]
            );
            Log::info('Запись произведена');    
            //Log::info('Query result:', ['data' => $request]);    

        
        // если запись, то обновляем 
        } else {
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

