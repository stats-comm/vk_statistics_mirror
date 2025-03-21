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
            SELECT *  
            FROM $databaseName.vk_groups_metrics
            JOIN (
                SELECT 
                    m.group_id,
                    MAX(m.timestamp) As max_timestamp
                FROM $databaseName.vk_groups_metrics m
                WHERE m.user_id = ? 
                GROUP BY m.group_id
            ) AS latest_group
            ON $databaseName.vk_groups_metrics.group_id = latest_group.group_id
            AND $databaseName.vk_groups_metrics.timestamp = latest_group.max_timestamp
            WHERE $databaseName.vk_groups_metrics.user_id = ?;", [$user_id, $user_id]);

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
    function connect_to_vk_api ($method, $parametres, $access_token = "vk1.a._1DZu_8vK1ThFL0gLv6amauOSVMM_d1Vljol_8lb65ysjqesl50Apb3pU16mQvk0RGcd0c8jPni16j6EPym-28ykp5orOj9h0vsRdEYboORLvbitOnejoqr3ZIRbt1nBsQCAH1-P6vJBRd9H9xP4L6FD48NUbuxcOcEuCwI9Wx6x59sLGcZpOCGh6E5qmDy8B_qP7gUW8DcB1Ndjr-IsaA&expires_in=0&user_id=257498137") {
        
        $now_url = "https://api.vk.com/method/$method?$parametres&access_token=" . $access_token;

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $now_url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        
        // curl_setopt($ch, CURLOPT_URL, $now_url);
        // curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126.0.0.0 YaBrowser/24.7.0.0 Safari/537.36');
        // curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);  
        // curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        // curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 2);
        
        Log::info($now_url);

        $response = curl_exec($ch); 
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
    function write_to_db ($table /*Имя таблицы*/, $search_field /*имя поля и значение для проверки наличия записи*/, $data /*данные в запись*/  , $forced_recording = 0 /*принудительная запись*/) {

        if ($forced_recording) {
            DB::table($table)->insert($data);   
            return true;
        }

        if (! empty($search_field)) {
            $request = DB::table($table);
            foreach ($search_field as $key => $value) {
                $request->where($key, $value);
            }
            $request = $request->first();
            //$request = DB::table($table)
            //->where($search_field[0], $search_field[1])->first();
        } else {
            $request = null;
        }
        
        if ($request == null) {
        
            DB::table($table)->insert($data);
            
            $request = DB::table($table);
            foreach ($search_field as $key => $value) {
                $request->where($key, $value);
            }
            $request = $request->first();
            
            Log::error("Вставленная запись: $request"); 

            //$request = DB::table($table)
            //    ->where($search_field[0], $search_field[1])->first();    
            
            return $request->id;
        
        } else {
        
            DB::table($table)->where('id', $request->id)->update($data);
            return $request->id;
        
        }   
    }
}
