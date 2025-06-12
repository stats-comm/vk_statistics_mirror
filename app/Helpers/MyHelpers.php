<?php
//App/Helpers/helper.php


// -------------------------------------------
// |   ФАЙЛ С ПОКА ЧТО НЕ ОТСОРТИРОВАННЫМИ   | 
// |            ХЕЛПЕР ФУНКЦИЯМИ             |
// -------------------------------------------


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